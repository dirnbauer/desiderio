#!/usr/bin/env node
/**
 * Writes the product film's music bed, Build/Film/audio/music.mp3, with the film's own synthesiser
 * (synthesiser.mjs; no generated music of a third party), measured by check.mjs first:
 *
 *   node Build/Film/music/make.mjs            # then: node Build/Scripts/render-film.mjs --remix
 *
 * The bed is exactly as long as it plays: from narration.json `musicAt` to the end of the last scene (the film's
 * length less LEAD and TAIL of film.html), so its last chord rings out where the scenes end. The film's length is
 * that of the current film in Resources/Public/Styleguide/Video (--seconds=… for a new cut). The bed is "bright".
 */

import { execFileSync } from 'node:child_process';
import { readFileSync, readdirSync, rmSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { synthesise, writeWav } from './synthesiser.mjs';
import { checkBed } from './check.mjs';

const ROOT = resolve(dirname(fileURLToPath(import.meta.url)), '../../..');
const AUDIO = join(ROOT, 'Build/Film/audio');
const BED = 'bright';
const html = readFileSync(join(ROOT, 'Build/Film/film.html'), 'utf8');
const constant = (name) => Number(html.match(new RegExp(`const ${name} = (\\d+);`))[1]);
const { musicAt = 0 } = JSON.parse(readFileSync(join(AUDIO, 'narration.json'), 'utf8'));
const argument = process.argv.find((value) => value.startsWith('--seconds='))?.split('=')[1];
const video = join(ROOT, 'Resources/Public/Styleguide/Video');
const current = readdirSync(video).find((name) => /^desiderio-film-[0-9a-f]{8}\.mp4$/.test(name));
const film = argument ? Number(argument) : Number(execFileSync('ffprobe', ['-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', join(video, current)]).toString());
const ms = Math.round(film * 1000) - constant('LEAD') - constant('TAIL') - musicAt;
const pcm = synthesise(BED, ms / 1000);
const result = checkBed(pcm, { bed: BED, again: synthesise(BED, ms / 1000) });
if (result.problems.length) throw new Error(`The ${BED} bed of ${ms} ms fails: ${result.problems.join('; ')}`);
const wav = join(AUDIO, 'music.wav');
writeWav(wav, pcm);
execFileSync('ffmpeg', ['-v', 'error', '-y', '-i', wav, '-c:a', 'libmp3lame', '-b:a', '320k', join(AUDIO, 'music.mp3')]);
rmSync(wav);
console.log(`audio/music.mp3: ${BED}, ${ms} ms, ${result.integratedLufs} LUFS, sha256 ${result.sha256.slice(0, 12)} (PCM)`);
