// Seeded lab, read only. VE_STATE is Playwright storageState for a backend editor
// with access to the demo folders. Include a frontend member session to test fe_users.
import assert from 'node:assert/strict';
import {chromium} from 'playwright';

const baseURL = process.env.LAB_BASE ?? 'https://webconsulting-typo3-lab.ddev.site';
assert(process.env.VE_STATE, 'Set VE_STATE to the editor storageState file.');
const browser = await chromium.launch().catch(() => chromium.launch({channel: 'chrome'}));
try {
    const editor = await browser.newContext({baseURL, storageState: process.env.VE_STATE, ignoreHTTPSErrors: true});
    const visitor = await browser.newContext({baseURL, ignoreHTTPSErrors: true});
    const page = await editor.newPage();
    const cases = [
        ['/extensions/events/list/', 'tx_sfeventmgt_domain_model_event', 'title', 'description'],
        ['/de/extensions/events/list/', 'tx_sfeventmgt_domain_model_event', 'title', 'description'],
        ['/extensions/jobs/list/', 'tx_jobapplications_domain_model_posting', 'title', 'job_description'],
        ['/extensions/glossary/terms/', 'tx_dpnglossary_domain_model_term', 'name', 'tooltiptext'],
        ['/extensions/addresses/directory/', 'tt_address', 'last_name', 'city'],
        ['/resources/news/', 'tx_news_domain_model_news', 'title', 'bodytext'],
        ['/blog/', 'pages', 'title', 'abstract'],
        ['/14/', 'pages', 'title', 'abstract'],
    ];
    if ((await editor.cookies(baseURL)).some(cookie => cookie.name === 'fe_typo_user')) {
        cases.push(['/extensions/members/directory/', 'fe_users', 'last_name', 'company']);
    }

    // Parse the response without running the editor's top-level redirect to the backend.
    async function read(context, path) {
        // Playwright's request errors can include the editor session cookies.
        const response = await context.request.get(path, {timeout: 90000}).catch(() => {
            throw new Error('Request failed for ' + new URL(path, baseURL).pathname);
        });
        assert.equal(response.status(), 200, new URL(response.url()).pathname);
        return response.text();
    }
    const eventIds = new Set();
    for (const [path, table, field, detailField] of cases) {
        const selector = 've-editable-text[table="' + table + '"][field="' + field + '"]';
        const list = await read(editor, path + '?editMode=1');
        const record = await page.evaluate(({list, selector}) => {
            const doc = new DOMParser().parseFromString(list, 'text/html');
            const title = doc.querySelector('main a[href] ' + selector);
            return title && {uid: title.getAttribute('uid'), href: title.closest('a').getAttribute('href')};
        }, {list, selector});
        assert(Number(record?.uid) > 0, path + ' needs an editable record link');
        if (table === 'tx_sfeventmgt_domain_model_event') {
            assert(!eventIds.has(record.uid), 'Translated events need their own editable UID');
            eventIds.add(record.uid);
        }
        const url = new URL(record.href, baseURL);
        assert.equal(url.origin, new URL(baseURL).origin);
        assert.equal(url.searchParams.get('editMode'), '1', path + ' must preserve edit mode');
        const detail = await read(editor, url.href);
        const sameRecord = '[table="' + table + '"][uid="' + record.uid + '"]';
        const fields = await page.evaluate(({detail, sameRecord}) => {
            const doc = new DOMParser().parseFromString(detail, 'text/html');
            return [...doc.querySelectorAll('main :is(ve-editable-text,ve-editable-rich-text)' + sameRecord)]
                .map(el => el.getAttribute('field'));
        }, {detail, sameRecord});
        assert(fields.includes(field) && fields.includes(detailField), path + ' detail fields ' + fields);
        if (table !== 'fe_users') {
            url.searchParams.delete('editMode');
            url.searchParams.delete('ADMCMD_prev');
            for (const publicPath of [path, url.href]) {
                const html = await read(visitor, publicPath);
                assert(!/<ve-editable-|window\.veInfo\s*=/.test(html), path + ' exposed editing controls');
            }
        }
        console.log('OK', path, table, record.uid, fields.join(', '));
    }
} finally {
    await browser.close();
}
