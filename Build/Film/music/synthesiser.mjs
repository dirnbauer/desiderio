/**
 * The film's own music: a synthesiser for the bed under the narration (no generated music of a third party in
 * anything that is published). The same code as the webconsulting TYPO3 lab's
 * packages/site_package/Build/Film/lib/music.mjs; check.mjs beside it measures a bed;
 * Build/Scripts/render-film.mjs synthesises, measures and mixes the film's.
 *
 *   import { synthesise, writeWav } from './music/synthesiser.mjs';
 *   writeWav('calm.wav', synthesise('calm', 58.2, { seed: 2026 }));
 *
 * Plain JavaScript, no dependency, no network, no sample file. Every sound is computed from the bed's preset
 * and a seeded pseudo-random generator (no Math.random(), no clock): the same bed, length and seed give the
 * same bytes, so anyone can rebuild a film's music from the repository alone.
 *
 * A bed is a four-bar chord loop (one chord per 4/4 bar, voice leading by nearest tones) in layers:
 *   1. pad: per chord tone three oscillators (centre, -4 and +4 cents) on a band-limited saw of 12 partials
 *      with a 1/n² roll-off, one-pole low-pass (1.8 kHz; focus 1.2 kHz swept by 0.07 Hz between 0.9 and
 *      1.6 kHz), attack 1.2 s, release 2 s, octaves 3 and 4, common tones tied, so the pad never stops;
 *   2. bass: a sine on the root in octave 2, one note a bar, 80 ms attack, decay to 60 % over the bar
 *      (focus adds the fifth at -12 dB);
 *   3. pluck from bar 3: calm a felt-piano-like tone in a sparse eighth-note arpeggio, focus a gated synth
 *      (30 % depth) and a three-note piano motif in every fourth bar, bright a marimba-like tone in a
 *      syncopated pattern and a Karplus-Strong string on the chord's third every second bar;
 *   4. pulse from 8 s: band-passed noise on beats 2 and 4 (calm), a shaker on the off-beats (bright); focus
 *      has low strings instead (the pad an octave down, from 10 s, attack 3 s);
 *   5. ending: the last full bar is the tonic chord, held, with a 3 s release that ends with the bed.
 * Space: pad oscillators spread left and right by their detune, the pluck alternates 35 % left and right,
 * bass and pulse in the middle; a Schroeder reverb (four combs, two all-passes, 1.6 s) 18 % wet on pad and
 * pluck. Master: high-pass 35 Hz, soft clip under -3 dBFS, integrated loudness -20 LUFS (ITU-R BS.1770).
 *
 * The methods are textbook (additive oscillators, one-pole filters, Karplus-Strong, Schroeder reverb); no
 * code, sample, loop, preset or MIDI file of anyone else.
 */

import { existsSync, mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

export const SAMPLE_RATE = 48000;
/** Target of the bed alone; the film's mix sets its level under the voice. */
export const TARGET_LUFS = -20;
export const CEILING_DBFS = -3;
export const RELEASE_END = 3;

const PC = { C: 0, 'C#': 1, D: 2, 'D#': 3, E: 4, F: 5, 'F#': 6, G: 7, 'G#': 8, A: 9, 'A#': 10, B: 11 };
const pcs = (names) => names.split(' ').map((name) => PC[name]);
const bar = (root, notes, extra = {}) => ({ root: PC[root], segments: [{ at: 0, pcs: pcs(notes) }], ...extra });

/**
 * The beds. `loop`: four bars; a bar's `segments` change the chord inside the bar (calm's Asus4 resolves to A
 * in the second half). `third`: the chord's third (bright's string). The first bar is the tonic.
 */
export const PRESETS = {
    calm: {
        bpm: 90,
        loop: [
            bar('D', 'D F# A E'),
            bar('B', 'B D F# A'),
            bar('G', 'G B D F#'),
            { root: PC.A, segments: [{ at: 0, pcs: pcs('A D E') }, { at: 0.5, pcs: pcs('A C# E') }] },
        ],
        cutoff: () => 1800,
        pluck: 'piano',
        pulse: 'noise',
        levels: { bass: -5, pluck: -6, pulse: -30 },
    },
    focus: {
        bpm: 84,
        loop: [bar('A', 'A C E G B'), bar('F', 'F A C E'), bar('C', 'C E G A'), bar('G', 'G A D', { motif: [74, 71, 81] })],
        cutoff: (t) => 1250 + 350 * Math.sin(2 * Math.PI * 0.07 * t),
        pluck: 'gated',
        pulse: 'strings',
        bassFifth: true,
        levels: { bass: -13, pluck: 0, strings: -11 },
    },
    bright: {
        bpm: 100,
        loop: [bar('G', 'G B D E', { third: PC.B }), bar('E', 'E G B D', { third: PC.G }), bar('C', 'C E G B D', { third: PC.E }), bar('D', 'D F# A B', { third: PC['F#'] })],
        cutoff: () => 1800,
        pluck: 'marimba',
        pulse: 'shaker',
        levels: { bass: -5, pluck: -6, pulse: -32 },
    },
};

/** Bed names film specs use besides the three presets: the DOCX film's own score is now the calm bed. */
export const ALIASES = { docx: 'calm' };
export const BEDS = [...Object.keys(PRESETS), ...Object.keys(ALIASES)];
export const presetOf = (bed) => {
    const preset = PRESETS[ALIASES[bed] ?? bed];
    if (!preset) throw new Error(`No music bed "${bed}"; the beds are ${BEDS.join(', ')}`);
    return preset;
};

/** mulberry32: a small seeded generator; numbers in [0, 1). */
export function random(seed) {
    let a = seed >>> 0;
    return () => {
        a = (a + 0x6d2b79f5) >>> 0;
        let t = a;
        t = Math.imul(t ^ (t >>> 15), t | 1);
        t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

const frequency = (midi) => 440 * 2 ** ((midi - 69) / 12);
const dB = (gain) => 10 ** (gain / 20);

/**
 * The bar grid of a bed of `seconds`: loop bars from 0, then the tonic from the last bar line that leaves a
 * full bar before the release, held until `releaseAt` (seconds - 3), ringing out until the end.
 */
export function form(bed, seconds) {
    const preset = presetOf(bed);
    const barLength = 240 / preset.bpm;
    const releaseAt = Math.max(0, seconds - RELEASE_END);
    const loopBars = Math.max(0, Math.floor((releaseAt - barLength) / barLength + 1e-9));
    return { barLength, loopBars, finalAt: loopBars * barLength, releaseAt, seconds };
}

/** The chord segments in time order: [{ start, end, pcs, root, barIndex, chord, final }]. */
function chords(preset, shape) {
    const out = [];
    for (let b = 0; b < shape.loopBars; b++) {
        const chord = preset.loop[b % preset.loop.length];
        const start = b * shape.barLength;
        chord.segments.forEach((segment, i) => {
            const next = chord.segments[i + 1];
            out.push({ start: start + segment.at * shape.barLength, end: start + (next ? next.at : 1) * shape.barLength, pcs: segment.pcs, root: chord.root, barIndex: b, chord, final: false });
        });
    }
    const tonic = preset.loop[0];
    out.push({ start: shape.finalAt, end: shape.releaseAt, pcs: tonic.segments[0].pcs, root: tonic.root, barIndex: shape.loopBars, chord: tonic, final: true });
    return out;
}

/** Voice leading by nearest tones within octaves 3 and 4 (MIDI 48–71). */
function voicing(pitchClasses, previous) {
    const candidates = (pc) => [48 + pc, 60 + pc].filter((m) => m >= 48 && m <= 71);
    if (!previous) {
        return pitchClasses.map((pc) => candidates(pc).find((m) => m >= 55) ?? candidates(pc).at(-1)).sort((a, b) => a - b);
    }
    return pitchClasses.map((pc) => {
        const options = candidates(pc);
        const distance = (m) => Math.min(...previous.map((p) => Math.abs(p - m)));
        return options.reduce((best, m) => (distance(m) < distance(best) ? m : best), options[0]);
    }).sort((a, b) => a - b);
}

/** Envelope pieces; every one starts and ends at zero. */
const rise = (x) => (x <= 0 ? 0 : x >= 1 ? 1 : 0.5 - 0.5 * Math.cos(Math.PI * x));
const fall = (x) => (x <= 0 ? 1 : x >= 1 ? 0 : 0.5 + 0.5 * Math.cos(Math.PI * x));
/** The final release: (1 - u)^3 over the last 3 s, so the bed rings out to silence by itself. */
const finalRelease = (t, shape) => (t <= shape.releaseAt ? 1 : t >= shape.seconds ? 0 : ((shape.seconds - t) / (shape.seconds - shape.releaseAt)) ** 3);

const TABLE = 8192;
/** One period of a sine and of the soft saw (12 partials, 1/n²), peak 1. */
const SINE = Float64Array.from({ length: TABLE + 1 }, (_, i) => Math.sin((2 * Math.PI * i) / TABLE));
const SAW = (() => {
    const table = new Float64Array(TABLE + 1);
    for (let i = 0; i <= TABLE; i++) {
        let sum = 0;
        for (let n = 1; n <= 12; n++) sum += Math.sin((2 * Math.PI * n * i) / TABLE) / (n * n);
        table[i] = sum;
    }
    const peak = Math.max(...table.map(Math.abs));
    return table.map((value) => value / peak);
})();
const read = (table, phase) => {
    const x = (phase - Math.floor(phase)) * TABLE;
    const i = Math.floor(x);
    return table[i] + (table[i + 1] - table[i]) * (x - i);
};

class Buffer2 {
    constructor(length) {
        this.left = new Float64Array(length);
        this.right = new Float64Array(length);
    }
}

/**
 * The pad (and focus's low strings): note events with tied common tones; three oscillators per tone.
 * Returns the unfiltered bus; the caller filters it.
 */
function pad(preset, shape, segments, rng, length, { octave = 0, from = 0, attack = 1.2, gain = 1 } = {}) {
    const bus = new Buffer2(length);
    const events = [];
    let previous = null;
    for (const segment of segments) {
        const notes = voicing(segment.pcs, previous);
        previous = notes;
        for (const midi of notes) {
            const open = events.find((e) => e.midi === midi && Math.abs(e.end - segment.start) < 1e-6);
            if (open) {
                open.end = segment.end;
                open.final = segment.final;
            } else events.push({ midi, start: segment.start, end: segment.end, final: segment.final });
        }
    }
    const spread = [[-4, 0.92, 0.28], [0, 0.62, 0.62], [4, 0.28, 0.92]];
    for (const event of events) {
        const start = Math.max(event.start, from);
        if (start >= event.end) continue;
        const release = event.final ? shape.seconds - event.end : 2;
        const s0 = Math.floor(start * SAMPLE_RATE);
        const s1 = Math.min(length, Math.ceil((event.end + release) * SAMPLE_RATE));
        for (const [cents, l, r] of spread) {
            const step = (frequency(event.midi + 12 * octave) * 2 ** (cents / 1200)) / SAMPLE_RATE;
            let phase = rng();
            for (let s = s0; s < s1; s++) {
                const t = s / SAMPLE_RATE;
                let env = rise((t - start) / attack);
                env *= event.final ? finalRelease(t, shape) : fall((t - event.end) / release);
                const v = read(SAW, phase) * env * gain;
                bus.left[s] += v * l;
                bus.right[s] += v * r;
                phase += step;
            }
        }
    }
    return bus;
}

function lowPass(bus, cutoff) {
    for (const channel of [bus.left, bus.right]) {
        let y = 0;
        for (let s = 0; s < channel.length; s++) {
            const a = 1 - Math.exp((-2 * Math.PI * cutoff(s / SAMPLE_RATE)) / SAMPLE_RATE);
            y += a * (channel[s] - y);
            channel[s] = y;
        }
    }
}

function bass(preset, shape, segments, length) {
    const bus = new Float64Array(length);
    const bars = segments.filter((segment, i) => i === 0 || segment.barIndex !== segments[i - 1].barIndex);
    for (const segment of bars) {
        const start = segment.start;
        const end = segment.final ? shape.releaseAt : start + shape.barLength;
        const notes = [[36 + segment.root, 1], ...(preset.bassFifth ? [[36 + segment.root + 7, dB(-12)]] : [])];
        const s0 = Math.floor(start * SAMPLE_RATE);
        const s1 = Math.min(length, Math.ceil((segment.final ? shape.seconds : end + 0.15) * SAMPLE_RATE));
        for (const [midi, level] of notes) {
            const step = frequency(midi) / SAMPLE_RATE;
            let phase = 0;
            for (let s = s0; s < s1; s++) {
                const t = s / SAMPLE_RATE;
                const into = t - start;
                let env = rise(into / 0.08) * (into < 0.08 ? 1 : 1 - (0.4 * Math.min(1, (into - 0.08) / (end - start - 0.08))));
                env *= segment.final ? finalRelease(t, shape) : fall((t - end) / 0.15);
                bus[s] += read(SINE, phase) * env * level;
                phase += step;
            }
        }
    }
    return bus;
}

/** A struck tone: partials [[ratio, level]], exponential decay τ, 4 ms attack, faded to zero by `length` s. */
function strike(bus, at, midi, partials, tau, pan, level, { until = Infinity, hold = Math.min(5 * tau, 4) } = {}) {
    const s0 = Math.floor(at * SAMPLE_RATE);
    const end = Math.min(at + hold, until);
    const s1 = Math.min(bus.left.length, Math.ceil(end * SAMPLE_RATE));
    const theta = ((pan + 1) * Math.PI) / 4;
    const l = Math.cos(theta) * Math.SQRT2 * level;
    const r = Math.sin(theta) * Math.SQRT2 * level;
    const base = frequency(midi) / SAMPLE_RATE;
    const steps = partials.map(([ratio]) => base * ratio).filter((step) => step < 0.45);
    const phases = steps.map(() => 0);
    for (let s = s0; s < s1; s++) {
        const into = (s - s0) / SAMPLE_RATE;
        const env = rise(into / 0.004) * Math.exp(-into / tau) * fall((into - (end - at - 0.12)) / 0.12);
        let v = 0;
        for (let k = 0; k < steps.length; k++) {
            v += read(SINE, phases[k]) * partials[k][1];
            phases[k] += steps[k];
        }
        bus.left[s] += v * env * l;
        bus.right[s] += v * env * r;
    }
}

const PIANO = [[1, 1], [2, dB(-14)], [3, dB(-24)]];
const MARIMBA = [[1, 1], [4, dB(-10)]];

/** The chord tones of a segment in octaves 4 and 5, ascending. */
const upper = (segment) => segment.pcs.flatMap((pc) => [60 + pc, 72 + pc]).sort((a, b) => a - b);
const segmentAt = (segments, t) => segments.find((segment) => t >= segment.start - 1e-9 && t < segment.end - 1e-9) ?? segments.at(-1);

/** Karplus-Strong: a delay line of noise, averaged and fed back; 2 s, faded to zero. */
function string(bus, at, midi, rng, pan, level, until) {
    const period = Math.max(2, Math.round(SAMPLE_RATE / frequency(midi)));
    const line = new Float64Array(period);
    for (let i = 0; i < period; i++) line[i] = rng() * 2 - 1;
    for (let pass = 0; pass < 2; pass++) for (let i = 1; i < period; i++) line[i] = 0.5 * (line[i] + line[i - 1]);
    const theta = ((pan + 1) * Math.PI) / 4;
    const l = Math.cos(theta) * Math.SQRT2 * level;
    const r = Math.sin(theta) * Math.SQRT2 * level;
    const s0 = Math.floor(at * SAMPLE_RATE);
    const length = Math.min(2, until - at);
    const s1 = Math.min(bus.left.length, s0 + Math.floor(length * SAMPLE_RATE));
    let index = 0;
    let last = line[period - 1];
    for (let s = s0; s < s1; s++) {
        const into = (s - s0) / SAMPLE_RATE;
        const current = line[index];
        const next = 0.996 * 0.5 * (current + last);
        last = current;
        line[index] = next;
        index = (index + 1) % period;
        const env = rise(into / 0.003) * fall((into - (length - 0.15)) / 0.15);
        bus.left[s] += current * env * l;
        bus.right[s] += current * env * r;
    }
}

function pluck(preset, shape, segments, rng, length) {
    const bus = new Buffer2(length);
    const eighth = shape.barLength / 8;
    let note = 0;
    const side = () => (note++ % 2 === 0 ? -0.35 : 0.35);
    for (let b = 2; b <= shape.loopBars; b++) {
        const final = b === shape.loopBars;
        const start = b * shape.barLength;
        if (final && start > shape.releaseAt) break;
        for (let k = 0; k < 8; k++) {
            if (final && k > 0) break;
            const t = start + k * eighth;
            const segment = segmentAt(segments, t);
            const tones = upper(segment);
            if (preset.pluck === 'piano') {
                const pattern = [1, 0, 1, 1, 0, 1, 0, 0];
                if (!final && !pattern[(k + b) % 8]) continue;
                strike(bus, t, tones[(k + b) % tones.length], PIANO, 0.9, side(), 1);
            } else if (preset.pluck === 'marimba') {
                const pattern = [1, 0, 0, 1, 0, 1, 0, 0, 0, 1, 0, 1, 0, 0, 1, 0];
                if (!final && !pattern[(b % 2) * 8 + k]) continue;
                strike(bus, t, tones[(k + 2 * b) % tones.length], MARIMBA, 0.35, side(), 1, { hold: 1.4 });
            } else if (preset.pluck === 'gated' && final) {
                strike(bus, t, tones[Math.min(2, tones.length - 1)], PIANO, 0.9, 0, 0.8);
            }
        }
        if (final) continue;
        const chord = preset.loop[b % preset.loop.length];
        if (preset.pluck === 'marimba' && b % 2 === 1) {
            string(bus, start + 4 * eighth, 60 + chord.third, rng, 0.2, 0.55, shape.releaseAt);
        }
        if (preset.pluck === 'gated' && chord.motif) {
            chord.motif.forEach((midi, i) => strike(bus, start + i * 2 * eighth, midi, PIANO, 0.9, i % 2 ? 0.35 : -0.35, 0.8));
        }
    }
    if (preset.pluck === 'gated') gated(bus, shape, segments, length);
    return bus;
}

/** focus: the pad's oscillator on the chord tones in octave 4, gated in eighths at 30 % depth (never off). */
function gated(bus, shape, segments, length) {
    const from = 2 * shape.barLength;
    const eighth = shape.barLength / 8;
    for (const segment of segments) {
        if (segment.end <= from) continue;
        const start = Math.max(segment.start, from);
        const s0 = Math.floor(start * SAMPLE_RATE);
        const s1 = Math.min(length, Math.ceil((segment.final ? shape.seconds : segment.end + 0.06) * SAMPLE_RATE));
        segment.pcs.forEach((pc, i) => {
            const step = frequency(60 + pc) / SAMPLE_RATE;
            const pan = i % 2 ? 0.35 : -0.35;
            const theta = ((pan + 1) * Math.PI) / 4;
            const l = Math.cos(theta) * Math.SQRT2 * 0.5;
            const r = Math.sin(theta) * Math.SQRT2 * 0.5;
            let phase = 0.25 * i;
            for (let s = s0; s < s1; s++) {
                const t = s / SAMPLE_RATE;
                let env = rise((t - start) / 0.06);
                env *= segment.final ? finalRelease(t, shape) : fall((t - segment.end) / 0.06);
                const gate = 1 - 0.3 * (0.5 - 0.5 * Math.cos((2 * Math.PI * (t - from)) / eighth));
                const v = read(SAW, phase) * env * gate;
                bus.left[s] += v * l;
                bus.right[s] += v * r;
                phase += step;
            }
        });
    }
}

/** Noise ticks (calm: beats 2 and 4, 40 ms; bright: off-beat eighths, 20 ms), band-passed 2–6 kHz. */
function pulse(preset, shape, rng, length) {
    const bus = new Float64Array(length);
    if (preset.pulse !== 'noise' && preset.pulse !== 'shaker') return bus;
    const quarter = shape.barLength / 4;
    const decay = preset.pulse === 'noise' ? 0.04 : 0.02;
    const hits = [];
    for (let b = 0; b < shape.loopBars; b++) {
        const start = b * shape.barLength;
        const at = preset.pulse === 'noise' ? [1, 3].map((q) => start + q * quarter) : [1, 3, 5, 7].map((e) => start + (e * quarter) / 2);
        hits.push(...at.filter((t) => t >= 8));
    }
    for (const at of hits) {
        const s0 = Math.floor(at * SAMPLE_RATE);
        const s1 = Math.min(length, s0 + Math.floor(8 * decay * SAMPLE_RATE));
        for (let s = s0; s < s1; s++) {
            const into = (s - s0) / SAMPLE_RATE;
            bus[s] += (rng() * 2 - 1) * rise(into / 0.002) * Math.exp(-into / decay) * fall((into - 7 * decay) / decay);
        }
    }
    // Band-pass: two one-pole high-passes at 2 kHz, two one-pole low-passes at 6 kHz.
    const hp = 1 - Math.exp((-2 * Math.PI * 2000) / SAMPLE_RATE);
    const lp = 1 - Math.exp((-2 * Math.PI * 6000) / SAMPLE_RATE);
    for (let pass = 0; pass < 2; pass++) {
        let low = 0;
        for (let s = 0; s < length; s++) {
            low += hp * (bus[s] - low);
            bus[s] -= low;
        }
        let y = 0;
        for (let s = 0; s < length; s++) {
            y += lp * (bus[s] - y);
            bus[s] = y;
        }
    }
    return bus;
}

/** Schroeder reverb: four parallel combs (29.7, 37.1, 41.1, 43.7 ms; 1.6 s decay), two all-passes. */
function reverb(input, offset) {
    const out = new Float64Array(input.length);
    for (const ms of [29.7, 37.1, 41.1, 43.7]) {
        const delay = Math.round((ms / 1000) * SAMPLE_RATE) + offset;
        const feedback = 10 ** ((-3 * delay) / SAMPLE_RATE / 1.6);
        const line = new Float64Array(delay);
        let index = 0;
        for (let s = 0; s < input.length; s++) {
            const y = line[index];
            line[index] = input[s] + feedback * y;
            index = (index + 1) % delay;
            out[s] += y * 0.25;
        }
    }
    for (const [ms, g] of [[5.0, 0.7], [1.7, 0.7]]) {
        const delay = Math.round((ms / 1000) * SAMPLE_RATE) + Math.round(offset / 4);
        const line = new Float64Array(delay);
        let index = 0;
        for (let s = 0; s < out.length; s++) {
            const delayed = line[index];
            const x = out[s];
            const y = -g * x + delayed;
            line[index] = x + g * y;
            index = (index + 1) % delay;
            out[s] = y;
        }
    }
    return out;
}

const rms = (channels, from = 0, to = channels[0].length) => {
    let sum = 0;
    let n = 0;
    for (const channel of channels) {
        for (let s = from; s < to; s++) sum += channel[s] * channel[s];
        n += Math.max(0, to - from);
    }
    return Math.sqrt(sum / Math.max(1, n));
};
const scale = (channels, factor) => channels.forEach((channel) => {
    for (let s = 0; s < channel.length; s++) channel[s] *= factor;
});
/** Scales `channels` so that their RMS over [from, to) is `relative` dB against `reference`. */
const levelTo = (channels, reference, relative, from, to) => {
    const level = rms(channels, from, to);
    if (level > 0) scale(channels, (reference * dB(relative)) / level);
};

/** RBJ biquad high-pass (Butterworth). */
function highPass(channel, cutoff) {
    const w = (2 * Math.PI * cutoff) / SAMPLE_RATE;
    const alpha = Math.sin(w) / (2 * Math.SQRT1_2);
    const a0 = 1 + alpha;
    const b0 = (1 + Math.cos(w)) / 2 / a0;
    const b1 = -(1 + Math.cos(w)) / a0;
    const b2 = b0;
    const a1 = (-2 * Math.cos(w)) / a0;
    const a2 = (1 - alpha) / a0;
    let x1 = 0;
    let x2 = 0;
    let y1 = 0;
    let y2 = 0;
    for (let s = 0; s < channel.length; s++) {
        const x = channel[s];
        const y = b0 * x + b1 * x1 + b2 * x2 - a1 * y1 - a2 * y2;
        x2 = x1;
        x1 = x;
        y2 = y1;
        y1 = y;
        channel[s] = y;
    }
}

/**
 * Integrated loudness (ITU-R BS.1770-4, as ffmpeg's ebur128 measures it) of stereo PCM at 48 kHz: K-weighting,
 * 400 ms blocks every 100 ms, absolute gate -70 LUFS, relative gate -10 LU.
 */
export function integratedLoudness(left, right) {
    const filter = (channel) => {
        const out = new Float64Array(channel.length);
        const stages = [
            [[1.53512485958697, -2.69169618940638, 1.19839281085285], [-1.69065929318241, 0.73248077421585]],
            [[1, -2, 1], [-1.99004745483398, 0.99007225036621]],
        ];
        out.set(channel);
        for (const [[b0, b1, b2], [a1, a2]] of stages) {
            let x1 = 0;
            let x2 = 0;
            let y1 = 0;
            let y2 = 0;
            for (let s = 0; s < out.length; s++) {
                const x = out[s];
                const y = b0 * x + b1 * x1 + b2 * x2 - a1 * y1 - a2 * y2;
                x2 = x1;
                x1 = x;
                y2 = y1;
                y1 = y;
                out[s] = y;
            }
        }
        return out;
    };
    const kl = filter(left);
    const kr = filter(right);
    const block = Math.round(0.4 * SAMPLE_RATE);
    const hop = Math.round(0.1 * SAMPLE_RATE);
    const powers = [];
    for (let start = 0; start + block <= kl.length; start += hop) {
        let sum = 0;
        for (let s = start; s < start + block; s++) sum += kl[s] * kl[s] + kr[s] * kr[s];
        powers.push(sum / block);
    }
    const lufs = (z) => -0.691 + 10 * Math.log10(z);
    const absolute = powers.filter((z) => lufs(z) > -70);
    if (!absolute.length) return -Infinity;
    const mean = (list) => list.reduce((a, b) => a + b, 0) / list.length;
    const threshold = lufs(mean(absolute)) - 10;
    const relative = absolute.filter((z) => lufs(z) > threshold);
    return lufs(mean(relative));
}

/**
 * The bed `bed` (calm, focus, bright; docx is calm) of exactly `seconds`, as { left, right, sampleRate }
 * (Float32Array, -1…1). Deterministic: the same arguments give the same samples.
 */
export function synthesise(bed, seconds, { seed = 2026 } = {}) {
    if (!(seconds > 0)) throw new Error(`A bed needs a length; got ${seconds}`);
    const preset = presetOf(bed);
    const rng = random(seed);
    const length = Math.round(seconds * SAMPLE_RATE);
    const shape = form(bed, length / SAMPLE_RATE);
    const segments = chords(preset, shape);
    const until = Math.floor(shape.finalAt * SAMPLE_RATE);
    const whole = [0, Math.max(1, until)];

    const pads = pad(preset, shape, segments, rng, length);
    if (preset.pulse === 'strings') {
        const strings = pad(preset, shape, segments, rng, length, { octave: -1, from: 10, attack: 3 });
        const from = Math.min(until - 1, Math.floor(10 * SAMPLE_RATE));
        levelTo([strings.left, strings.right], rms([pads.left, pads.right], ...whole), preset.levels.strings, from, Math.max(from + 1, until));
        for (let s = 0; s < length; s++) {
            pads.left[s] += strings.left[s];
            pads.right[s] += strings.right[s];
        }
    }
    lowPass(pads, preset.cutoff);
    const padLevel = rms([pads.left, pads.right], ...whole);

    const low = bass(preset, shape, segments, length);
    levelTo([low], padLevel, preset.levels.bass, ...whole);

    const plucked = pluck(preset, shape, segments, rng, length);
    const pluckFrom = Math.min(until - 1, Math.floor(2 * shape.barLength * SAMPLE_RATE));
    levelTo([plucked.left, plucked.right], padLevel, preset.levels.pluck, pluckFrom, Math.max(pluckFrom + 1, until));

    const ticks = pulse(preset, shape, rng, length);
    const tickFrom = Math.min(until - 1, 8 * SAMPLE_RATE);
    levelTo([ticks], padLevel, preset.levels.pulse ?? -30, tickFrom, Math.max(tickFrom + 1, until));

    // 18 % wet on pad and pluck; the wet signal is brought to the dry signal's level first.
    const left = new Float64Array(length);
    const right = new Float64Array(length);
    for (let s = 0; s < length; s++) {
        left[s] = pads.left[s] + plucked.left[s];
        right[s] = pads.right[s] + plucked.right[s];
    }
    const wetLeft = reverb(left, 0);
    const wetRight = reverb(right, 23);
    const wetLevel = rms([wetLeft, wetRight]);
    const dryLevel = rms([left, right]);
    const wet = wetLevel > 0 ? (0.18 * dryLevel) / wetLevel : 0;
    for (let s = 0; s < length; s++) {
        const t = s / SAMPLE_RATE;
        const tail = finalRelease(t, shape);
        left[s] = (0.82 * left[s] + wet * wetLeft[s] * tail) + low[s] + ticks[s];
        right[s] = (0.82 * right[s] + wet * wetRight[s] * tail) + low[s] + ticks[s];
    }
    highPass(left, 35);
    highPass(right, 35);

    // Master: gain to -20 LUFS through a soft clip whose ceiling is -3 dBFS (a few passes converge).
    const ceiling = dB(CEILING_DBFS);
    const outLeft = new Float32Array(length);
    const outRight = new Float32Array(length);
    let gain = dB(TARGET_LUFS) / Math.max(1e-9, rms([left, right]));
    for (let pass = 0; pass < 5; pass++) {
        for (let s = 0; s < length; s++) {
            outLeft[s] = ceiling * Math.tanh((gain * left[s]) / ceiling);
            outRight[s] = ceiling * Math.tanh((gain * right[s]) / ceiling);
        }
        const measured = integratedLoudness(outLeft, outRight);
        if (!Number.isFinite(measured) || Math.abs(measured - TARGET_LUFS) < 0.05) break;
        gain *= dB(TARGET_LUFS - measured);
    }
    return { left: outLeft, right: outRight, sampleRate: SAMPLE_RATE, bed, seconds: length / SAMPLE_RATE, seed, form: shape };
}

/** 24-bit PCM WAV bytes of a synthesised bed. */
export function wav({ left, right, sampleRate }) {
    const frames = left.length;
    const data = frames * 2 * 3;
    const out = Buffer.alloc(44 + data);
    out.write('RIFF', 0);
    out.writeUInt32LE(36 + data, 4);
    out.write('WAVE', 8);
    out.write('fmt ', 12);
    out.writeUInt32LE(16, 16);
    out.writeUInt16LE(1, 20);
    out.writeUInt16LE(2, 22);
    out.writeUInt32LE(sampleRate, 24);
    out.writeUInt32LE(sampleRate * 6, 28);
    out.writeUInt16LE(6, 32);
    out.writeUInt16LE(24, 34);
    out.write('data', 36);
    out.writeUInt32LE(data, 40);
    let offset = 44;
    const put = (value) => {
        const v = Math.max(-8388608, Math.min(8388607, Math.round(value * 8388607)));
        out.writeIntLE(v, offset, 3);
        offset += 3;
    };
    for (let s = 0; s < frames; s++) {
        put(left[s]);
        put(right[s]);
    }
    return out;
}

export const writeWav = (file, pcm) => writeFileSync(file, wav(pcm));

/**
 * A bed of exactly `ms` milliseconds as a WAV file in `dir` (made once, then reused: the same name is the same
 * bytes).
 */
export function bedFile(dir, bed, ms, { seed = 2026 } = {}) {
    const name = `music-${bed}-${Math.round(ms)}ms-${seed}.wav`;
    const file = join(dir, name);
    if (!existsSync(file)) {
        mkdirSync(dir, { recursive: true });
        writeWav(file, synthesise(bed, Math.round(ms) / 1000, { seed }));
    }
    return file;
}
