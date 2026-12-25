// Run against a seeded lab. Supply RECORD_MEMBER and RECORD_PASSWORD for protected views.
import { chromium } from 'playwright';
import AxeBuilder from '@axe-core/playwright';
import { mkdir } from 'node:fs/promises';

const base = process.env.RECORD_BASE ?? 'https://webconsulting-typo3-lab.ddev.site';
const out = process.env.RECORD_SCREENSHOTS;
if (out) await mkdir(out, { recursive: true });
const browser = await chromium.launch().catch(() => chromium.launch({channel: 'chrome'}));
const context = await browser.newContext({ignoreHTTPSErrors: true, baseURL: base, reducedMotion: 'reduce'});
const page = await context.newPage();
const failures = [];
const records = '.d-record-card [data-variant=title]';
const views = [
    ['events', '/de/extensions/events/list/', records],
    ['event-search', '/de/extensions/events/search/'],
    ['jobs', '/de/extensions/jobs/list/', records],
    ['addresses', '/de/extensions/addresses/directory/', records],
    ['glossary', '/de/extensions/glossary/terms/', records],
    ['news', '/de/resources/news/', records],
    ['blog', '/blog/', 'article a[rel=bookmark], article h2 a'],
    ['modern', '/14/', 'article h2 a'],
    ['search', '/de/suche/?tx_solr%5Bq%5D=KI'],
    ['address-search', '/de/extensions/addresses/search/'],
];
async function check(name, path, requireGrid = false) {
    const response = await page.goto(path, {waitUntil:'domcontentloaded'});
    if (response.status() !== 200 || !await page.locator('main').count()) {
        failures.push([name, response.status()]);
        return;
    }
    await page.evaluate(() => document.fonts.ready);
    for (const width of [390, 850, 1280]) {
        await page.setViewportSize({width, height: 980});
        await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
        const result = await page.evaluate(() => {
            const first = s => document.querySelector('main ' + s);
            const grid = first('[data-slot=record-grid]');
            const title = first('.d-record-card [data-variant=title]');
            const pager = first('[data-slot=pagination] a');
            const sizes = [...document.querySelectorAll('main [data-slot=fact] dt svg')].map(e => e.getBoundingClientRect().width).filter(Boolean);
            return {
                overflow: document.documentElement.scrollWidth > innerWidth,
                columns: grid && getComputedStyle(grid).gridTemplateColumns.split(' ').length,
                expected: !grid ? null : grid.dataset.layout === 'rows' || innerWidth < 768 ? 1 : innerWidth >= 1024 && grid.querySelector('[data-slot=record-media]') ? 3 : 2,
                gap: grid && getComputedStyle(grid).gap,
                title: title && getComputedStyle(title).fontSize,
                icons: [...new Set(sizes)],
                pager: pager && pager.getBoundingClientRect().height,
                missingLabels: [...document.querySelectorAll('main [data-slot=fact] > dt')].filter(e => !e.textContent.trim()).length,
            };
        });
        console.log(name, width, JSON.stringify(result));
        if (requireGrid && (!result.columns || !result.title) || result.overflow || result.columns !== result.expected || result.gap && result.gap !== '24px'
            || result.title && result.title !== '20px' || result.icons.some(size => size !== 16)
            || result.pager && result.pager !== 36 || result.missingLabels) failures.push([name, width, result]);
        if (out) {
            await page.evaluate(() => {
                const target = document.querySelector('main [data-slot=record-detail],main [data-slot=result-bar],main [data-slot=record-grid],main article,main .d-glossary');
                scrollTo({top: target ? target.getBoundingClientRect().top + scrollY - 112 : 0, behavior:'instant'});
            });
            await page.screenshot({path: out + '/' + name + '-' + width + '.png', animations:'disabled'});
        }
        if (!process.env.RECORD_FAST) {
            const {violations} = await new AxeBuilder({page}).include('main').withTags(['wcag2a','wcag2aa','wcag21a','wcag21aa']).analyze();
            for (const issue of violations) failures.push([name, width, issue.id, issue.nodes.length, issue.nodes[0].target]);
        }
    }
}
try {
    if (process.env.RECORD_MEMBER && process.env.RECORD_PASSWORD) {
        await page.goto('/de/extensions/login/');
        await page.fill('#tx-felogin-input-username', process.env.RECORD_MEMBER);
        await page.fill('#tx-felogin-input-password', process.env.RECORD_PASSWORD);
        await Promise.all([page.waitForNavigation(), page.locator('form:has(#tx-felogin-input-password) button[type=submit]').click()]);
        views.push(['members','/de/extensions/members/directory/',records], ['registrations','/de/extensions/events/my-registrations/',records]);
    }
    for (const [name, path, selector] of views) {
        if (process.env.RECORD_FILTER && !new RegExp(process.env.RECORD_FILTER).test(name)) continue;
        await check(name, path, !['blog', 'modern'].includes(name));
        if (selector) {
            const url = await page.locator('main ' + selector).first().getAttribute('href', {timeout: 2000}).catch(() => null);
            if (url && new URL(url, base).origin === new URL(base).origin) await check(name + '-detail', url);
            else failures.push([name, 'missing local detail link']);
        }
    }
} finally {
    await browser.close();
}
if (failures.length) {
    console.error(JSON.stringify(failures, null, 2));
    process.exitCode = 1;
}
