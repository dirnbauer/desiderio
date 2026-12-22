// Only loaded on sites that enable the footer editor. The site set supplies
// the allowed values, preset defaults and the export keys.
const language = ['en', 'de', 'hu', 'zh'].indexOf(document.documentElement.lang.split('-')[0]);
const labels = {
  title: ['Theme editor', 'Theme-Editor', 'Témaszerkesztő', '主题编辑器'],
  try: ['Try theme', 'Theme testen', 'Téma kipróbálása', '试用主题'],
  close: ['Close', 'Schließen', 'Bezárás', '关闭'],
  reset: ['Site theme', 'Website-Theme', 'Webhely témája', '网站主题'],
  name: ['Theme name', 'Theme-Name', 'Téma neve', '主题名称'],
  saved: ['My themes', 'Meine Themes', 'Saját témák', '我的主题'],
  save: ['Save', 'Speichern', 'Mentés', '保存'],
  update: ['Update', 'Aktualisieren', 'Frissítés', '更新'],
  remove: ['Delete', 'Löschen', 'Törlés', '删除'],
  confirm: ['Delete this theme?', 'Dieses Theme löschen?', 'Törli ezt a témát?', '删除此主题？'],
  hint: ['Save to use this theme across pages in this browser.', 'Speichern übernimmt das Theme für alle Seiten in diesem Browser.', 'Mentés után a téma ebben a böngészőben minden oldalon érvényes.', '在此浏览器中保存后，主题将应用于本站所有页面。'],
  done: ['Saved in this browser', 'In diesem Browser gespeichert', 'Mentve ebben a böngészőben', '已保存在此浏览器中'],
  error: ['Storage unavailable. Download YAML instead.', 'Speichern nicht möglich. Bitte YAML herunterladen.', 'A mentés nem sikerült. Töltse le a YAML-fájlt.', '无法保存。请下载 YAML。'],
  duplicate: ['Choose another name', 'Anderen Namen wählen', 'Válasszon másik nevet', '请使用其他名称'],
  preview: ['Preview', 'Vorschau', 'Előnézet', '预览'],
  shadcnPreset: ['Base theme', 'Basis-Theme', 'Alaptéma', '基础主题'],
  theme: ['Colour scheme', 'Farbschema', 'Színséma', '配色模式'],
  menuColor: ['Menu', 'Menü', 'Menü', '菜单'],
  menuAccent: ['Menu accent', 'Menü-Akzent', 'Menükiemelés', '菜单强调色'],
  font: ['Body font', 'Fließtext', 'Törzsszöveg', '正文字体'],
  heading: ['Headings', 'Überschriften', 'Címsorok', '标题字体'],
  iconLibrary: ['Icons', 'Icons', 'Ikonok', '图标'],
  radius: ['Corners', 'Ecken', 'Sarkok', '圆角'],
  controls: ['Control size', 'Bedienelemente', 'Vezérlők mérete', '控件大小'],
  focusRing: ['Focus ring', 'Fokusring', 'Fókuszkeret', '焦点框'],
  elevation: ['Shadow', 'Schatten', 'Árnyék', '阴影'],
  density: ['Spacing', 'Abstände', 'Térköz', '间距'],
  container: ['Content width', 'Inhaltsbreite', 'Tartalomszélesség', '内容宽度'],
  sectionSeam: ['Divider', 'Trennlinie', 'Elválasztó', '分隔线'],
  headerStyle: ['Header', 'Kopfzeile', 'Fejléc', '页眉'],
  footerStyle: ['Footer', 'Fußzeile', 'Lábléc', '页脚'],
  default: ['Default / Solid', 'Standard / Deckend', 'Normál / Tömör', '默认 / 不透明'],
  inverted: ['Inverted / Solid', 'Invertiert / Deckend', 'Fordított / Tömör', '反色 / 不透明'],
  'default-translucent': ['Default / Translucent', 'Standard / Transluzent', 'Normál / Áttetsző', '默认 / 半透明'],
  'inverted-translucent': ['Inverted / Translucent', 'Invertiert / Transluzent', 'Fordított / Áttetsző', '反色 / 半透明'],
  subtle: ['Subtle', 'Dezent', 'Visszafogott', '柔和'],
  bold: ['Bold', 'Kräftig', 'Erős', '醒目'],
  light: ['Light', 'Hell', 'Világos', '浅色'],
  dark: ['Dark', 'Dunkel', 'Sötét', '深色'],
  system: ['System', 'System', 'Rendszer', '系统'],
  preset: ['From theme', 'Wie Theme', 'Téma szerint', '跟随主题'],
  inherit: ['Body font', 'Wie Fließtext', 'Törzsszöveg', '跟随正文'],
  serif: ['Serif', 'Serifenschrift', 'Talpas', '衬线体'],
  none: ['None', 'Keine', 'Nincs', '无'],
  sm: ['Small', 'Klein', 'Kicsi', '小'],
  md: ['Medium', 'Mittel', 'Közepes', '中'],
  lg: ['Large', 'Groß', 'Nagy', '大'],
  full: ['Full', 'Voll', 'Teljes', '全宽'],
  'radius.full': ['Full', 'Voll', 'Teljes', '最大'],
  'elevation.none': ['None', 'Kein Schatten', 'Nincs', '无'],
  compact: ['Compact', 'Kompakt', 'Kompakt', '紧凑'],
  regular: ['Regular', 'Normal', 'Normál', '常规'],
  comfortable: ['Comfortable', 'Normal', 'Normál', '舒适'],
  spacious: ['Spacious', 'Großzügig', 'Tágas', '宽松'],
  narrow: ['Narrow', 'Schmal', 'Keskeny', '窄'],
  wide: ['Wide', 'Breit', 'Széles', '宽'],
  notch: ['Notch', 'Kerbe', 'Bevágás', '短条'],
  dots: ['Dots', 'Punkte', 'Pontok', '圆点'],
  line: ['Line', 'Linie', 'Vonal', '线条'],
  solid: ['Solid', 'Deckend', 'Tömör', '不透明'],
  transparent: ['Transparent', 'Transparent', 'Átlátszó', '透明'],
  glass: ['Glass', 'Glas', 'Üveg', '毛玻璃'],
  sticky: ['Sticky', 'Fixiert', 'Rögzített', '吸顶'],
  columns: ['Columns', 'Spalten', 'Oszlopok', '分栏'],
  centered: ['Centered', 'Zentriert', 'Középre', '居中'],
  minimal: ['Minimal', 'Minimal', 'Minimális', '极简'],
  mega: ['Mega (full-width)', 'Mega (volle Breite)', 'Mega (teljes szélesség)', '大型（全宽）'],
};
labels.large = labels.lg;
const t = key => labels[key]?.[language] || labels[key]?.[0];

function setup(root) {
  const { fields, presets } = JSON.parse(root.dataset.themeEditor);
  const keys = Object.keys(fields);
  const body = document.body;
  const site = Object.fromEntries(keys.map(key => [key, body.dataset[key]]));
  const storageKey = 'desiderio.themes.v1.' + root.dataset.themeSite;
  const selection = () => Object.fromEntries(keys.map(key => [key, controls[key].value]));
  const valid = values => keys.every(key => typeof values?.[key] === 'string'
    && Object.hasOwn(fields[key].options, values[key]));
  // A site may ship additional preset IDs outside the bundled catalogue.
  if (!valid(site) || !('showPopover' in HTMLElement.prototype)) return;

  const node = (parent, tag, className = '', text = '') => {
    const element = document.createElement(tag);
    element.className = className;
    element.textContent = text;
    parent.append(element);
    return element;
  };
  const button = (parent, key, handler) => {
    const element = node(parent, 'button', 'd-editor-' + key, t(key));
    element.type = 'button';
    if (handler) element.addEventListener('click', handler);
    return element;
  };
  const open = button(root, 'title', null);
  open.id = 'theme-editor';
  const panel = node(root, 'div', 'd-editor-panel');
  panel.popover = 'auto';
  panel.id = 'd-theme-panel';
  panel.setAttribute('role', 'dialog');
  panel.setAttribute('aria-label', t('title'));
  open.popoverTargetElement = panel;
  open.setAttribute('aria-controls', panel.id);
  for (const link of document.querySelectorAll('a[href$="#theme-editor"]')) {
    if (link.href.split('#')[0] !== location.href.split('#')[0] && link.getAttribute('href') !== '#theme-editor') continue;
    link.setAttribute('aria-haspopup', 'dialog');
    link.setAttribute('aria-controls', panel.id);
    link.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      panel.showPopover({ source: link });
    });
  }
  panel.addEventListener('toggle', event => open.setAttribute('aria-expanded', String(event.newState === 'open')));
  const top = node(panel, 'div', 'd-editor-bar');
  node(top, 'strong', '', t('title'));
  const close = button(top, 'close', () => panel.hidePopover());
  close.textContent = '×';
  close.setAttribute('aria-label', t('close'));
  close.autofocus = true;

  const preview = node(panel, 'div', 'd-editor-preview');
  preview.setAttribute('aria-hidden', 'true');
  node(preview, 'b', '', 'Aa');
  const menu = node(preview, 'div', 'd-menu-surface d-menu-popover');
  node(menu, 'span', '', '✓  ' + t('menuAccent'));
  const scroll = node(panel, 'div', 'd-editor-scroll');
  const savedRow = node(scroll, 'div', 'd-editor-bar');
  const list = node(savedRow, 'select');
  list.setAttribute('aria-label', t('saved'));
  const remove = button(savedRow, 'remove', () => {
    if (window.confirm(t('confirm'))) {
      const remaining = themes.filter(item => item.name !== list.value);
      if (store(remaining, '')) reset();
    }
  });
  const grid = node(scroll, 'div', 'd-editor-grid');
  const controls = {};
  const icons = root.querySelector('template[data-editor-icons]');
  for (const [key, field] of Object.entries(fields)) {
    const label = node(grid, 'label', '', t(key));
    const select = node(label, 'select');
    select.name = key;
    for (const [id, title] of Object.entries(field.options)) {
      const caption = key === 'shadcnPreset' ? title.replace(/^b\w+ — /, '') : t(key + '.' + id) || t(id) || title;
      select.add(new Option(caption, id));
    }
    controls[key] = select;
    if (key === 'iconLibrary' && icons) {
      // The same CSS switch as the page handles changes, presets and resets.
      const sample = node(grid, 'div', 'd-editor-icons', t('preview'));
      sample.setAttribute('aria-hidden', 'true');
      sample.append(icons.content);
    }
  }

  const actions = node(panel, 'div', 'd-editor-actions');
  const name = node(actions, 'input');
  name.placeholder = t('name');
  name.setAttribute('aria-label', t('name'));
  name.maxLength = 48;
  const save = button(actions, 'save', saveTheme);
  button(actions, 'reset', reset);
  const download = button(actions, 'download', () => {
    const yaml = keys.map(key => fields[key].key + ': ' + JSON.stringify(controls[key].value)).join('\n');
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob([yaml + '\n'], { type: 'application/yaml' }));
    link.download = 'desiderio-theme.yaml';
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 1000);
  });
  download.textContent = '↓ YAML';
  const status = node(actions, 'small', '', t('hint'));
  status.setAttribute('role', 'status');

  let themes = [];
  let active = '';
  try {
    const data = JSON.parse(localStorage.getItem(storageKey));
    if (Array.isArray(data?.themes)) {
      themes = data.themes.filter(item => typeof item?.name === 'string' && item.name.trim()
        && item.name.length <= name.maxLength && valid(item.values));
      active = themes.find(item => item.name === data.active)?.name || '';
    }
  } catch {
    // Preview and export remain available when storage is disabled.
  }

  function store(items, selected) {
    try {
      localStorage.setItem(storageKey, JSON.stringify({ themes: items, active: selected }));
      themes = items;
      active = selected;
      return true;
    } catch {
      status.textContent = t('error');
      return false;
    }
  }

  function updateName() {
    save.textContent = t(name.value.trim() && name.value.trim() === list.value ? 'update' : 'save');
    save.disabled = !name.value.trim();
  }

  function refresh(selected) {
    list.replaceChildren(new Option(t('saved'), ''));
    for (const item of themes) list.add(new Option(item.name, item.name));
    list.value = selected;
    savedRow.hidden = !themes.length;
    remove.disabled = !selected;
    name.value = selected;
    updateName();
    status.textContent = t('hint');
  }

  function saveTheme() {
    const title = name.value.trim();
    if (!title) return;
    if (title !== list.value && themes.some(item => item.name === title)) {
      status.textContent = t('duplicate');
      return;
    }
    const values = selection();
    if (!valid(values)) return;
    const items = themes.filter(item => item.name !== title);
    if (store([...items, { name: title, values }], title)) {
      refresh(title);
      status.textContent = t('done');
      open.textContent = t('title') + ' · ' + title;
    }
  }

  function apply(values, restore = false) {
    for (const key of keys) {
      controls[key].value = values[key];
      if (key !== 'theme') body.dataset[key] = values[key];
    }
    document.dispatchEvent(new CustomEvent('desiderio:preview-scheme', { detail: restore ? null : values.theme }));
    if (restore) controls.theme.value = document.documentElement.dataset.theme || site.theme;
    document.dispatchEvent(new Event('desiderio:preview-menu'));
    document.dispatchEvent(new CustomEvent('desiderio:preview-preset', { detail: values.shadcnPreset }));
    window.dispatchEvent(new Event('resize'));
  }

  function reset() {
    const cleared = !active || store(themes, '');
    refresh('');
    apply(site, true);
    open.textContent = t('title');
    if (!cleared) status.textContent = t('error');
  }

  function chooseBase(id) {
    // Keep an unsaved name when experimenting with another base.
    const draft = name.value !== list.value ? name.value : '';
    refresh('');
    name.value = draft;
    updateName();
    apply({ ...site, shadcnPreset: id, ...presets[id], theme: controls.theme.value,
      font: 'preset', heading: 'preset', radius: 'preset', controls: 'preset',
      focusRing: 'preset', elevation: 'preset' });
    open.textContent = t('title') + ' · ' + t('preview');
  }

  name.addEventListener('input', updateName);
  list.addEventListener('change', () => {
    const item = themes.find(entry => entry.name === list.value);
    if (!item) return reset();
    refresh(item.name);
    apply(item.values);
    if (store(themes, item.name)) open.textContent = t('title') + ' · ' + item.name;
  });
  grid.addEventListener('change', event => {
    if (event.target === controls.shadcnPreset) return chooseBase(event.target.value);
    apply(selection());
    status.textContent = t('hint');
    open.textContent = t('title') + ' · ' + t('preview');
  });
  document.addEventListener('desiderio:choose-preset', event => {
    if (Object.hasOwn(presets, event.detail)) chooseBase(event.detail);
  });
  document.addEventListener('desiderio:menu', () => {
    controls.menuColor.value = body.dataset.menuColor;
    controls.menuAccent.value = body.dataset.menuAccent;
    status.textContent = t('hint');
  });
  document.addEventListener('desiderio:scheme', event => { controls.theme.value = event.detail; });
  document.querySelectorAll('.preset-card[data-shadcn-preset-sample]').forEach(card => {
    const id = card.dataset.shadcnPresetSample;
    if (!Object.hasOwn(presets, id)) return;
    const trigger = button(card, 'try', () => {
      chooseBase(id);
      panel.showPopover({ source: trigger });
    });
    trigger.setAttribute('aria-label', t('try') + ' · ' + card.querySelector('h3').textContent);
  });

  refresh(active);
  const current = themes.find(item => item.name === active);
  if (current) {
    apply(current.values);
    open.textContent = t('title') + ' · ' + active;
  } else {
    for (const key of keys) controls[key].value = site[key];
    controls.theme.value = document.documentElement.dataset.theme || site.theme;
  }
}

// Wait until the existing menu lab and colour switch have captured the site defaults.
document.addEventListener('DOMContentLoaded', () => {
  if (window.top === window) setTimeout(() => document.querySelectorAll('[data-theme-editor]').forEach(setup), 0);
});
