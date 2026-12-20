<?php

declare(strict_types=1);

/**
 * Deep audit for Desiderio Content Blocks.
 *
 * For each element under ContentBlocks/ContentElements/<name>:
 *  - Parse config.yaml schema (top-level fields + Collection child fields).
 *  - Parse fixture.json (top-level keys + Collection child keys).
 *  - Parse templates/frontend.html for {data.X} and {<alias>.X} refs and
 *    f:render.text(field: '...') with context-aware data/alias detection.
 *  - Cross-check the catalog against these standards:
 *
 *      missing_table_key          Collection field with neither `table:` nor
 *                                 `foreign_table:` → unrelated elements
 *                                 silently share an auto-derived table and
 *                                 renames lose data.
 *      shared_collection_missing_flag
 *                                 `foreign_table:` without both
 *                                 shareAcrossTables and shareAcrossFields →
 *                                 every sharer's children show up in every
 *                                 other sharer's element.
 *      shared_collection_inert_fields
 *                                 `fields:` under a `foreign_table:`
 *                                 collection. The record type's definition
 *                                 wins, so these are dead config.
 *      fixture_missing_field      Configured field not in fixture.json.
 *                                 (Soft: SeedStyleguidePagesCommand fills with
 *                                 a default. Useful to spot demo-content gaps.)
 *      fixture_extra_field        Fixture key not declared in config.yaml.
 *                                 The seed silently drops it → dead data.
 *      collection_child_seed_gap  Collection child field configured but never
 *                                 seeded in any row.
 *      template_unused_field      Configured top-level field never referenced
 *                                 in templates/frontend.html.
 *      template_undeclared_field  {data.X} referenced in template but X is
 *                                 not configured.
 *      variant_field_inert        `variant` Select with no <f:case>, no
 *                                 BEM suffix usage, and no data-attribute.
 *      hardcoded_inline_style     style="..." attribute not bound to data.
 *      missing_default_select     Select field without a default and not
 *                                 required.
 *      hardcoded_color            Raw #hex, oklch(), rgb(), or hsl() in
 *                                 element CSS / templates outside the
 *                                 `var(--token, fallback)` icon contract.
 *      commented_only_field       Top-level field whose only template
 *                                 reference sits inside <f:comment> — dead
 *                                 at render time. (`useExistingField: header`
 *                                 is exempt: it may stay as backend label.)
 *      inline_edit_gap            Text/Textarea field printed as raw
 *                                 {data.x}/{alias.x} in content position and
 *                                 never wrapped with f:render.text — the
 *                                 Visual Editor cannot inline-edit it.
 *      raw_link_field_href        A Content Blocks Link field's ->url printed
 *                                 raw in an output attribute (href/action/
 *                                 data-*) instead of resolved via
 *                                 f:uri.typolink — the v14 Record API hands
 *                                 templates the raw typolink (t3://page?uid=N),
 *                                 so internal links render dead. File-field
 *                                 .url (a real path) and f:if condition guards
 *                                 are exempt.
 *
 * Usage:
 *   php scripts/audit-content-elements.php
 *   php scripts/audit-content-elements.php /path/to/repo > /tmp/audit.json
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;

$root = rtrim($argv[1] ?? dirname(__DIR__), '/');
$elementsDir = $root . '/ContentBlocks/ContentElements';

if (!is_dir($elementsDir)) {
    fwrite(STDERR, "ContentBlocks/ContentElements not found at $elementsDir\n");
    exit(2);
}

function parseYamlSimple(string $path): array
{
    $r = Yaml::parseFile($path);
    return is_array($r) ? $r : [];
}

function collectFieldDefs(array $fields, string $prefix = ''): array
{
    $out = [];
    foreach ($fields as $f) {
        if (!is_array($f) || empty($f['identifier'])) continue;
        $id = $f['identifier'];
        $type = $f['type'] ?? '';
        $key = $prefix === '' ? $id : "$prefix.$id";
        $out[$key] = $f;
        if ($type === 'Collection' && isset($f['fields']) && is_array($f['fields'])) {
            $out += collectFieldDefs($f['fields'], $key);
        }
        if ($type === 'Palette' && isset($f['fields']) && is_array($f['fields'])) {
            $out += collectFieldDefs($f['fields'], $prefix);
        }
    }
    return $out;
}

function flattenFixtureKeys(array $fixture, string $prefix = ''): array
{
    $out = [];
    foreach ($fixture as $k => $v) {
        if (str_starts_with((string)$k, '_')) continue;
        $key = $prefix === '' ? (string)$k : "$prefix.$k";
        $out[$key] = $v;
        if (is_array($v) && array_is_list($v) && isset($v[0]) && is_array($v[0])) {
            foreach ($v as $row) {
                if (!is_array($row)) continue;
                foreach ($row as $ck => $cv) {
                    if (str_starts_with((string)$ck, '_')) continue;
                    $out["$key.$ck"] = true;
                }
            }
        }
    }
    return $out;
}

function extractTemplateVarRefs(string $tpl): array
{
    $refs = ['data' => [], 'aliases' => []];
    if (preg_match_all('/\{([a-zA-Z][a-zA-Z0-9_]*)\.([a-zA-Z_][a-zA-Z0-9_.]*)\}/', $tpl, $m, PREG_SET_ORDER)) {
        foreach ($m as $hit) {
            $alias = $hit[1];
            $field = explode('.', $hit[2])[0];
            if ($alias === 'data') { $refs['data'][$field] = true; }
            else { $refs['aliases'][$alias][$field] = true; }
        }
    }
    if (preg_match_all("/f:render\.text\s*\(\s*field:\s*['\"]([a-zA-Z_][a-zA-Z0-9_]*)['\"]/", $tpl, $rm, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
        foreach ($rm as $hit) {
            $field = $hit[1][0];
            $offset = $hit[0][1];
            $window = substr($tpl, max(0, $offset - 80), 80);
            if (preg_match('/\b([a-zA-Z][a-zA-Z0-9_]*)\s*->\s*$/', $window, $am)) {
                $alias = $am[1];
                if ($alias === 'data') { $refs['data'][$field] = true; }
                else { $refs['aliases'][$alias][$field] = true; }
            } else {
                $refs['data'][$field] = true;
            }
        }
    }
    // {data.X} (Fluid context) — exclude any inside <script>...</script> blocks
    // because JS often uses a local `data` variable name unrelated to Fluid.
    $tplStripped = preg_replace('/<script\b[^>]*>.*?<\/script>/s', '', $tpl) ?? $tpl;
    if (preg_match_all("/\bdata\.([a-zA-Z_][a-zA-Z0-9_]*)/", $tplStripped, $rm3)) {
        foreach ($rm3[1] as $n) { $refs['data'][$n] = true; }
    }
    return $refs;
}

function stripFluidComments(string $tpl): string
{
    $out = preg_replace('/<f:comment\b[^>]*>.*?<\/f:comment>/s', '', $tpl) ?? $tpl;
    return preg_replace('/<f:comment\b[^>]*\/>/', '', $out) ?? $out;
}

/**
 * Map f:for loop aliases to their canonical field path, e.g.
 * as="item" over {data.items} → item => 'items'; nested loops over
 * {group.pages} resolve through the outer alias (group.pages → 'groups.pages').
 */
function buildLoopAliasMap(string $tpl): array
{
    $map = [];
    if (!preg_match_all('/<f:for\b[^>]*>/', $tpl, $tags)) {
        return $map;
    }
    $raw = [];
    foreach ($tags[0] as $tag) {
        if (preg_match('/\beach="\{([a-zA-Z][a-zA-Z0-9_]*)\.([a-zA-Z_][a-zA-Z0-9_.]*)\}"/', $tag, $em)
            && preg_match('/\bas="([a-zA-Z][a-zA-Z0-9_]*)"/', $tag, $am)) {
            $raw[] = ['base' => $em[1], 'path' => $em[2], 'as' => $am[1]];
        }
    }
    // Iterate so aliases defined by outer loops resolve inner ones.
    for ($pass = 0; $pass < 3; $pass++) {
        foreach ($raw as $r) {
            if ($r['base'] === 'data') {
                $map[$r['as']] = $r['path'];
            } elseif (isset($map[$r['base']])) {
                $map[$r['as']] = $map[$r['base']] . '.' . $r['path'];
            }
        }
    }
    return $map;
}

/** Canonical field keys wrapped anywhere via `-> f:render.text(field: ...)`. */
function collectRenderTextFields(string $tpl, array $aliasMap): array
{
    $wrapped = [];
    if (preg_match_all("/f:render\.text\s*\(\s*field:\s*['\"]([a-zA-Z_][a-zA-Z0-9_]*)['\"]/", $tpl, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
        foreach ($m as $hit) {
            $field = $hit[1][0];
            $offset = (int)$hit[0][1];
            $window = substr($tpl, max(0, $offset - 80), min(80, $offset));
            $alias = 'data';
            if (preg_match('/\b([a-zA-Z][a-zA-Z0-9_]*)\s*->\s*$/', $window, $am)) {
                $alias = $am[1];
            }
            if ($alias === 'data') {
                $wrapped[$field] = true;
            } elseif (isset($aliasMap[$alias])) {
                $wrapped[$aliasMap[$alias] . '.' . $field] = true;
            }
        }
    }
    return $wrapped;
}

/** True when the offset sits inside a tag (attribute position), not element content. */
function isAttributePosition(string $tpl, int $offset): bool
{
    // Mask Fluid's "->" so the arrow's ">" is not mistaken for a tag close.
    $head = str_replace('->', '__', substr($tpl, 0, $offset));
    $lt = strrpos($head, '<');
    $gt = strrpos($head, '>');
    return $lt !== false && ($gt === false || $lt > $gt);
}

/**
 * Content Blocks Link fields whose ->url is emitted RAW in an output attribute
 * (href, action, data-*) instead of being resolved via f:uri.typolink. The v14
 * Record API hands templates the raw typolink parameter (t3://page?uid=N), so
 * internal page links render as dead t3:// hrefs. File fields are excluded
 * (their ->url is a real public path); f:if condition guards on the raw .url
 * stay (the attribute name 'condition' is skipped). Accessors resolve through
 * the loop alias map so collection subfields (item.link → items.link) classify.
 *
 * @param array<string, array<string, mixed>> $defs     collectFieldDefs() output
 * @param array<string, string>               $aliasMap buildLoopAliasMap() output
 * @return list<array{attr: string, field: string}>
 */
function findRawLinkFieldHrefs(string $tpl, array $defs, array $aliasMap): array
{
    $hits = [];
    if (!preg_match_all('/([a-zA-Z][a-zA-Z0-9_-]*)="\{([a-zA-Z][a-zA-Z0-9_.]*)\.url\}"/', $tpl, $ms, PREG_SET_ORDER)) {
        return $hits;
    }
    foreach ($ms as $m) {
        [, $attr, $accessor] = $m;
        if ($attr === 'condition') continue;
        $parts = explode('.', $accessor);
        $alias = array_shift($parts);
        $fieldPath = implode('.', $parts);
        if ($fieldPath === '') continue;
        if ($alias === 'data') {
            $canonical = $fieldPath;
        } elseif (isset($aliasMap[$alias])) {
            $canonical = $aliasMap[$alias] . '.' . $fieldPath;
        } else {
            continue;
        }
        if (($defs[$canonical]['type'] ?? null) === 'Link') {
            $hits[] = ['attr' => $attr, 'field' => $canonical];
        }
    }
    return $hits;
}

/**
 * Text/Textarea fields printed raw in content position while never being
 * wrapped with f:render.text anywhere in the (comment-stripped) template.
 * Returns canonical field key => occurrence count.
 */
function findInlineEditGaps(string $tplLive, array $defs): array
{
    $stripped = preg_replace('/<script\b[^>]*>.*?<\/script>/s', '', $tplLive) ?? $tplLive;
    $stripped = preg_replace('/<style\b[^>]*>.*?<\/style>/s', '', $stripped) ?? $stripped;
    // f:variable tag content is a capture, not display output — a wrapper there
    // would leak editable markup into the variable value.
    $stripped = preg_replace('/<f:variable\b[^>]*>.*?<\/f:variable>/s', '', $stripped) ?? $stripped;
    $stripped = preg_replace('/<!--.*?-->/s', '', $stripped) ?? $stripped;
    $aliasMap = buildLoopAliasMap($stripped);
    $wrapped = collectRenderTextFields($stripped, $aliasMap);

    $textLike = [];
    foreach ($defs as $key => $def) {
        $type = $def['type'] ?? '';
        if (in_array($type, ['Text', 'Textarea'], true)) {
            $textLike[$key] = true;
            continue;
        }
        $leaf = str_contains($key, '.') ? substr($key, (int)strrpos($key, '.') + 1) : $key;
        if (!empty($def['useExistingField']) && in_array($leaf, ['header', 'subheader', 'bodytext'], true)) {
            $textLike[$key] = true;
        }
    }

    $gaps = [];
    if (preg_match_all('/\{([a-zA-Z][a-zA-Z0-9_]*)\.([a-zA-Z_][a-zA-Z0-9_]*)((?:\s*->[^}]*)?)\}/', $stripped, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
        foreach ($m as $hit) {
            $base = $hit[1][0];
            $field = $hit[2][0];
            $chain = $hit[3][0];
            $offset = (int)$hit[0][1];
            if ($base === 'data') {
                $key = $field;
            } elseif (isset($aliasMap[$base])) {
                $key = $aliasMap[$base] . '.' . $field;
            } else {
                continue;
            }
            if (!isset($textLike[$key]) || isset($wrapped[$key])) continue;
            if (str_contains($chain, 'f:render.text')) continue;
            if (isAttributePosition($stripped, $offset)) continue;
            $gaps[$key] = ($gaps[$key] ?? 0) + 1;
        }
    }
    return $gaps;
}

function findVariantBranches(string $tpl): array
{
    $branches = [];
    if (preg_match_all('/<f:case\s+value=["\']([^"\']+)["\']/', $tpl, $m)) {
        foreach ($m[1] as $v) $branches[$v] = true;
    }
    if (preg_match('/(?:--|-)\{data\.variant[^}]*\}/', $tpl)) {
        $branches['__suffix_class'] = true;
    }
    if (preg_match('/data-variant=["\']?\{data\.variant/', $tpl)) {
        $branches['__data_attr'] = true;
    }
    return $branches;
}

/**
 * Intentionally unwrapped text outputs, keyed "<element>:<field>". These sit
 * inside formatting ViewHelpers (f:format.number etc.) or feed chart data
 * where an edit-mode wrapper would corrupt the rendered value; the fields
 * stay editable through the backend form / VE field chooser instead.
 */
const INLINE_EDIT_ALLOWLIST = [
    // Rendered through f:format.number and mirrored into the chart drawing —
    // an edit-mode wrapper would corrupt the formatted value.
    'chart:data_points.point_value',
    // sr-only label; the same value doubles as the input's placeholder
    // attribute, so there is no visible text output to edit inline.
    'hero-search:placeholder',
];

$problems = [];
$summary = [
    'total' => 0,
    'missing_table_key' => 0,
    'shared_collection_missing_flag' => 0,
    'shared_collection_inert_fields' => 0,
    'fixture_missing_field' => 0,
    'fixture_extra_field' => 0,
    'collection_child_seed_gap' => 0,
    'template_unused_field' => 0,
    'template_undeclared_field' => 0,
    'variant_field_inert' => 0,
    'hardcoded_inline_style' => 0,
    'missing_default_select' => 0,
    'hardcoded_color' => 0,
    'no_template_at_all' => 0,
    'commented_only_field' => 0,
    'inline_edit_gap' => 0,
    'raw_link_field_href' => 0,
    'css_nonstandard_breakpoint' => 0,
    'css_hardcoded_dark_selector' => 0,
    'css_raw_font_family' => 0,
    'css_fixed_width_overflow' => 0,
    'css_untokenised_typography' => 0,
    'css_untokenised_spacing' => 0,
    'appearance_field_unwired' => 0,
    // Advisory: reported so the visual sweep knows which elements to eyeball
    // at 390px, never gated (a single-column stack legitimately needs no query).
    'css_static_multicolumn' => 0,
];

foreach (scandir($elementsDir) as $entry) {
    if ($entry === '.' || $entry === '..') continue;
    $dir = "$elementsDir/$entry";
    if (!is_dir($dir)) continue;
    $cfgPath = "$dir/config.yaml";
    if (!is_file($cfgPath)) continue;

    $summary['total']++;
    $cfg = parseYamlSimple($cfgPath);
    $cfgRaw = (string)file_get_contents($cfgPath);
    $defs = collectFieldDefs($cfg['fields'] ?? []);
    $topDefs = [];
    foreach ($defs as $key => $def) {
        if (!str_contains($key, '.')) { $topDefs[$key] = $def; }
    }

    $fixturePath = "$dir/fixture.json";
    $fixture = is_file($fixturePath) ? (json_decode((string)file_get_contents($fixturePath), true) ?: []) : [];
    $fixtureKeys = flattenFixtureKeys($fixture);

    $tplPath = "$dir/templates/frontend.html";
    if (!is_file($tplPath)) {
        $problems[$entry][] = ['type' => 'no_template_at_all'];
        $summary['no_template_at_all']++;
        continue;
    }
    $tpl = (string)file_get_contents($tplPath);
    $refs = extractTemplateVarRefs($tpl);
    $tplLive = stripFluidComments($tpl);
    $refsLive = extractTemplateVarRefs($tplLive);

    foreach ($defs as $key => $def) {
        if (($def['type'] ?? '') !== 'Collection' || str_contains($key, '.')) {
            continue;
        }

        $sharesTable = !empty($def['foreign_table']);
        if (empty($def['table']) && !$sharesTable) {
            $problems[$entry][] = ['type' => 'missing_table_key', 'field' => $key];
            $summary['missing_table_key']++;
        }

        // Content Blocks requires BOTH flags on every sharer. With one missing
        // the children are matched too loosely and appear in each sharer's
        // element — silently, with no error anywhere.
        if ($sharesTable && (empty($def['shareAcrossTables']) || empty($def['shareAcrossFields']))) {
            $problems[$entry][] = ['type' => 'shared_collection_missing_flag', 'field' => $key];
            $summary['shared_collection_missing_flag']++;
        }

        // `fields:` under a `foreign_table:` collection is inert — the record
        // type's definition wins — so leaving it is a trap for whoever edits it.
        if ($sharesTable && !empty($def['fields'])) {
            $problems[$entry][] = ['type' => 'shared_collection_inert_fields', 'field' => $key];
            $summary['shared_collection_inert_fields']++;
        }
    }

    foreach ($topDefs as $key => $def) {
        $type = $def['type'] ?? '';
        if (in_array($type, ['Tab', 'Linebreak', 'Palette'], true)) continue;
        if (!array_key_exists($key, $fixtureKeys)) {
            $problems[$entry][] = ['type' => 'fixture_missing_field', 'field' => $key, 'fieldType' => $type];
            $summary['fixture_missing_field']++;
        }
    }

    foreach ($defs as $key => $def) {
        if (!str_contains($key, '.')) continue;
        [$parent, $child] = explode('.', $key, 2);
        if (str_contains($child, '.')) continue;
        $childRows = $fixture[$parent] ?? null;
        if (!is_array($childRows) || !$childRows) continue;
        $hasAny = false;
        foreach ($childRows as $row) {
            if (is_array($row) && array_key_exists($child, $row)) { $hasAny = true; break; }
        }
        if (!$hasAny) {
            $problems[$entry][] = ['type' => 'collection_child_seed_gap', 'field' => $key];
            $summary['collection_child_seed_gap']++;
        }
    }

    foreach ($fixture as $k => $_) {
        if (str_starts_with((string)$k, '_')) continue;
        // The shared Appearance palette's anchor, which no config.yaml declares;
        // the seeders keep it (StarterContentBuilder, StyleguideFixtureResolver).
        if ((string)$k === 'tx_desiderio_anchor') continue;
        if (!isset($topDefs[$k])) {
            $problems[$entry][] = ['type' => 'fixture_extra_field', 'field' => (string)$k];
            $summary['fixture_extra_field']++;
        }
    }

    $tplDataRefs = $refs['data'];
    foreach ($topDefs as $key => $def) {
        $type = $def['type'] ?? '';
        if (in_array($type, ['Tab', 'Linebreak', 'Palette'], true)) continue;
        $isUseExisting = !empty($def['useExistingField']);
        if ($isUseExisting && in_array($key, ['CType', 'sys_language_uid'], true)) continue;
        if (!isset($tplDataRefs[$key])) {
            $problems[$entry][] = ['type' => 'template_unused_field', 'field' => $key, 'fieldType' => $type];
            $summary['template_unused_field']++;
        }
    }

    foreach ($tplDataRefs as $field => $_) {
        // frame_class + the space fields come from the Desiderio/Appearance
        // basic, not the element's own fields: — declared there, consumed here.
        if (in_array($field, ['uid', 'pid', 'header', 'header_position', 'header_link', 'header_layout', 'subheader', 'CType', 'tx_desiderio', 'tx_desiderio_anchor', 'frame_class', 'space_before_class', 'space_after_class'], true)) continue;
        if (!isset($topDefs[$field])) {
            $problems[$entry][] = ['type' => 'template_undeclared_field', 'field' => $field];
            $summary['template_undeclared_field']++;
        }
    }

    foreach ($topDefs as $key => $def) {
        $type = $def['type'] ?? '';
        if (in_array($type, ['Tab', 'Linebreak', 'Palette'], true)) continue;
        if (!empty($def['useExistingField']) && in_array($key, ['CType', 'sys_language_uid', 'header'], true)) continue;
        if (isset($refs['data'][$key]) && !isset($refsLive['data'][$key])) {
            $problems[$entry][] = ['type' => 'commented_only_field', 'field' => $key, 'fieldType' => $type];
            $summary['commented_only_field']++;
        }
    }

    foreach (findInlineEditGaps($tplLive, $defs) as $key => $count) {
        if (in_array("$entry:$key", INLINE_EDIT_ALLOWLIST, true)) continue;
        $problems[$entry][] = ['type' => 'inline_edit_gap', 'field' => $key, 'occurrences' => $count];
        $summary['inline_edit_gap']++;
    }

    $linkAliasMap = buildLoopAliasMap($tplLive);
    foreach (findRawLinkFieldHrefs($tplLive, $defs, $linkAliasMap) as $hit) {
        $problems[$entry][] = ['type' => 'raw_link_field_href', 'field' => $hit['field'], 'attr' => $hit['attr']];
        $summary['raw_link_field_href']++;
    }

    if (isset($topDefs['variant'])) {
        $variantDef = $topDefs['variant'];
        $type = $variantDef['type'] ?? '';
        if ($type === 'Select') {
            $branches = findVariantBranches($tpl);
            if (count($branches) === 0) {
                $problems[$entry][] = ['type' => 'variant_field_inert', 'field' => 'variant'];
                $summary['variant_field_inert']++;
            } else {
                $items = array_map(static fn ($it) => $it['value'] ?? null, $variantDef['items'] ?? []);
                $items = array_filter($items, static fn ($v) => $v !== null);
                $hasReal = false;
                foreach ($branches as $b => $_) {
                    if (str_starts_with($b, '__')) { $hasReal = true; break; }
                    if (in_array($b, $items, true)) { $hasReal = true; break; }
                }
                if (!$hasReal) {
                    $problems[$entry][] = ['type' => 'variant_field_inert', 'field' => 'variant', 'reason' => 'no branch matches configured options'];
                    $summary['variant_field_inert']++;
                }
            }
        }
    }

    if (preg_match_all('/style=("|\')([^"\']*)\1/', $tpl, $sm)) {
        foreach ($sm[2] as $styleVal) {
            if (str_contains($styleVal, '{')) continue;
            if (preg_match('/^\s*display:\s*none\s*;?\s*$/', $styleVal)) continue;
            $problems[$entry][] = ['type' => 'hardcoded_inline_style', 'value' => $styleVal];
            $summary['hardcoded_inline_style']++;
        }
    }

    foreach ($topDefs as $key => $def) {
        $type = $def['type'] ?? '';
        if ($type !== 'Select') continue;
        if (!isset($def['default']) && empty($def['required'])) {
            $problems[$entry][] = ['type' => 'missing_default_select', 'field' => $key];
            $summary['missing_default_select']++;
        }
    }

    foreach ([$tplPath, "$dir/assets/frontend.css"] as $f) {
        if (!is_file($f)) continue;
        $content = (string)file_get_contents($f);
        if (preg_match_all('/(?<!var\()\b(?:#[0-9a-fA-F]{3,8}\b|oklch\([^)]+\)|rgba?\([^)]+\)|hsla?\([^)]+\))/', $content, $cm)) {
            foreach ($cm[0] as $hit) {
                $pos = strpos($content, $hit);
                if ($pos !== false) {
                    $context = substr($content, max(0, $pos - 30), 60);
                    if (preg_match('/var\(--[\w-]+\s*,\s*#[0-9a-fA-F]{3,8}\)/', $context)) continue;
                }
                $problems[$entry][] = ['type' => 'hardcoded_color', 'file' => basename($f), 'value' => $hit];
                $summary['hardcoded_color']++;
            }
        }
    }

    // The Appearance tab's promise: an element that offers frame_class and the
    // space fields must actually render them. This whole basic replaced core's
    // TYPO3/Appearance precisely because four controls sat in every form doing
    // nothing — this rule keeps that from regressing one element at a time.
    if (str_contains($cfgRaw, 'Desiderio/Appearance')) {
        foreach (['frame_class', 'space_before_class', 'space_after_class'] as $appearanceField) {
            if (!str_contains($tpl, 'data.' . $appearanceField)) {
                $problems[$entry][] = ['type' => 'appearance_field_unwired', 'field' => $appearanceField];
                $summary['appearance_field_unwired']++;
            }
        }
    }

    // --- Element CSS hygiene -------------------------------------------------
    // These four catch whole classes of theming and responsive bugs that would
    // otherwise only surface as a screenshot someone has to eyeball, and each
    // is currently at zero, so gating them is free.
    $cssPath = "$dir/assets/frontend.css";
    if (is_file($cssPath)) {
        $css = (string)file_get_contents($cssPath);

        // Breakpoints were normalised to 480/640/768/1024 (see CHANGELOG 2.x).
        // A one-off width means one element reflows where its neighbours do not,
        // which reads as a bug in the page rather than in the element.
        $allowedBreakpoints = [480, 640, 768, 1024];
        if (preg_match_all('/@(?:media|container)[^{]*?\(\s*(?:min|max)-width\s*:\s*([0-9.]+)(px|rem)/i', $css, $bm, PREG_SET_ORDER)) {
            foreach ($bm as $match) {
                $pixels = (float)$match[1] * (strtolower($match[2]) === 'rem' ? 16 : 1);
                // Exact complements are deliberate and count as normalised in
                // both directions: `max-width: 639px` complements
                // `min-width: 640px`, and `min-width: 769px` complements
                // `max-width: 768px`.
                $rounded = (int)round($pixels);
                $normalized = in_array($rounded, $allowedBreakpoints, true)
                    || in_array($rounded + 1, $allowedBreakpoints, true)
                    || in_array($rounded - 1, $allowedBreakpoints, true);
                if (!$normalized) {
                    $problems[$entry][] = ['type' => 'css_nonstandard_breakpoint', 'value' => $match[1] . $match[2]];
                    $summary['css_nonstandard_breakpoint']++;
                }
            }
        }

        // Dark mode is a `.dark` class toggled by desiderio.js from a stored
        // preference. A prefers-color-scheme block ignores that toggle, so the
        // element would stay light while the rest of the page went dark.
        if (preg_match('/prefers-color-scheme/i', $css)) {
            $problems[$entry][] = ['type' => 'css_hardcoded_dark_selector', 'file' => 'frontend.css'];
            $summary['css_hardcoded_dark_selector']++;
        }

        // A literal font-family defeats the per-preset font swap: presets ship
        // four different families through --d-font-*.
        if (preg_match_all('/font-family\s*:\s*([^;]+);/i', $css, $fm, PREG_SET_ORDER)) {
            foreach ($fm as $match) {
                if (!str_contains($match[1], 'var(--')) {
                    $problems[$entry][] = ['type' => 'css_raw_font_family', 'value' => trim($match[1])];
                    $summary['css_raw_font_family']++;
                }
            }
        }

        // A fixed width wider than the narrowest content box (375px viewport
        // minus the body's 16px gutters) overflows the smallest phone unless it
        // is capped. Media-query preludes are stripped first: without that, the
        // 71 `max-width: 768px` conditions in the catalog would all read as
        // declarations.
        $declarationsOnly = (string)preg_replace('/@(?:media|container)[^{]*/', '', $css);
        if (preg_match_all('/(?<![a-z-])(?:min-)?width\s*:\s*([0-9.]+)px/i', $declarationsOnly, $wm, PREG_SET_ORDER)) {
            foreach ($wm as $match) {
                if ((float)$match[1] > 343 && !preg_match('/max-width\s*:\s*100%/i', $css)) {
                    $problems[$entry][] = ['type' => 'css_fixed_width_overflow', 'value' => $match[1] . 'px'];
                    $summary['css_fixed_width_overflow']++;
                }
            }
        }

        // Typography must come from the scale, never from a literal. Leading in
        // particular: before it was tokenised the catalog used 16 different
        // line-heights and heading-scale text overlapped body-scale text almost
        // completely, so the same size breathed differently from element to
        // element. `0` and `1` stay allowed — those are layout resets for icons
        // and SVG, not typography.
        $typography = [
            'line-height' => '/(?<![a-z-])line-height\s*:\s*([0-9.]+)\s*;/i',
            'font-weight' => '/(?<![a-z-])font-weight\s*:\s*([0-9]+)\s*;/i',
            'letter-spacing' => '/(?<![a-z-])letter-spacing\s*:\s*(-?[0-9.]+em)\s*;/i',
        ];
        foreach ($typography as $property => $pattern) {
            if (preg_match_all($pattern, $css, $tm, PREG_SET_ORDER)) {
                foreach ($tm as $match) {
                    if ($property === 'line-height' && in_array($match[1], ['0', '1'], true)) {
                        continue;
                    }
                    $problems[$entry][] = ['type' => 'css_untokenised_typography', 'value' => $property . ': ' . $match[1]];
                    $summary['css_untokenised_typography']++;
                }
            }
        }

        // Spacing comes from the ramp. Allowed literals: 0 (reset), auto
        // (centering), percentages (fluid), negative values (border-overlap
        // tricks) and font-relative tokens (typographic indents scale with their
        // font). Positive px/rem/em literals are what the ramp exists for.
        $spacingProps = '(?:margin(?:-block|-inline)?(?:-start|-end|-top|-bottom|-left|-right)?|padding(?:-block|-inline)?(?:-start|-end|-top|-bottom|-left|-right)?|gap|row-gap|column-gap)';
        if (preg_match_all('/(?<![a-zA-Z-])' . $spacingProps . '\s*:\s*([^;{}]+);/', $declarationsOnly, $sm, PREG_SET_ORDER)) {
            foreach ($sm as $match) {
                $value = trim($match[1]);
                // Ignore fallback lengths, not the rest of a mixed declaration.
                // For example, "var(--d-spacing-md) 1.25rem" still bypasses the scale.
                $explicit = (string)preg_replace('/(?:var|env)\([^()]*\)/', '', $value);
                if (preg_match('/(?<![\w.-])(?:\d*\.)?\d+(?:rem|em|px)\b/i', $explicit) === 1) {
                    $problems[$entry][] = ['type' => 'css_untokenised_spacing', 'value' => $value];
                    $summary['css_untokenised_spacing']++;
                }
            }
        }

        // No width media or container query is not wrong — a single-column stack or an
        // icon-gutter grid (one fixed track + one flexible track) needs none,
        // and the 390px browser sweep verifies every element for real. What IS
        // wrong is a static multi-column layout with no breakpoint: two or more
        // content-sized tracks (fr / % / auto / minmax with fr) stay side by
        // side at 390px and squish. auto-fit/auto-fill grids reflow on their
        // own and are exempt; fixed rem/px gutter tracks don't count as
        // content columns.
        if (!preg_match('/@(?:media|container)[^{]*\((?:min|max)-width/i', $css)) {
            if (preg_match_all('/grid-template-columns\s*:\s*([^;{}]+);/', $declarationsOnly, $gm, PREG_SET_ORDER)) {
                foreach ($gm as $match) {
                    $tracks = trim($match[1]);
                    if (str_contains($tracks, 'var(--') || str_contains($tracks, 'auto-fit') || str_contains($tracks, 'auto-fill')) {
                        continue;
                    }
                    $contentTracks = 0;
                    $expanded = preg_replace_callback('/repeat\(\s*(\d+)\s*,\s*([^)]+)\)/', static fn(array $r): string => trim(implode(' ', array_fill(0, (int)$r[1], $r[2]))), $tracks) ?? $tracks;
                    foreach (preg_split('/\s+(?![^(]*\))/', $expanded) ?: [] as $track) {
                        if (preg_match('/fr|%|^auto$/', $track) === 1) {
                            $contentTracks++;
                        }
                    }
                    if ($contentTracks >= 2) {
                        $problems[$entry][] = ['type' => 'css_static_multicolumn', 'value' => $tracks];
                        $summary['css_static_multicolumn']++;
                    }
                }
            }
            if (preg_match('/column-count\s*:\s*([2-9])/', $declarationsOnly) === 1) {
                $problems[$entry][] = ['type' => 'css_static_multicolumn', 'value' => 'column-count'];
                $summary['css_static_multicolumn']++;
            }
        }
    }
}

echo json_encode([
    'summary' => $summary,
    'problems' => $problems,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
