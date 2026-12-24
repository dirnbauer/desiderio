// Bundle only the semantic icons used by Desiderio. Rebuild with npm run build:icons.
// The generated data is used for both frontend SVGs and TYPO3 backend previews.
import { execFileSync } from 'node:child_process';
import { readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { basename, join } from 'node:path';
import * as hugeicons from '@hugeicons/core-free-icons';

const root = join(import.meta.dirname, '../..');
const read = file => readFileSync(join(root, 'node_modules', file), 'utf8');
const readJson = file => JSON.parse(read(file));
const keys = JSON.parse(execFileSync('php', ['-r',
  "require 'Classes/Icon/IconRegistry.php'; echo json_encode(Webconsulting\\Desiderio\\Icon\\IconRegistry::keys());"
], { cwd: root, encoding: 'utf8' })).filter(key => key !== 'none' && !key.startsWith('brand-'));

// Default to the semantic key. These are the equivalents for libraries that
// use another name, or where the literal match denotes a different object.
const names = {
  lucide: {
    'alert-triangle': 'triangle-exclamation-point', 'check-circle': 'circle-check', 'x-circle': 'circle-x',
    accessibility: 'person-wheelchair-mobility', lightning: 'zap', chart: 'chart-line', 'file-pdf': 'file-type', 'file-word': 'file-text',
    'file-presentation': 'file-chart-column', 'file-video': 'file-video-camera', 'file-audio': 'file-music',
    messages: 'messages-square', 'alert-circle': 'circle-exclamation-point', history: 'rotate-ccw-clock',
    'layout-sidebar-right': 'panel-right', 'trending-flat': 'arrow-right',
  },
  tabler: {
    info: 'info-circle', 'check-circle': 'circle-check', 'x-circle': 'circle-x', handshake: 'heart-handshake',
    zap: 'bolt', lightning: 'bolt', chart: 'chart-line', 'chart-no-axes-combined': 'chart-bar-popular',
    'book-open': 'book', 'file-pdf': 'file-type-pdf', 'file-presentation': 'file-type-ppt',
    'file-image': 'photo', 'file-video': 'movie', 'file-audio': 'file-music', 'file-archive': 'file-zip',
    languages: 'language', house: 'home', ellipsis: 'dots', monitor: 'device-desktop', tablet: 'device-tablet',
    smartphone: 'device-mobile', globe: 'world', 'trending-flat': 'arrow-right', play: 'player-play',
    layers: 'stack', component: 'components', 'list-checks': 'list-check', accessibility: 'accessible',
    'badge-check': 'rosette-discount-check',
  },
  hugeicons: {
    'alert-triangle': 'Alert02', 'check-circle': 'CheckmarkCircle01', 'x-circle': 'CancelCircle',
    lock: 'LockKeyhole', moon: 'Moon02', 'map-pin': 'Location01', file: 'FileEmpty01',
    lightning: 'Zap', 'file-pdf': 'Pdf02', 'file-word': 'Doc02', 'file-presentation': 'Ppt02',
    messages: 'MessagesSquare', house: 'Home03', 'layout-sidebar-right': 'SidebarRight',
    'arrow-right': 'ArrowRight02', 'arrow-left': 'ArrowLeft02', 'arrow-up': 'ArrowUp02', 'arrow-down': 'ArrowDown02',
    'trending-flat': 'ArrowRight02',
  },
  phosphor: {
    sparkles: 'sparkle', 'alert-triangle': 'warning', zap: 'lightning', settings: 'gear',
    chart: 'chart-line', 'chart-no-axes-combined': 'chart-line-up', 'file-word': 'file-doc',
    'file-spreadsheet': 'file-xls', 'file-presentation': 'file-ppt', 'calendar-clock': 'calendar-dot',
    languages: 'translate', mail: 'envelope', 'message-circle': 'chat-circle', messages: 'chats',
    send: 'paper-plane-tilt', 'alert-circle': 'warning-circle', search: 'magnifying-glass', menu: 'list',
    ellipsis: 'dots-three', 'chevron-down': 'caret-down', 'chevron-left': 'caret-left', 'chevron-right': 'caret-right',
    'chevron-up': 'caret-up', history: 'clock-counter-clockwise', 'layout-sidebar-right': 'sidebar-simple',
    tablet: 'device-tablet', smartphone: 'device-mobile', 'trending-up': 'trend-up', 'trending-down': 'trend-down',
    'trending-flat': 'arrow-right', quote: 'quotes', 'layout-grid': 'squares-four', layers: 'stack',
    component: 'shapes', scale: 'scales', accessibility: 'person-arms-spread', 'badge-check': 'seal-check',
  },
  remixicon: {
    sparkles: 'sparkling-2', info: 'information', 'alert-triangle': 'alert', 'check-circle': 'checkbox-circle',
    'x-circle': 'close-circle', users: 'group', handshake: 'shake-hands', zap: 'flashlight', lightning: 'flashlight',
    chart: 'line-chart', 'chart-no-axes-combined': 'bar-chart-grouped', 'file-spreadsheet': 'file-excel',
    'file-presentation': 'file-ppt', 'file-audio': 'file-music', 'file-archive': 'file-zip', tag: 'price-tag-3',
    clock: 'time', 'calendar-clock': 'calendar-schedule', languages: 'translate', 'message-circle': 'chat-3',
    messages: 'discuss', send: 'send-plane', 'alert-circle': 'error-warning', house: 'home-4', ellipsis: 'more',
    'chevron-down': 'arrow-down-s', 'chevron-left': 'arrow-left-s', 'chevron-right': 'arrow-right-s',
    'chevron-up': 'arrow-up-s', 'layout-sidebar-right': 'layout-right', monitor: 'computer',
    'trending-up': 'arrow-right-up', 'trending-down': 'arrow-right-down', 'trending-flat': 'arrow-right',
    minus: 'subtract', x: 'close', quote: 'double-quotes-r', layers: 'stack', component: 'shapes',
    'list-checks': 'list-check-2', scale: 'scales', 'badge-check': 'verified-badge',
  },
};

const lucide = readJson('lucide-static/icon-nodes.json');
const tabler = readJson('@tabler/icons/tabler-nodes-outline.json');
const phosphor = new Map(readJson('@phosphor-icons/web/src/regular/selection.json').icons
  .map(({ properties, icon }) => [properties.name.split(',')[0], icon.paths]));
const remix = new Map(readdirSync(join(root, 'node_modules/remixicon/icons'), { recursive: true })
  .filter(file => file.endsWith('.svg')).map(file => [basename(file, '.svg'), file]));

function strokes(nodes) {
  return nodes?.map(([tag, attributes]) => {
    const body = Object.entries(attributes).filter(([attr]) => attr !== 'key')
      .map(([attr, value]) => attr.replace(/[A-Z]/g, c => '-' + c.toLowerCase()) + '="' + value + '"').join(' ');
    return '<' + tag + ' ' + body + '/>';
  }).join('');
}

function paths(library, key) {
  const name = names[library][key] ?? key;
  switch (library) {
    case 'lucide': return strokes(lucide[name]);
    case 'tabler': return strokes(tabler[name]);
    case 'hugeicons': {
      const symbol = name.replace(/(^|-)([a-z])/g, (_, prefix, letter) => letter.toUpperCase());
      return strokes(hugeicons[symbol + 'Icon']);
    }
    case 'phosphor': {
      // Regular glyphs use a 1024-unit square. The sidebar glyph is left-handed.
      const transform = (key === 'layout-sidebar-right' ? 'translate(24 0) scale(-1 1) ' : '') + 'scale(0.0234375)';
      return phosphor.get(name)?.map(d => `<path fill="currentColor" stroke="none" transform="${transform}" d="${d}"/>`).join('');
    }
    case 'remixicon': {
      const file = remix.get(name + '-line') ?? remix.get(name);
      if (!file) return;
      const svg = read('remixicon/icons/' + file);
      if (!svg.includes('viewBox="0 0 24 24"')) throw new Error('Unexpected Remix icon size ' + name);
      return Array.from(svg.matchAll(/<path d="([^"]+)"/g), ([, d]) => `<path fill="currentColor" stroke="none" d="${d}"/>`).join('');
    }
  }
}

const lines = [`<?php

declare(strict_types=1);

namespace Webconsulting\\Desiderio\\Icon;

/**
 * @internal Generated by npm run build:icons. Sources and licences in THIRD_PARTY_NOTICES.md.
 */
final class IconArtwork
{
    public const array PATHS = [`];
for (const library of Object.keys(names)) {
  lines.push(`        '${library}' => [`);
  for (const key of keys) {
    const svg = paths(library, key);
    if (!svg) throw new Error('No ' + library + ' artwork for ' + key);
    // Each fragment is rendered as inline SVG. Accept only geometric primitives.
    if (!/^(?:<(?:path|polyline|polygon|rect|line|circle|ellipse)(?: (?:d|points|cx|cy|rx|ry|r|x|x1|x2|y|y1|y2|width|height|transform|stroke|stroke-width|stroke-linecap|stroke-linejoin|fill|fill-rule|clip-rule)="[a-zA-Z0-9., ()-]+")+\/>)+$/.test(svg)) {
      throw new Error('Unexpected SVG in ' + library + '/' + key + ': ' + svg);
    }
    lines.push(`            '${key}' => '${svg}',`);
  }
  lines.push('        ],');
}
lines.push('    ];', '}', '');
writeFileSync(join(root, 'Classes/Icon/IconArtwork.php'), lines.join('\n'));
