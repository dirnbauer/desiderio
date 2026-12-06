#!/usr/bin/env node
/**
 * Measures the film's music beds (synthesiser.mjs); exits non-zero when one check fails. Nobody listens during
 * a build, so each bed is judged by numbers:
 *
 *   node Build/Film/music/check.mjs                          # every bed at 33, 60, 75 and 125 s
 *   node Build/Film/music/check.mjs --bed=bright --seconds=80.2
 *   node Build/Film/music/check.mjs --json                   # the measurements as JSON
 *
 *   - determinism: two runs with the same input give the same SHA-256;
 *   - no clicks: no step between neighbouring samples above 0.2 of full scale;
 *   - not a test tone: spectral centroid of the whole bed 500 Hz to 2 kHz (bright up to 2.6 kHz), crest factor
 *     above 10 dB, at least 12 distinct pitches sounding over the first 30 s;
 *   - nothing harsh: no octave band above 6 kHz louder than -30 dB against the loudest band;
 *   - loudness -20 LUFS ± 1 (ffmpeg's ebur128 on the WAV), sample peak at most -3 dBFS; left and right
 *     correlated between 0.3 and 0.95;
 *   - the ending: the last 0.5 s below -50 dBFS, and the last chord (the held bar before the release) is the
 *     tonic: of the loop's chords its pitch classes match the sound there best.
 *
 * checkBed() is used by Build/Scripts/render-film.mjs too: the film's bed is measured before it is mixed.
 */

import { spawnSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { CEILING_DBFS, PRESETS, SAMPLE_RATE, TARGET_LUFS, form, presetOf, synthesise, wav, writeWav } from './synthesiser.mjs';

const db = (x) => 20 * Math.log10(Math.max(1e-12, x));

/** In-place radix-2 FFT of re/im (length a power of two). */
function fft(re, im) {
    const n = re.length;
    for (let i = 1, j = 0; i < n; i++) {
        let bit = n >> 1;
        for (; j & bit; bit >>= 1) j ^= bit;
        j ^= bit;
        if (i < j) {
            [re[i], re[j]] = [re[j], re[i]];
            [im[i], im[j]] = [im[j], im[i]];
        }
    }
    for (let size = 2; size <= n; size <<= 1) {
        const angle = (-2 * Math.PI) / size;
        const wr = Math.cos(angle);
        const wi = Math.sin(angle);
        for (let start = 0; start < n; start += size) {
            let cr = 1;
            let ci = 0;
            for (let k = 0; k < size / 2; k++) {
                const a = start + k;
                const b = a + size / 2;
                const tr = re[b] * cr - im[b] * ci;
                const ti = re[b] * ci + im[b] * cr;
                re[b] = re[a] - tr;
                im[b] = im[a] - ti;
                re[a] += tr;
                im[a] += ti;
                const next = cr * wr - ci * wi;
                ci = cr * wi + ci * wr;
                cr = next;
            }
        }
    }
}

/** Magnitude spectra (Hann) of the mono sum, frames of `size` every `hop` samples within [from, to). */
function spectra(mono, size, hop, from = 0, to = mono.length) {
    const window = Float64Array.from({ length: size }, (_, i) => 0.5 - 0.5 * Math.cos((2 * Math.PI * i) / size));
    const frames = [];
    for (let start = from; start + size <= to; start += hop) {
        const re = new Float64Array(size);
        const im = new Float64Array(size);
        for (let i = 0; i < size; i++) re[i] = mono[start + i] * window[i];
        fft(re, im);
        const magnitude = new Float64Array(size / 2);
        for (let k = 0; k < size / 2; k++) magnitude[k] = Math.hypot(re[k], im[k]);
        frames.push(magnitude);
    }
    return frames;
}

function ebur128(pcm) {
    const dir = mkdtempSync(join(tmpdir(), 'music-check-'));
    try {
        const file = join(dir, 'bed.wav');
        writeWav(file, pcm);
        const report = spawnSync('ffmpeg', ['-hide_banner', '-nostats', '-i', file, '-af', 'ebur128=peak=true:framelog=quiet', '-f', 'null', '-'], { encoding: 'utf8' }).stderr;
        const integrated = Number([...report.matchAll(/I:\s+(-?[0-9.]+) LUFS/g)].pop()?.[1]);
        const truePeak = Number(report.match(/True peak:\s*\n\s*Peak:\s+(-?[0-9.]+|-inf) dBFS/)?.[1]);
        return { integrated, truePeak };
    } finally {
        rmSync(dir, { recursive: true, force: true });
    }
}

/** Distinct MIDI pitches whose partials stand out (≥ 3 frames, within 30 dB of the frame's peak, ± 25 cents). */
function pitches(mono, seconds) {
    const size = 8192;
    const frames = spectra(mono, size, size / 2, 0, Math.min(mono.length, Math.round(seconds * SAMPLE_RATE)));
    const seen = new Map();
    for (const magnitude of frames) {
        const peak = Math.max(...magnitude);
        const found = new Set();
        for (let k = 2; k < magnitude.length - 1; k++) {
            const m = magnitude[k];
            if (m < peak * 10 ** (-30 / 20) || m < magnitude[k - 1] || m < magnitude[k + 1]) continue;
            const a = Math.log(magnitude[k - 1] + 1e-12);
            const b = Math.log(m + 1e-12);
            const c = Math.log(magnitude[k + 1] + 1e-12);
            const shift = (0.5 * (a - c)) / (a - 2 * b + c || 1e-12);
            const hz = ((k + shift) * SAMPLE_RATE) / size;
            if (hz < 40 || hz > 5000) continue;
            const midi = 69 + 12 * Math.log2(hz / 440);
            if (Math.abs(midi - Math.round(midi)) <= 0.25) found.add(Math.round(midi));
        }
        for (const midi of found) seen.set(midi, (seen.get(midi) ?? 0) + 1);
    }
    return [...seen].filter(([, count]) => count >= 3).map(([midi]) => midi).sort((a, b) => a - b);
}

/** The loop chord whose pitch classes best match the chroma of [from, to) (cosine similarity). */
function chordAt(mono, bed, from, to) {
    const size = 8192;
    const frames = spectra(mono, size, size / 2, Math.round(from * SAMPLE_RATE), Math.round(to * SAMPLE_RATE));
    const chroma = new Array(12).fill(0);
    for (const magnitude of frames) {
        for (let k = 1; k < magnitude.length; k++) {
            const hz = (k * SAMPLE_RATE) / size;
            if (hz < 60 || hz > 2000) continue;
            chroma[((Math.round(69 + 12 * Math.log2(hz / 440)) % 12) + 12) % 12] += magnitude[k] * magnitude[k];
        }
    }
    const scores = presetOf(bed).loop.map((chord, index) => {
        const template = new Array(12).fill(0);
        for (const pc of chord.segments.at(-1).pcs) template[pc] = 1;
        template[chord.root] += 0.5;
        const dot = template.reduce((sum, v, i) => sum + v * chroma[i], 0);
        const norm = Math.hypot(...template) * Math.hypot(...chroma);
        return { index, score: norm ? dot / norm : 0 };
    });
    return scores.sort((a, b) => b.score - a.score)[0];
}

/** Every measurement of one bed and the list of failed checks. */
export function checkBed(pcm, { bed = pcm.bed, again = null } = {}) {
    const { left, right } = pcm;
    const n = left.length;
    const seconds = n / SAMPLE_RATE;
    const problems = [];
    const mono = new Float64Array(n);
    let peak = 0;
    let step = 0;
    let sum = 0;
    let sl = 0;
    let sr = 0;
    let slr = 0;
    for (let s = 0; s < n; s++) {
        mono[s] = 0.5 * (left[s] + right[s]);
        peak = Math.max(peak, Math.abs(left[s]), Math.abs(right[s]));
        if (s) step = Math.max(step, Math.abs(left[s] - left[s - 1]), Math.abs(right[s] - right[s - 1]));
        sum += left[s] * left[s] + right[s] * right[s];
        sl += left[s] * left[s];
        sr += right[s] * right[s];
        slr += left[s] * right[s];
    }
    const rms = Math.sqrt(sum / (2 * n));
    const correlation = slr / Math.sqrt(sl * sr);
    const sha = createHash('sha256').update(wav(pcm)).digest('hex');
    if (again && createHash('sha256').update(wav(again)).digest('hex') !== sha) problems.push('determinism: a second run gave other bytes');
    if (step > 0.2) problems.push(`click: a step of ${step.toFixed(3)} between neighbouring samples (at most 0.2)`);

    // Average magnitude spectrum of the whole bed: centroid and octave bands.
    const size = 4096;
    const frames = spectra(mono, size, size);
    const average = new Float64Array(size / 2);
    for (const magnitude of frames) for (let k = 0; k < average.length; k++) average[k] += magnitude[k] / frames.length;
    let weighted = 0;
    let total = 0;
    for (let k = 1; k < average.length; k++) {
        const hz = (k * SAMPLE_RATE) / size;
        if (hz < 20) continue;
        weighted += hz * average[k];
        total += average[k];
    }
    const centroid = weighted / total;
    const maxCentroid = bed === 'bright' ? 2600 : 2000;
    if (!(centroid >= 500 && centroid <= maxCentroid)) problems.push(`centroid ${centroid.toFixed(0)} Hz (500 to ${maxCentroid} Hz)`);
    const bands = [];
    for (let centre = 31.25; centre <= 16000; centre *= 2) {
        let energy = 0;
        for (let k = 1; k < average.length; k++) {
            const hz = (k * SAMPLE_RATE) / size;
            if (hz >= centre / Math.SQRT2 && hz < centre * Math.SQRT2) energy += average[k] * average[k];
        }
        bands.push({ centre, level: 10 * Math.log10(energy + 1e-24) });
    }
    const loudest = Math.max(...bands.map((band) => band.level));
    const harsh = bands.filter((band) => band.centre / Math.SQRT2 >= 5600).map((band) => ({ centre: band.centre, relative: band.level - loudest }));
    for (const band of harsh) if (band.relative > -30) problems.push(`harsh: the ${band.centre} Hz octave band is ${band.relative.toFixed(1)} dB against the loudest band (at most -30)`);

    const crest = db(peak) - db(rms);
    if (!(crest > 10)) problems.push(`crest factor ${crest.toFixed(1)} dB (above 10 dB)`);
    const sounding = pitches(mono, Math.min(30, seconds));
    if (seconds >= 30 && sounding.length < 12) problems.push(`${sounding.length} distinct pitches in the first 30 s (at least 12)`);

    const loudness = ebur128(pcm);
    if (!(Math.abs(loudness.integrated - TARGET_LUFS) <= 1)) problems.push(`loudness ${loudness.integrated} LUFS (${TARGET_LUFS} ± 1)`);
    if (db(peak) > CEILING_DBFS + 0.01) problems.push(`sample peak ${db(peak).toFixed(2)} dBFS (at most ${CEILING_DBFS})`);
    if (!(correlation >= 0.3 && correlation <= 0.95)) problems.push(`left/right correlation ${correlation.toFixed(3)} (0.3 to 0.95)`);

    let tailPeak = 0;
    for (let s = Math.max(0, n - SAMPLE_RATE / 2); s < n; s++) tailPeak = Math.max(tailPeak, Math.abs(left[s]), Math.abs(right[s]));
    if (db(tailPeak) >= -50) problems.push(`the last 0.5 s peaks at ${db(tailPeak).toFixed(1)} dBFS (below -50)`);
    const shape = form(bed, seconds);
    const last = chordAt(mono, bed, Math.max(shape.finalAt + 0.4, shape.releaseAt - shape.barLength), shape.releaseAt);
    if (last.index !== 0) problems.push(`the last chord sounds like loop chord ${last.index + 1}, not the tonic`);

    return {
        bed,
        seconds: Number(seconds.toFixed(3)),
        sha256: sha,
        maxStep: Number(step.toFixed(4)),
        centroidHz: Math.round(centroid),
        crestDb: Number(crest.toFixed(1)),
        pitches: sounding.length,
        harshDb: harsh.map((band) => Number(band.relative.toFixed(1))),
        integratedLufs: loudness.integrated,
        truePeakDbtp: loudness.truePeak,
        samplePeakDbfs: Number(db(peak).toFixed(2)),
        correlation: Number(correlation.toFixed(3)),
        tailPeakDbfs: Number(db(tailPeak).toFixed(1)),
        lastChord: last.index === 0 ? 'tonic' : `chord ${last.index + 1}`,
        problems,
    };
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
    const arg = (name) => process.argv.find((value) => value.startsWith(`--${name}=`))?.split('=')[1];
    const beds = arg('bed') ? arg('bed').split(',') : Object.keys(PRESETS);
    const lengths = (arg('seconds') ?? '33,60,75,125').split(',').map(Number);
    const results = [];
    for (const bed of beds) {
        for (const seconds of lengths) {
            const pcm = synthesise(bed, seconds);
            const result = checkBed(pcm, { bed, again: synthesise(bed, seconds) });
            results.push(result);
            if (!process.argv.includes('--json')) {
                console.log(`${result.problems.length ? 'FAIL' : 'ok  '} ${bed.padEnd(6)} ${String(seconds).padStart(6)} s  ${result.integratedLufs} LUFS, peak ${result.samplePeakDbfs} dBFS, `
                    + `centroid ${result.centroidHz} Hz, crest ${result.crestDb} dB, ${result.pitches} pitches, L/R ${result.correlation}, max step ${result.maxStep}, `
                    + `>6 kHz ${result.harshDb.join('/')} dB, tail ${result.tailPeakDbfs} dBFS, last chord ${result.lastChord}`);
                for (const problem of result.problems) console.log(`       ${problem}`);
            }
        }
    }
    if (process.argv.includes('--json')) console.log(JSON.stringify(results, null, 2));
    process.exit(results.some((result) => result.problems.length) ? 1 : 0);
}
