// Rich text in the editors (Build/Scripts/lib/richtext-css.mjs): the Visual Editor's copies of the
// rich-text rules and the backend form's content stylesheet. Fails when a rule reaches the published
// page's rich text but not CKEditor's editing DOM, or when a generated file is stale.
//
//   node --test Tests/JavaScript/RichTextEditing.test.mjs
import assert from 'node:assert/strict';
import { readdirSync, readFileSync, statSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { test } from 'node:test';
import { fileURLToPath } from 'node:url';
import {
  CONTENTS_ROOT,
  richTextProfile,
  sharedRichTextLook,
  EDITABLE,
  editableLayoutRule,
  editingCopies,
  editingSelector,
  parseCss,
  splitCompounds,
  splitTopLevel,
  stripComments,
  withGeneratedSection,
  withoutGeneratedSection,
  wrapperClassesFromTemplates,
} from '../../Build/Scripts/lib/richtext-css.mjs';

const root = join(dirname(fileURLToPath(import.meta.url)), '../..');
const read = (path) => readFileSync(join(root, path), 'utf8');
const filesUnder = (dir, test) => readdirSync(dir).sort().flatMap((name) => {
  const path = join(dir, name);
  return statSync(path).isDirectory() ? filesUnder(path, test) : (test(path) ? [path] : []);
});
const blockCss = filesUnder(join(root, 'ContentBlocks'), (path) => /assets\/frontend\.css$/.test(path));
const templates = filesUnder(join(root, 'ContentBlocks'), (path) => path.endsWith('.html'))
  .concat(filesUnder(join(root, 'Resources/Private'), (path) => path.endsWith('.html')))
  .map((path) => readFileSync(path, 'utf8'));
const wrappers = wrapperClassesFromTemplates(templates);
const pattern = new RegExp(`\\.(?:${[...wrappers].join('|')})(?![\\w-])`);

test('a rule that reaches rich text gets a copy for the editing DOM, one that does not stays out', () => {
  const cases = [
    ['.textmedia__richtext.d-richtext > * + *', `.textmedia__richtext.d-richtext ${EDITABLE} > * + *`],
    ['.d-richtext > :first-child', `.d-richtext ${EDITABLE} > :first-child`],
    [':is(.d-richtext, .ce-fsc__richtext, .ce-bodytext) li > p:first-child', `:is(.d-richtext, .ce-fsc__richtext, .ce-bodytext) ${EDITABLE} li > p:first-child`],
    ['.content-sidebar :is(.content-sidebar__main, .content-sidebar__sidebar-body).d-richtext li + li', `.content-sidebar :is(.content-sidebar__main, .content-sidebar__sidebar-body).d-richtext ${EDITABLE} li + li`],
    ['.ce-fsc__richtext blockquote cite::before', `.ce-fsc__richtext ${EDITABLE} blockquote cite::before`],
    ['.d-richtext + .actions', null],
    ['.d-richtext', null],
    ['.ce-fsc__richtext::after', null],
    ['.card:not(.d-richtext) p', null],
    ['.card p', null],
  ];
  for (const [selector, expected] of cases) assert.equal(editingSelector(selector, pattern), expected, selector);
  const context = /^(?::where\()?\.desiderio-section\)?$/;
  assert.equal(editingSelector('.desiderio-section :where(h3)', pattern, context), `.desiderio-section ${EDITABLE} :where(h3)`);
  assert.equal(editingSelector('.desiderio-section :where(.btn, button)', pattern, context), null, 'Section rules for controls stay out.');
  assert.deepEqual(
    editableLayoutRule('.privacy-notice__intro', 'display: grid;\n gap: var(--d-spacing-sm);\n color: red;\n grid-row: 3', pattern),
    { selector: `.privacy-notice__intro > ve-editable-rich-text ${EDITABLE}`, body: 'display: grid;\ngap: var(--d-spacing-sm);' },
    'A wrapper that lays out its blocks passes the layout (and only the layout of a container) to the editable.',
  );
});

test('the parser keeps strings, at-rules and selector lists intact', () => {
  const nodes = parseCss(stripComments('/* x { } */ @media (min-width: 1px) { .a > b { content: "}"; } } .c, .d :is(e, f) { color: red }'));
  assert.equal(nodes.length, 2);
  assert.equal(nodes[0].children[0].body, 'content: "}";');
  assert.deepEqual(splitTopLevel(nodes[1].selector, ','), ['.c', '.d :is(e, f)']);
  assert.deepEqual(splitCompounds('.a>b + :is(c, d) ~e').map((part) => part.combinator), ['>', '+', '~', null]);
});

test('every content block carries the current copies of its rich-text rules', () => {
  let withSection = 0;
  for (const path of blockCss) {
    const css = readFileSync(path, 'utf8');
    assert.equal(withGeneratedSection(css, wrappers), css, `${path} is stale: run node Build/Scripts/build-desiderio-css.mjs`);
    if (css !== withoutGeneratedSection(css)) withSection++;
  }
  assert.ok(withSection >= 100, `only ${withSection} content blocks have a generated section`);
});

test('no child combinator after a rich-text wrapper goes without its copy', () => {
  // A content block's own rules: every selector that continues after a wrapper has a copy in the
  // generated section, so the rule reaches the paragraphs inside .ck-content too.
  for (const path of blockCss) {
    const css = readFileSync(path, 'utf8');
    const source = stripComments(withoutGeneratedSection(css));
    const generated = css.slice(withoutGeneratedSection(css).trimEnd().length);
    const walk = (nodes) => {
      for (const node of nodes) {
        if (node.type === 'at') walk(node.children);
        if (node.type !== 'rule') continue;
        for (const selector of splitTopLevel(node.selector, ',')) {
          const copy = editingSelector(selector, pattern);
          if (copy !== null) assert.ok(generated.includes(copy), `${path}: no copy of "${selector}"`);
        }
      }
    };
    walk(parseCss(source));
  }
});

test('desiderio.css holds the copies of the partials and the Visual Editor rules', () => {
  const css = read('Resources/Public/Css/desiderio.css');
  const manifest = read('Resources/Private/Css/desiderio/manifest.txt').split('\n').map((line) => line.trim()).filter(Boolean);
  assert.ok(manifest.includes('25-richtext-editing.css'));
  const sources = manifest.filter((file) => file !== '25-richtext-editing.css')
    .map((file) => ({ name: file, css: read(`Resources/Private/Css/desiderio/${file}`) }));
  const { css: copies } = editingCopies(sources, wrappers, ['desiderio-section']);
  for (const node of parseCss(stripComments(copies))) {
    const rules = node.type === 'at' ? node.children : [node];
    for (const rule of rules) {
      // As build-desiderio-css.mjs minifies: no space around commas.
      const first = splitTopLevel(rule.selector, ',')[0].replace(/\s+/g, ' ').replace(/\s*,\s*/g, ',');
      assert.ok(css.includes(first), `desiderio.css lacks "${first}": run node Build/Scripts/build-desiderio-css.mjs`);
    }
  }
  for (const needle of [
    `.ce-fsc__richtext ${EDITABLE} > * + *`,
    've-editable-rich-text .ck.ck-content.ck-editor__editable.ck-editor__editable_inline',
    've-editable-rich-text .ck-editor__editable li > .ck-list-bogus-paragraph',
    '.desiderio-corporate-template__content) > ve-content-element:first-of-type > .desiderio-section',
  ]) assert.ok(css.includes(needle), needle);
});

for (const file of ['rte-contents-desiderio.css', 'rte-contents-classic.css']) {
  test(`${file} is rooted in the editor and defines the tokens it uses`, () => {
    const css = read(`Resources/Public/Css/${file}`);
    const nodes = parseCss(stripComments(css));
    const rules = nodes.flatMap((node) => (node.type === 'at' ? node.children : [node])).filter((node) => node.type === 'rule');
    assert.ok(rules.length > 50, 'the stylesheet is nearly empty');
    for (const rule of rules) {
      for (const selector of splitTopLevel(rule.selector, ',')) {
        assert.ok(selector === ':root' || selector.startsWith(CONTENTS_ROOT), `"${selector}" is not rooted at ${CONTENTS_ROOT}`);
        assert.doesNotMatch(selector, /\.(d-richtext|ce-fsc__richtext|ce-bodytext|ce-frame)\b/, 'a page wrapper class survived');
      }
    }
    const defined = new Set([...css.matchAll(/(--[\w-]+)\s*:/g)].map((match) => match[1]));
    for (const match of css.matchAll(/var\((--[\w-]+)\s*\)/g)) {
      assert.ok(defined.has(match[1]) || match[1].startsWith('--tw-'), `${match[1]} is used without a value or fallback`);
    }
    assert.match(css, /--foreground: light-dark\(/, 'colours follow the backend scheme');
    assert.match(css, /@font-face\{font-family:Inter Variable/);
    // The backend's .table component (the class of CKEditor's figure.table) is taken back.
    assert.ok(css.includes(`${CONTENTS_ROOT} :where(figure.table){display: table`), 'figure.table');
  });
}

test('the presets load their stylesheets', () => {
  assert.match(read('Configuration/RTE/Desiderio.yaml'), /contentsCss:\n\s+- 'EXT:desiderio\/Resources\/Public\/Css\/rte-contents-desiderio\.css'/);
  const lab = join(root, '../site_package/Configuration/RTE/Default.yaml');
  if (statSync(lab, { throwIfNoEntry: false })) {
    assert.match(readFileSync(lab, 'utf8'), /contentsCss:\n\s+- 'EXT:desiderio\/Resources\/Public\/Css\/rte-contents-classic\.css'/);
  }
});

test('the desiderio preset shows the rich-text look most content blocks share', () => {
  const elements = blockCss.flatMap((path) => {
    const own = filesUnder(join(dirname(path), '..', 'templates'), (file) => file.endsWith('.html')).map((file) => readFileSync(file, 'utf8'));
    if (!own.some((template) => /class="[^"]*\bd-richtext\b/.test(template))) return [];
    return [{ name: path.split('/').at(-3), profile: richTextProfile(readFileSync(path, 'utf8'), wrapperClassesFromTemplates(own)) }];
  });
  assert.ok(elements.length >= 100, `${elements.length} content blocks with rich text`);
  const look = sharedRichTextLook(elements);
  const row = (target, property) => look.table.find((entry) => entry.target === target && entry.property === property);
  // The majority, as measured on 2026-12-05: muted text at text-sm, paragraph and list-item spacing, underlined links.
  assert.equal(row('(root)', 'color').value, 'var(--muted-foreground)');
  assert.equal(row('(root)', 'font-size').value, 'var(--d-text-sm)');
  assert.equal(row('p', 'margin-block-end').value, 'var(--d-spacing-sm)');
  assert.equal(row('a', 'text-decoration-line').value, 'underline');
  // Headings are voted among the elements that style headings.
  assert.ok(look.headingElements.includes('textmedia'));
  assert.equal(row('h2', 'font-weight').value, 'var(--d-weight-semibold)');
  // A vote always names its count, and the chosen value has the most voters.
  for (const entry of look.table) assert.ok(entry.agree >= 1 && entry.agree <= entry.voters, `${entry.target} ${entry.property}`);
  // The generated stylesheet is current: its rules are the vote's (wrapper written as the editor root).
  const css = read('Resources/Public/Css/rte-contents-desiderio.css');
  for (const rule of parseCss(stripComments(look.css))) {
    const selector = rule.selector.replace(/^body/, CONTENTS_ROOT).replace(/\s+/g, ' ');
    assert.ok(css.includes(`${selector}{`), `rte-contents-desiderio.css lacks "${selector}": run node Build/Scripts/build-desiderio-css.mjs`);
  }
});

test('"Muted" in content-block rich text is the muted ink, not Tailwind\'s surface colour', () => {
  const css = read('Resources/Public/Css/desiderio.css');
  assert.ok(css.includes('.d-richtext .text-muted{color: var(--muted-foreground)}'));
  assert.ok(css.includes(`.d-richtext ${EDITABLE} .text-muted{color: var(--muted-foreground)}`), 'and in the Visual Editor');
});

test('the shared heading defaults are the vote of the blocks that style headings, with zero specificity', () => {
  const elements = blockCss.flatMap((path) => {
    const own = filesUnder(join(dirname(path), '..', 'templates'), (file) => file.endsWith('.html')).map((file) => readFileSync(file, 'utf8'));
    if (!own.some((template) => /class="[^"]*\bd-richtext\b/.test(template))) return [];
    return [{ name: path.split('/').at(-3), profile: richTextProfile(readFileSync(path, 'utf8'), wrapperClassesFromTemplates(own)) }];
  });
  const look = sharedRichTextLook(elements);
  const vote = (target, property) => look.table.find((entry) => entry.target === target && entry.property === property)?.value;
  const defaults = parseCss(stripComments(read('Resources/Private/Css/desiderio/28-richtext-defaults.css')));
  const declarations = (selector) => {
    const rule = defaults.find((node) => node.type === 'rule' && node.selector.replace(/\s+/g, ' ') === selector);
    assert.ok(rule, selector);
    return Object.fromEntries(splitTopLevel(rule.body, ';').map((line) => line.split(/:\s*/).map((part) => part.trim())));
  };
  const headings = declarations(':where(.d-richtext) :where(h2, h3, h4, h5, h6)');
  for (const level of ['h2', 'h3', 'h4', 'h5', 'h6']) {
    for (const property of ['color', 'font-size', 'font-weight', 'line-height']) {
      assert.equal(headings[property], vote(level, property), `${level} ${property}: 28-richtext-defaults.css and the vote part ways`);
    }
    assert.equal(declarations(':where(.d-richtext) > * + :where(h2, h3, h4, h5, h6)')['margin-block-start'], vote(`> * + ${level}`, 'margin-block-start'));
  }
  // Zero specificity: every selector of the file is :where() around anything that counts.
  for (const node of defaults.filter((entry) => entry.type === 'rule')) {
    for (const selector of splitTopLevel(node.selector, ',')) {
      assert.match(selector, /^:where\([^)]*\)(\s*(>\s*\*\s*\+\s*)?:where\(.*\))?$/, `${selector} is not zero specificity`);
    }
  }
  // And the editor copies are there (desiderio.css) and in the form's stylesheet.
  const css = read('Resources/Public/Css/desiderio.css');
  assert.ok(css.includes(`:where(.d-richtext) ${EDITABLE} :where(h2,h3,h4,h5,h6)`));
  assert.ok(css.includes(`:where(.d-richtext) ${EDITABLE} :where(figure.table)`));
  assert.ok(read('Resources/Public/Css/rte-contents-desiderio.css').includes(`${CONTENTS_ROOT} :where(figure.table){display: block`));
});

test('both presets load the stored-markup plugin (<em> for italics, no list-item ids)', () => {
  const module = "{ module: '@webconsulting/desiderio/Rte/stored-markup-plugin.js', exports: ['ItalicAsEm', 'NoListItemIds'] }";
  assert.ok(read('Configuration/RTE/Desiderio.yaml').includes(module));
  const lab = join(root, '../site_package/Configuration/RTE/Default.yaml');
  if (statSync(lab, { throwIfNoEntry: false })) assert.ok(readFileSync(lab, 'utf8').includes(module));
  const plugin = read('Resources/Public/JavaScript/Rte/stored-markup-plugin.js');
  assert.match(plugin, /model: 'italic',\s*view: 'em',\s*converterPriority: 'high'/);
  assert.match(plugin, /skipListItemIds: true/);
});
