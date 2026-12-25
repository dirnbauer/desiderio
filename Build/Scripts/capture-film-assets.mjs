#!/usr/bin/env node
/**
 * Captures the real screens the product film shows (Build/Film/film.html).
 *
 *   node Build/Scripts/capture-film-assets.mjs --base https://webconsulting-typo3-lab.ddev.site
 *
 * Writes into Build/Film/assets/ (git ignores it; the film is rendered from
 * it by Build/Scripts/render-film.mjs):
 *   charts/charts-10-<mode>-<preset>.png   the seed-runs chart in every preset, and dark mode for four of them
 *   preset-colors.json                     each preset's --primary, for the swatch next to its name
 *   lang/home-<lang>.png                   the homepage in English, German, Chinese and Hungarian (2656 × 1660)
 *   wall/NN.jpg                            60 content elements from the catalog (six per group), as 480 × 300 tiles
 *   backend/page-module-feature-grid.png   the backend preview of the 3-column feature grid on the Features
 *                                          page (English, dark), only with --backend-session=<file>
 *
 * The backend preview needs a signed-in backend session: --backend-session
 * names a file that holds the be_typo_user cookie value of an English-speaking
 * administrator, made for the run with the lab's
 * packages/site_package/Build/Film/backend-session.php and ended afterwards.
 * The script never reads or prints a password.
 *
 * --only=charts,lang,wall,backend captures only the parts named.
 *
 * Presets and dark mode are applied the way Build/VisualQa does it; motion is
 * stopped and scroll-reveal content forced visible, so nothing is caught
 * half faded. Needs a seeded showcase site.
 */

import { chromium } from '@playwright/test';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

import { applyPreset, primeMode, settleFonts } from '../VisualQa/lib/state.mjs';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const OUT = join(ROOT, 'Build/Film/assets');
const base = process.argv.find((arg) => arg.startsWith('--base='))?.split('=')[1]
    ?? (process.argv.includes('--base') ? process.argv[process.argv.indexOf('--base') + 1] : 'https://webconsulting-typo3-lab.ddev.site');

const PRESETS = ['b0', 'b4hb38Fyj', 'b3IWPgRwnI', 'b6G5977cw', 'b27GcrRo', 'aurora', 'marine', 'forest', 'ember', 'bloom', 'lagoon', 'gold', 'midnight', 'blossom', 'citrus'];
const DARK = ['b0', 'aurora', 'midnight', 'ember'];
const LANGUAGES = { en: '/', de: '/de/', zh: '/zh/', hu: '/hu/' };
const CATALOG = ['hero-landing-intros', 'features-benefits', 'data-dashboards', 'plans-pricing', 'trust-social-proof', 'people-team', 'leads-conversion', 'content-editorial', 'navigation-wayfinding', 'footers-utility-areas'];
const CALM = '*,*::before,*::after{animation:none!important;transition:none!important;caret-color:transparent!important}'
    + '[class*="reveal"],[data-astro-reveal]{opacity:1!important;transform:none!important}';
const VIEWPORT = { width: 1600, height: 1000 };
const LANG_VIEWPORT = { width: 2656, height: 1660 };
const only = process.argv.find((arg) => arg.startsWith('--only='))?.split('=')[1]?.split(',');
const wanted = (part) => !only || only.includes(part);

for (const dir of ['charts', 'lang', 'wall']) {
    mkdirSync(join(OUT, dir), { recursive: true });
}
const browser = await chromium.launch();

async function context(mode, scale = 1, viewport = VIEWPORT) {
    const created = await browser.newContext({ viewport, ignoreHTTPSErrors: true, deviceScaleFactor: scale });
    await primeMode(created, mode);
    return created;
}

async function open(page, path, { calm = true } = {}) {
    await page.goto(base + path, { waitUntil: 'networkidle', timeout: 120000 });
    if (calm) {
        await page.addStyleTag({ content: CALM });
    }
    await settleFonts(page);
    // Lazy images load on the way down.
    await page.evaluate(async () => {
        for (let y = 0; y < Math.min(document.body.scrollHeight, 8000); y += 600) {
            window.scrollTo(0, y);
            await new Promise((resolve) => setTimeout(resolve, 40));
        }
        window.scrollTo(0, 0);
    });
}

// 1. The chart in every preset, light and (for four) dark. The chart draws in,
//    so this page keeps its motion and waits for it.
const colors = {};
for (const mode of wanted('charts') ? ['light', 'dark'] : []) {
    const ctx = await context(mode);
    const page = await ctx.newPage();
    await open(page, '/desiderio/content-elements/data-dashboards/', { calm: false });
    for (const preset of mode === 'light' ? PRESETS : DARK) {
        await applyPreset(page, preset);
        await page.evaluate(() => {
            const chart = document.querySelector('section.chart-section');
            window.scrollTo(0, chart.getBoundingClientRect().top + window.scrollY - 70);
        });
        await page.waitForTimeout(1600);
        await page.screenshot({ path: join(OUT, `charts/charts-10-${mode}-${preset}.png`) });
        if (mode === 'light') {
            colors[preset] = await page.evaluate(() => getComputedStyle(document.body).getPropertyValue('--primary').trim());
        }
    }
    console.log(`charts ${mode}`);
    await ctx.close();
}
if (wanted('charts')) {
    writeFileSync(join(OUT, 'preset-colors.json'), `${JSON.stringify(colors, null, 1)}\n`);
}

// 2. The homepage in four languages.
if (wanted('lang')) {
    // Wider than the other shots, still 16:10: the film's window shows the top 36 % of the
    // picture, and at this width that is the header and the whole opening section (headline and
    // subline) in every language; German and Hungarian set the headline on three lines.
    const ctx = await context('light', 1, LANG_VIEWPORT);
    const page = await ctx.newPage();
    for (const [code, path] of Object.entries(LANGUAGES)) {
        await open(page, path);
        await page.screenshot({ path: join(OUT, `lang/home-${code}.png`) });
    }
    console.log('languages');
    await ctx.close();
}

// 3. The element wall: per catalog page the six elements with the most
//    pictures, charts and icons, shot at 0.3 scale (480 × 300 tiles).
if (wanted('wall')) {
    const ctx = await context('light', 0.3);
    const page = await ctx.newPage();
    let tile = 0;
    for (const category of CATALOG) {
        await open(page, `/desiderio/content-elements/${category}/`);
        const picks = await page.evaluate(() => [...document.querySelectorAll('a[id^="c"]')]
            .map((anchor, index) => {
                const element = anchor.nextElementSibling;
                const box = element?.getBoundingClientRect();
                const richness = element ? element.querySelectorAll('img, svg, canvas, h2, h3').length : 0;
                return { index, richness, height: box?.height ?? 0, width: box?.width ?? 0 };
            })
            .filter((item) => item.height >= 260 && item.width >= 900)
            .sort((a, b) => b.richness - a.richness)
            .slice(0, 6)
            .map((item) => item.index));
        for (const index of picks) {
            await page.evaluate((i) => {
                const element = document.querySelectorAll('a[id^="c"]')[i].nextElementSibling;
                window.scrollTo(0, element.getBoundingClientRect().top + window.scrollY - 78);
            }, index);
            await page.waitForTimeout(120);
            await page.screenshot({ path: join(OUT, `wall/${String(tile).padStart(2, '0')}.jpg`), type: 'jpeg', quality: 86, clip: { x: 0, y: 78, width: 1600, height: 1000 - 78 } });
            tile++;
        }
    }
    console.log(`wall: ${tile} tiles`);
    await ctx.close();
}

// 4. The backend preview: the page module with the English 3-column feature
//    grid of the Features page (the counts the film names), dark, at 2x. The
//    image keeps the film's 16:10 card; below the element it is filled with
//    the module's background, so no neighbouring element shows.
const session = process.argv.find((arg) => arg.startsWith('--backend-session='))?.split('=')[1];
if (session && wanted('backend')) {
    mkdirSync(join(OUT, 'backend'), { recursive: true });
    const ctx = await browser.newContext({ viewport: VIEWPORT, ignoreHTTPSErrors: true, deviceScaleFactor: 2, colorScheme: 'dark' });
    await ctx.addCookies([{ name: 'be_typo_user', value: readFileSync(session, 'utf8').trim(), url: base }]);
    const page = await ctx.newPage();
    await page.goto(`${base}/typo3/module/web/layout?id=667`, { waitUntil: 'domcontentloaded', timeout: 120000 });
    await page.waitForTimeout(4000);
    const frame = page.frames().find((candidate) => candidate.url().includes('token=')) ?? page.mainFrame();
    await frame.waitForSelector('.t3-page-ce', { timeout: 120000 });
    await frame.addStyleTag({ content: 'input,textarea,select{caret-color:transparent!important} .module-docheader{display:none!important}' });
    const card = () => [...document.querySelectorAll('.t3-page-ce')].find((candidate) => candidate.innerText.includes('What every relaunch needs'));
    await frame.evaluate(`(${card})().scrollIntoView({ block: 'center' })`);
    await page.waitForTimeout(800);
    // Measured after the scroll has settled.
    const box = await frame.evaluate(`(() => { const rect = (${card})().getBoundingClientRect(); return { x: rect.x, y: rect.y, width: rect.width, height: rect.height }; })()`);
    const offset = await (await frame.frameElement()).boundingBox();
    const margin = 16;
    const width = box.width + 2 * margin;
    const height = Math.round(width / 1.6);
    const shot = await page.screenshot({ clip: { x: offset.x + box.x - margin, y: offset.y + box.y - margin, width, height } });
    // Everything below the element (plus 10 px) is painted over with the module's background.
    const keep = Math.round((box.height + margin + 10) * 2);
    const out = join(OUT, 'backend/page-module-feature-grid.png');
    await page.setContent(`<canvas></canvas>`);
    const data = await page.evaluate(async ({ png, keep }) => {
        const image = new Image();
        image.src = `data:image/png;base64,${png}`;
        await image.decode();
        const canvas = document.querySelector('canvas');
        canvas.width = image.width;
        canvas.height = image.height;
        const context2d = canvas.getContext('2d');
        context2d.drawImage(image, 0, 0);
        const [r, g, b] = context2d.getImageData(10, keep + 20, 1, 1).data;
        context2d.fillStyle = `rgb(${r}, ${g}, ${b})`;
        context2d.fillRect(0, keep, image.width, image.height - keep);
        return canvas.toDataURL('image/png').split(',')[1];
    }, { png: shot.toString('base64'), keep });
    writeFileSync(out, Buffer.from(data, 'base64'));
    console.log('backend preview');
    await ctx.close();
}

await browser.close();
