/**
 * desiderio.js - Shared vanilla JS utilities for desiderio TYPO3 components.
 * Framework-free, auto-initialised on DOMContentLoaded.
 */
document.addEventListener('DOMContentLoaded', () => {
  // Storage can be refused (private windows, strict policies). Every read
  // and write is optional, so a refusal never stops the rest of this file.
  const store = {
    get: key => {
      try {
        return window.localStorage.getItem(key);
      } catch {
        return null;
      }
    },
    set: (key, value) => {
      try {
        window.localStorage.setItem(key, value);
      } catch {
        // Not remembered; nothing else depends on it.
      }
    },
    remove: key => {
      try {
        window.localStorage.removeItem(key);
      } catch {
        // Nothing stored to remove.
      }
    },
  };

  // A control that removes or hides its own box would drop keyboard focus
  // to the top of the page; hand it to the main landmark instead.
  const rescueFocus = container => {
    if (container && container.contains(document.activeElement)) {
      document.getElementById('main-content')?.focus({ preventScroll: true });
    }
  };

  // The sticky header's real height (it differs per breakpoint): scroll
  // padding and anything docked below the header read --d-header-height.
  const siteHeader = document.querySelector('.desiderio-header');
  if (siteHeader && 'ResizeObserver' in window) {
    new ResizeObserver(([entry]) => {
      const height = entry.borderBoxSize?.[0]?.blockSize ?? siteHeader.offsetHeight;
      document.documentElement.style.setProperty('--d-header-height', `${Math.round(height)}px`);
    }).observe(siteHeader);
  }

  /* ------------------------------------------------------------------ */
  /*  1. Accordion                                                       */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-accordion]').forEach(root => {
    const single = (root.dataset.type || 'single') === 'single';

    const setOpen = (item, open) => {
      const state = open ? 'open' : 'closed';
      item.dataset.state = state;
      const trigger = item.querySelector('[data-d-accordion-trigger]');
      const content = item.querySelector('[data-d-accordion-content]');
      if (trigger) {
        trigger.setAttribute('aria-expanded', String(open));
        trigger.dataset.state = state;
      }
      if (content) {
        content.dataset.state = state;
        content.hidden = !open;
      }
    };

    root.addEventListener('click', e => {
      const trigger = e.target.closest('[data-d-accordion-trigger]');
      const item = trigger?.closest('[data-d-accordion-item]');
      if (!item) return;

      const isOpen = trigger.getAttribute('aria-expanded') === 'true';
      if (single && !isOpen) {
        root.querySelectorAll('[data-d-accordion-item]').forEach(other => {
          if (other !== item) setOpen(other, false);
        });
      }
      setOpen(item, !isOpen);
    });
  });

  /* ------------------------------------------------------------------ */
  /*  2. Tabs                                                            */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-tabs]').forEach(root => {
    const belongsToRoot = element => element.closest('[data-d-tabs]') === root;
    const triggers = Array.from(root.querySelectorAll('[data-d-tabs-trigger]')).filter(belongsToRoot);
    const panels = Array.from(root.querySelectorAll('[data-d-tabs-content]')).filter(belongsToRoot);
    if (triggers.length === 0) return;

    const activate = value => {
      triggers.forEach(t => {
        const active = t.dataset.value === value;
        t.setAttribute('aria-selected', String(active));
        t.tabIndex = active ? 0 : -1;
        t.dataset.state = active ? 'active' : 'inactive';
        t.toggleAttribute('data-active', active);
      });
      panels.forEach(c => {
        const active = c.dataset.value === value;
        c.dataset.state = active ? 'active' : 'inactive';
        c.hidden = !active;
      });
    };

    // Honour a valid configured default and safely fall back to the first tab.
    const defaultTrigger = triggers.find(trigger => trigger.dataset.value === root.dataset.default)
      || triggers.find(trigger => trigger.getAttribute('aria-selected') === 'true')
      || triggers[0];
    activate(defaultTrigger.dataset.value);

    root.addEventListener('click', e => {
      const trigger = e.target.closest('[data-d-tabs-trigger]');
      if (trigger && belongsToRoot(trigger)) activate(trigger.dataset.value);
    });

    root.addEventListener('keydown', event => {
      const trigger = event.target.closest('[data-d-tabs-trigger]');
      if (!trigger || !belongsToRoot(trigger)) return;

      const currentIndex = triggers.indexOf(trigger);
      if (currentIndex < 0) return;

      const orientation = root.dataset.orientation || 'horizontal';
      let nextIndex = null;

      if (event.key === 'Home') {
        nextIndex = 0;
      } else if (event.key === 'End') {
        nextIndex = triggers.length - 1;
      } else if ((orientation === 'vertical' && event.key === 'ArrowUp')
        || (orientation !== 'vertical' && event.key === 'ArrowLeft')) {
        nextIndex = (currentIndex - 1 + triggers.length) % triggers.length;
      } else if ((orientation === 'vertical' && event.key === 'ArrowDown')
        || (orientation !== 'vertical' && event.key === 'ArrowRight')) {
        nextIndex = (currentIndex + 1) % triggers.length;
      }

      if (nextIndex === null) return;

      event.preventDefault();
      const nextTrigger = triggers[nextIndex];
      activate(nextTrigger.dataset.value);
      nextTrigger.focus();
    });
  });

  /* ------------------------------------------------------------------ */
  /*  2b. Dismissible alerts/notifications                               */
  /* ------------------------------------------------------------------ */
  document.addEventListener('click', e => {
    const button = e.target.closest('[data-d-dismiss]');
    if (button) {
      const dismissible = button.closest('[data-d-dismissible]');
      rescueFocus(dismissible);
      dismissible?.remove();
    }
  });

  /* ------------------------------------------------------------------ */
  /*  3. Gallery browser                                                 */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-gallery]').forEach(root => {
    const main = root.querySelector('[data-d-gallery-main]');
    const title = root.querySelector('[data-d-gallery-title]');
    const description = root.querySelector('[data-d-gallery-description]');
    const credit = root.querySelector('[data-d-gallery-credit]');
    const links = root.querySelectorAll('[data-d-gallery-link]');
    const thumbs = Array.from(root.querySelectorAll('[data-d-gallery-thumb]'));

    if (!main || thumbs.length === 0) return;

    const activate = thumb => {
      const src = thumb.dataset.largeSrc;
      if (!src) return;

      // The main image may carry a srcset (sharp on high-density screens);
      // it wins over src, so it has to change with it.
      main.srcset = thumb.dataset.largeSrcset || '';
      main.src = src;
      main.alt = thumb.dataset.thumbAlt || thumb.dataset.thumbTitle || '';

      // Keep an enclosing lightbox trigger pointing at the active image.
      // Note: "data-large-src-2x" does not camelize cleanly (digit after
      // hyphen), so read it via getAttribute.
      const lightboxWrap = main.closest('[data-d-lightbox]');
      if (lightboxWrap) {
        lightboxWrap.dataset.dLightboxSrc = thumb.getAttribute('data-large-src-2x') || src;
      }

      if (title) {
        title.textContent = thumb.dataset.thumbTitle || '';
        title.hidden = title.textContent.trim() === '';
      }
      if (description) {
        description.textContent = thumb.dataset.thumbDescription || '';
        description.hidden = description.textContent.trim() === '';
      }
      if (credit) {
        credit.textContent = thumb.dataset.thumbCredit || '';
        credit.hidden = credit.textContent.trim() === '';
      }
      // Toggle complete TYPO3 links so the title, target and rel follow the image.
      links.forEach(link => {
        link.hidden = link.dataset.dGalleryLink !== thumb.dataset.thumbIndex;
      });

      thumbs.forEach(item => item.setAttribute('aria-current', String(item === thumb)));
    };

    thumbs.forEach(thumb => {
      thumb.addEventListener('click', () => activate(thumb));
    });

    const selected = thumbs.find(thumb => thumb.getAttribute('aria-current') === 'true') || thumbs[0];
    activate(selected);
  });

  /* ------------------------------------------------------------------ */
  /*  4. Dark-mode toggle                                                */
  /* ------------------------------------------------------------------ */
  const html = document.documentElement;
  const body = document.body;
  const media = window.matchMedia('(prefers-color-scheme: dark)');
  const storedTheme = () => store.get('d-theme');
  const siteTheme = () => body?.dataset.theme || 'system';
  const themeLabels = {
    light: 'Light',
    dark: 'Dark',
    system: 'System',
  };
  const resolveTheme = preference => (
    preference === 'dark' || (preference === 'system' && media.matches)
  );

  const applyTheme = preference => {
    const selected = preference || siteTheme();
    const isDark = resolveTheme(selected);

    html.classList.toggle('dark', isDark);
    html.dataset.theme = selected;
    if (body) body.dataset.themeCurrent = isDark ? 'dark' : 'light';

    document.querySelectorAll('[data-d-theme-toggle]').forEach(btn => {
      btn.setAttribute('aria-pressed', String(isDark));
      btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    });

    document.querySelectorAll('[data-d-theme-option]').forEach(btn => {
      const active = btn.dataset.dThemeOption === selected;
      btn.setAttribute('aria-pressed', String(active));
      btn.dataset.state = active ? 'active' : 'inactive';
    });

    document.querySelectorAll('[data-d-theme-switch]').forEach(root => {
      const labelKey = `dThemeLabel${selected.charAt(0).toUpperCase()}${selected.slice(1)}`;
      const label = root.dataset[labelKey] || themeLabels[selected] || themeLabels.system;
      const baseLabel = root.dataset.dThemeLabel || 'Colour scheme';
      root.dataset.themePreference = selected;

      root.querySelectorAll('[data-d-theme-current-icon]').forEach(icon => {
        const active = icon.dataset.dThemeCurrentIcon === selected;
        icon.hidden = !active;
        icon.dataset.state = active ? 'active' : 'inactive';
      });

      const labelNode = root.querySelector('[data-d-theme-current-label]');
      if (labelNode) labelNode.textContent = label;

      const summary = root.querySelector('[data-d-theme-summary]');
      if (summary) {
        summary.setAttribute('aria-label', `${baseLabel}: ${label}`);
        summary.setAttribute('title', `${baseLabel}: ${label}`);
      }
    });
  };

  // Editor previews must leave the visitor's saved colour preference intact.
  document.addEventListener('desiderio:preview-scheme', event => {
    applyTheme(event.detail || storedTheme() || siteTheme());
  });
  applyTheme(storedTheme() || siteTheme());

  media.addEventListener?.('change', () => {
    if (html.dataset.theme === 'system') {
      applyTheme('system');
    }
  });

  document.querySelectorAll('[data-d-theme-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const next = html.classList.contains('dark') ? 'light' : 'dark';
      store.set('d-theme', next);
      applyTheme(next);
      document.dispatchEvent(new CustomEvent('desiderio:scheme', { detail: next }));
    });
  });

  document.querySelectorAll('[data-d-theme-option]').forEach(btn => {
    btn.addEventListener('click', () => {
      const next = btn.dataset.dThemeOption || 'system';
      store.set('d-theme', next);
      applyTheme(next);
      document.dispatchEvent(new CustomEvent('desiderio:scheme', { detail: next }));
      const root = btn.closest('[data-d-theme-switch]');
      if (root && root.tagName.toLowerCase() === 'details') {
        root.open = false;
        root.querySelector('summary')?.focus({ preventScroll: true });
      }
    });
  });

  /* ------------------------------------------------------------------ */
  /*  4a. Menu colour and menu accent (themes page)                      */
  /* ------------------------------------------------------------------ */
  // The two menu options of the create page, to try out. The controls write
  // data-menu-color / data-menu-accent on <body>, the attributes the site
  // settings render, so every menu on the page follows: the specimen next
  // to the controls and the navigation above. Nothing is stored; a reload
  // shows the site's own setting again.
  document.querySelectorAll('[data-d-menu-lab]').forEach(lab => {
    if (!body || 'dMenuLabReady' in lab.dataset) return;
    lab.dataset.dMenuLabReady = '';

    const site = {
      menuColor: body.dataset.menuColor || 'default',
      menuAccent: body.dataset.menuAccent || 'subtle',
    };
    const controls = [...lab.querySelectorAll('[data-d-menu-lab-control]')]
      .filter(control => control.dataset.dMenuLabControl in site);
    const reset = lab.querySelector('[data-d-menu-lab-reset]');

    const sync = () => {
      let changed = false;
      controls.forEach(control => {
        const key = control.dataset.dMenuLabControl;
        const value = body.dataset[key] || site[key];
        control.value = value;
        changed = changed || value !== site[key];
      });
      // Disabled rather than hidden: nothing below it moves when it wakes up.
      if (reset) reset.disabled = !changed;
    };

    document.addEventListener('desiderio:preview-menu', sync);
    const changed = () => {
      sync();
      document.dispatchEvent(new Event('desiderio:menu'));
    };
    controls.forEach(control => {
      control.addEventListener('change', () => {
        // Only a value the control offers reaches the attribute.
        if ([...control.options].some(option => option.value === control.value)) {
          body.dataset[control.dataset.dMenuLabControl] = control.value;
        }
        changed();
      });
    });

    reset?.addEventListener('click', () => {
      // The button disables itself; the first control takes the focus it held.
      controls[0]?.focus({ preventScroll: true });
      Object.assign(body.dataset, site);
      changed();
    });

    lab.querySelector('[data-d-menu-lab-controls]')?.removeAttribute('hidden');
    sync();
  });

  /* ------------------------------------------------------------------ */
  /*  5. Click-outside                                                   */
  /* ------------------------------------------------------------------ */
  document.addEventListener('click', e => {
    document.querySelectorAll('[data-d-click-outside]:not(.is-hidden)').forEach(el => {
      if (!el.contains(e.target)) el.classList.add('is-hidden');
    });

    document.querySelectorAll('details[data-d-close-on-outside][open]').forEach(el => {
      if (!el.contains(e.target)) el.open = false;
    });
  });

  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;

    document.querySelectorAll('details[data-d-close-on-outside][open]').forEach(el => {
      el.open = false;
      el.querySelector('summary')?.focus();
    });
  });

  /* ------------------------------------------------------------------ */
  /*  6. Mobile menu toggle                                              */
  /* ------------------------------------------------------------------ */
  // Escape closes the menu and returns focus to its toggle; a click outside
  // or a resize to the desktop layout closes it as well.
  const menuToggles = [...document.querySelectorAll('[data-d-menu-toggle]')];
  const menuTarget = btn => {
    const targetSel = btn.dataset.dMenuTarget;
    return targetSel ? document.querySelector(targetSel) : null;
  };
  const setMenu = (btn, open) => {
    const target = menuTarget(btn);
    if (!target) return;
    btn.setAttribute('aria-expanded', String(open));
    target.classList.toggle('is-open', open);
    target.classList.toggle('is-hidden', !open);
  };
  const openMenus = () => menuToggles.filter(btn => btn.getAttribute('aria-expanded') === 'true');

  menuToggles.forEach(btn => {
    btn.addEventListener('click', event => {
      const open = btn.getAttribute('aria-expanded') !== 'true';
      setMenu(btn, open);
      // The nav precedes the action buttons in the header's DOM. A keyboard
      // activation must enter the revealed links instead of tabbing past them.
      if (open && event.detail === 0) {
        const firstLink = menuTarget(btn)?.querySelector('a[href], button:not([disabled])');
        firstLink?.focus({ preventScroll: true });
      }
    });
  });

  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    openMenus().forEach(btn => {
      // Let the submenu handler dismiss the innermost disclosure first. Its
      // trigger must stay visible when focus returns to it.
      const target = menuTarget(btn);
      if (target?.contains(e.target) && target.querySelector('[data-d-nav-sub].is-open')) return;
      setMenu(btn, false);
      btn.focus();
    });
  });

  document.addEventListener('click', e => {
    openMenus().forEach(btn => {
      const target = menuTarget(btn);
      if (target && !target.contains(e.target) && !btn.contains(e.target)) {
        setMenu(btn, false);
      }
    });
  });

  window.matchMedia('(min-width: 1025px)').addEventListener?.('change', e => {
    if (e.matches) openMenus().forEach(btn => setMenu(btn, false));
  });

  /* ------------------------------------------------------------------ */
  /*  6b. Primary nav submenu disclosure                                 */
  /* ------------------------------------------------------------------ */
  // Every page with subpages has a chevron button (APG disclosure
  // navigation): it opens a dropdown, then up to two flyouts beside their
  // parents. Deeper menus expand inline. Mouse users on the
  // horizontal layout also get hover-open with hover intent, and a safe
  // pointer path into a flyout. Escape closes the innermost open level and
  // hands focus back to its button; outside clicks close everything (WCAG
  // 1.4.13); focusout keeps only the branch the keyboard is in. In the
  // burger panel and in the "More" panel every level expands inline and
  // follows clicks only.
  const navHoverMedia = window.matchMedia('(hover: hover) and (min-width: 1025px)');
  const navWideMedia = window.matchMedia('(min-width: 1025px)');
  const NAV_OPEN_DELAY = 60;
  // A grouped dropdown covers the page: a pointer that only crosses the
  // menu on its way to something else must not open it.
  const NAV_OPEN_DELAY_WIDE = 250;
  const NAV_CLOSE_DELAY = 140;
  // How long the pointer may travel from a row towards its flyout across
  // the neighbouring rows (Radix uses the same 300 ms grace).
  const FLYOUT_GRACE = 300;
  const VIEWPORT_EDGE = 8;

  // Ray casting: is the point inside the polygon?
  const insidePolygon = (x, y, polygon) => {
    let inside = false;
    for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
      const [xi, yi] = polygon[i];
      const [xj, yj] = polygon[j];
      if ((yi > y) !== (yj > y) && x < ((xj - xi) * (y - yi)) / (yj - yi) + xi) inside = !inside;
    }
    return inside;
  };

  document.querySelectorAll('[data-d-primary-nav]').forEach(nav => {
    const items = [...nav.querySelectorAll('[data-d-nav-sub]')];
    if (items.length === 0) return;
    nav.dataset.dNavReady = 'true';

    // The first match is the item's own: its trigger and its panel come
    // before anything nested in the panel.
    const toggleOf = item => item.querySelector('[data-d-subnav-toggle]');
    const panelOf = item => item.querySelector('.desiderio-header__subnav');
    const inMore = item => item.closest('[data-d-nav-more-list]') !== null;
    const hasFlyout = item => item.dataset.dNavLevel === '2' || item.dataset.dNavLevel === '3';
    const isFlyout = item => hasFlyout(item) && navWideMedia.matches && !inMore(item);
    const hoverable = item => navHoverMedia.matches && !inMore(item);

    const clearPlacement = panel => {
      if (!panel) return;
      ['left', 'top', 'max-height'].forEach(property => panel.style.removeProperty(property));
      delete panel.dataset.side;
    };

    // A flyout is position: fixed, so the dropdown's scrolling list cannot
    // cut it off. Its containing block is the viewport, or the header while
    // the glass header's backdrop-filter makes it one; measuring the box at
    // 0/0 yields that origin either way. Beside the dropdown on the right,
    // flipped to the left when the viewport ends first, aligned with its
    // row, and never taller than the viewport (the list inside scrolls).
    const placeFlyout = item => {
      const panel = panelOf(item);
      const dropdown = item.parentElement?.closest('.desiderio-header__subnav');
      if (!panel || !dropdown) return;
      const row = item.querySelector('.desiderio-header__subnav-trigger') || item;

      panel.style.left = '0px';
      panel.style.top = '0px';
      panel.style.maxHeight = `${window.innerHeight - VIEWPORT_EDGE * 2}px`;
      const origin = panel.getBoundingClientRect();
      const rowRect = row.getBoundingClientRect();
      const dropRect = dropdown.getBoundingClientRect();
      const gap = 4;

      // Continue in the parent's direction so a nested flyout doesn't
      // cover the previous menu when the first flyout opened to the left.
      const left = dropRect.left - gap - origin.width;
      const right = dropRect.right + gap;
      const maxX = window.innerWidth - VIEWPORT_EDGE - origin.width;
      const openLeft = left >= VIEWPORT_EDGE && (dropdown.dataset.side === 'left' || right > maxX);
      const x = openLeft ? left : Math.max(VIEWPORT_EDGE, Math.min(right, maxX));

      const style = window.getComputedStyle(panel);
      let y = rowRect.top - parseFloat(style.paddingTop) - parseFloat(style.borderTopWidth);
      y = Math.min(y, window.innerHeight - VIEWPORT_EDGE - origin.height);
      y = Math.max(VIEWPORT_EDGE, y);

      panel.style.left = `${Math.round(x - origin.left)}px`;
      panel.style.top = `${Math.round(y - origin.top)}px`;
      // Deeper disclosures grow inside this panel. Keep them scrollable
      // below the trigger without moving it away from the mouse.
      panel.style.maxHeight = `${window.innerHeight - VIEWPORT_EDGE - y}px`;
      panel.dataset.side = openLeft ? 'left' : 'right';
    };

    const setOpen = (item, open) => {
      item.classList.toggle('is-open', open);
      toggleOf(item)?.setAttribute('aria-expanded', String(open));
      if (open) {
        if (isFlyout(item)) placeFlyout(item);
        return;
      }
      if (hasFlyout(item)) clearPlacement(panelOf(item));
      // A level that closes takes its open levels with it.
      items.forEach(other => {
        if (other !== item && item.contains(other) && other.classList.contains('is-open')) setOpen(other, false);
      });
    };

    // Items nest (level 2 in level 1, Priority+ moves whole branches into
    // "More"), so keeping one branch open spares the exception's ancestors
    // and descendants, not just the exception itself.
    const closeAll = except => items.forEach(item => {
      if (item === except) return;
      if (except && (item.contains(except) || except.contains(item))) return;
      if (item.classList.contains('is-open')) setOpen(item, false);
    });

    const timers = new Map();
    const clearTimer = item => {
      window.clearTimeout(timers.get(item));
      timers.delete(item);
    };
    const later = (item, callback, delay) => {
      clearTimer(item);
      timers.set(item, window.setTimeout(() => {
        timers.delete(item);
        callback();
      }, delay));
    };

    // Safe pointer path: leaving a row with an open flyout spans a polygon
    // from the pointer to the flyout's near and far edges. While the pointer
    // moves inside it (for up to FLYOUT_GRACE), crossing neighbouring rows
    // neither closes the flyout nor opens theirs.
    let grace = null;
    let pointer = { x: -1, y: -1 };
    const endGrace = () => {
      if (!grace) return;
      window.clearTimeout(grace.timer);
      grace = null;
    };
    const settle = () => {
      if (!grace) return;
      const { owner } = grace;
      endGrace();
      const under = document.elementFromPoint(pointer.x, pointer.y);
      if (under && owner.contains(under)) return;
      setOpen(owner, false);
      const target = under?.closest('[data-d-nav-sub]');
      if (target && nav.contains(target) && hoverable(target) && !target.classList.contains('is-open')) {
        later(target, () => {
          closeAll(target);
          setOpen(target, true);
        }, NAV_OPEN_DELAY);
      }
    };

    document.addEventListener('pointermove', event => {
      pointer = { x: event.clientX, y: event.clientY };
      if (grace && !insidePolygon(pointer.x, pointer.y, grace.polygon)) settle();
    }, { passive: true });

    items.forEach(item => {
      const toggle = toggleOf(item);
      if (!toggle) return;

      toggle.addEventListener('click', () => {
        const open = !item.classList.contains('is-open');
        endGrace();
        clearTimer(item);
        closeAll(item);
        setOpen(item, open);
      });

      item.addEventListener('pointerenter', event => {
        if (event.pointerType !== 'mouse' || !hoverable(item)) return;
        clearTimer(item);
        if (grace) {
          // Back on the row (or in its flyout): the path held.
          if (grace.owner === item) endGrace();
          // A neighbour crossed on the way: settle() decides.
          return;
        }
        if (item.classList.contains('is-open')) return;
        later(item, () => {
          closeAll(item);
          setOpen(item, true);
        }, item.classList.contains('desiderio-header__nav-item--groups') ? NAV_OPEN_DELAY_WIDE : NAV_OPEN_DELAY);
      });

      item.addEventListener('pointerleave', event => {
        if (event.pointerType !== 'mouse' || !hoverable(item)) return;
        clearTimer(item);
        if (!item.classList.contains('is-open')) return;
        const panel = panelOf(item);
        const rect = isFlyout(item) ? panel?.getBoundingClientRect() : null;
        if (rect && rect.width > 0) {
          const towardsRight = panel.dataset.side !== 'left';
          const near = towardsRight ? rect.left : rect.right;
          const far = towardsRight ? rect.right : rect.left;
          const x = event.clientX + (towardsRight ? -5 : 5);
          endGrace();
          pointer = { x: event.clientX, y: event.clientY };
          grace = {
            owner: item,
            polygon: [[x, event.clientY], [near, rect.top], [far, rect.top], [far, rect.bottom], [near, rect.bottom]],
            timer: window.setTimeout(settle, FLYOUT_GRACE),
          };
          return;
        }
        later(item, () => setOpen(item, false), NAV_CLOSE_DELAY);
      });

      item.addEventListener('focusout', () => {
        window.requestAnimationFrame(() => {
          if (!item.contains(document.activeElement)) setOpen(item, false);
        });
      });
    });

    document.addEventListener('click', event => {
      if (nav.contains(event.target)) return;
      endGrace();
      closeAll();
    });

    document.addEventListener('keydown', event => {
      if (event.key !== 'Escape') return;
      const openItems = items.filter(item => item.classList.contains('is-open'));
      if (openItems.length === 0) return;
      // The innermost level: an open item without an open item inside it.
      const innermost = openItems.filter(item => !openItems.some(other => other !== item && item.contains(other)));
      const target = innermost.find(item => item.contains(document.activeElement)) || innermost[innermost.length - 1];
      const hadFocus = target.contains(document.activeElement);
      endGrace();
      setOpen(target, false);
      if (hadFocus) toggleOf(target)?.focus();
    });

    // Flyouts follow their row when the page or the dropdown list scrolls
    // and when the window changes size; leaving the wide layout closes all.
    let placeFrame = 0;
    const replace = () => {
      window.cancelAnimationFrame(placeFrame);
      placeFrame = window.requestAnimationFrame(() => {
        items.forEach(item => {
          if (!hasFlyout(item)) return;
          if (item.classList.contains('is-open') && isFlyout(item)) placeFlyout(item);
          else clearPlacement(panelOf(item));
        });
      });
    };
    window.addEventListener('resize', replace, { passive: true });
    window.addEventListener('scroll', replace, { passive: true, capture: true });
    navWideMedia.addEventListener?.('change', () => {
      endGrace();
      closeAll();
      replace();
    });
  });

  /* ------------------------------------------------------------------ */
  /*  6c. Priority+ overflow (one-row desktop nav)                       */
  /* ------------------------------------------------------------------ */
  // Keeps the horizontal nav on a single row: items that do not fit move
  // into the trailing "More" disclosure (already wired by section 6b).
  // Mobile/tablet (<= 1024px) restores everything into the burger panel.
  const navDesktopMedia = window.matchMedia('(min-width: 1025px)');

  document.querySelectorAll('[data-d-primary-nav]').forEach(nav => {
    const list = nav.querySelector('.desiderio-header__nav-list');
    const moreItem = nav.querySelector('[data-d-nav-more]');
    const moreList = nav.querySelector('[data-d-nav-more-list]');
    if (!list || !moreItem || !moreList) return;

    const navItems = [...list.children].filter(li => li !== moreItem);
    if (navItems.length === 0) return;

    const GAP = parseFloat(getComputedStyle(list).columnGap) || 4;
    let widths = [];
    let moreWidth = 0;
    let visibleCount = -1;

    const restoreAll = () => {
      navItems.forEach(li => list.insertBefore(li, moreItem));
      moreItem.hidden = true;
      visibleCount = navItems.length;
    };

    // Item widths only change with content/fonts, not viewport width, so
    // measure once per font state with everything laid out in the row.
    const measure = () => {
      restoreAll();
      delete nav.dataset.dNavPriority;
      widths = navItems.map(li => li.getBoundingClientRect().width);
      moreItem.hidden = false;
      moreWidth = moreItem.getBoundingClientRect().width;
      moreItem.hidden = true;
      visibleCount = -1;
    };

    const update = () => {
      if (!navDesktopMedia.matches) {
        if (visibleCount !== navItems.length) restoreAll();
        delete nav.dataset.dNavPriority;
        return;
      }

      const available = nav.clientWidth;
      const fitsAll = widths.reduce((sum, w) => sum + w, 0) + GAP * (navItems.length - 1) <= available;
      let next = navItems.length;
      if (!fitsAll) {
        let used = moreWidth;
        next = 0;
        while (next < navItems.length && used + widths[next] + GAP * (next + 1) <= available) {
          used += widths[next];
          next += 1;
        }
      }
      if (next === visibleCount) return;

      restoreAll();
      if (next < navItems.length) {
        navItems.slice(next).forEach(li => moreList.append(li));
        moreItem.hidden = false;
        nav.dataset.dNavPriority = 'true';
      } else {
        delete nav.dataset.dNavPriority;
      }
      visibleCount = next;
    };

    measure();
    update();

    let resizeFrame = null;
    let lastNavWidth = nav.clientWidth;
    const onResize = () => {
      if (nav.clientWidth === lastNavWidth) return;
      lastNavWidth = nav.clientWidth;
      window.cancelAnimationFrame(resizeFrame);
      resizeFrame = window.requestAnimationFrame(update);
    };
    new ResizeObserver(onResize).observe(nav);
    navDesktopMedia.addEventListener?.('change', () => { measure(); update(); });
    const refit = () => { measure(); update(); };
    document.fonts?.ready?.then(refit);
    // A font change can wrap the links without resizing the nav itself.
    // Measure again when the new face replaces its fallback.
    let family = getComputedStyle(list).fontFamily;
    document.addEventListener('desiderio:preview-preset', () => {
      const next = getComputedStyle(list).fontFamily;
      if (family === next) return;
      family = next;
      refit();
      if (document.fonts?.status === 'loading') document.fonts.ready.then(refit);
    });
  });

  /* ------------------------------------------------------------------ */
  /*  7. Header search expand/collapse                                   */
  /* ------------------------------------------------------------------ */
  const initHeaderSearch = (scope = document) => {
    scope.querySelectorAll('[data-d-header-search]').forEach(form => {
      if (form.dataset.dHeaderSearchInit === 'true') return;
      form.dataset.dHeaderSearchInit = 'true';

      const toggle = form.querySelector('[data-d-header-search-toggle]');
      const input = form.querySelector('.desiderio-header__search-input');
      if (!toggle || !input) return;

      const hasQuery = () => input.value.trim() !== '';

      const open = ({ focus = true } = {}) => {
        form.classList.remove('desiderio-header__search--collapsed');
        toggle.setAttribute('aria-expanded', 'true');
        input.removeAttribute('tabindex');
        if (focus) {
          window.requestAnimationFrame(() => input.focus());
        }
      };

      const close = ({ force = false } = {}) => {
        if (form.classList.contains('desiderio-header__search--collapsed')) return;
        if (!force && hasQuery()) return;

        form.classList.add('desiderio-header__search--collapsed');
        toggle.setAttribute('aria-expanded', 'false');
        input.setAttribute('tabindex', '-1');
        input.blur();
      };

      toggle.addEventListener('click', () => open());

      if (hasQuery()) {
        open({ focus: false });
      }

      document.addEventListener('click', event => {
        if (form.classList.contains('desiderio-header__search--collapsed')) return;
        if (form.contains(event.target)) return;
        close();
      });

      document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        if (form.classList.contains('desiderio-header__search--collapsed')) return;
        close({ force: true });
        toggle.focus();
      });
    });
  };

  initHeaderSearch();

  /* ------------------------------------------------------------------ */
  /*  7. Consent                                                        */
  /* ------------------------------------------------------------------ */
  const consentBanners = Array.from(document.querySelectorAll(
    '[data-d-consent], [data-cookie-banner], [data-gdpr-banner]',
  ));
  if (consentBanners.length > 0) {
    const key = 'd-consent';
    const preferencesKey = 'd-consent-preferences';
    const stored = store.get(key);

    consentBanners.forEach(candidate => { candidate.hidden = true; });

    if (stored === 'accepted' || stored === 'declined') {
      body.dataset.consent = stored;
    } else {
      // A configured Content Block takes precedence over the site-wide fallback.
      const banner = consentBanners.find(candidate => (
        candidate.matches('[data-cookie-banner], [data-gdpr-banner]')
      )) || consentBanners[0];
      const categoryInputs = Array.from(banner.querySelectorAll('[data-d-consent-category]'));
      banner.hidden = false;

      const preferences = () => categoryInputs.map(input => ({
        id: input.dataset.dConsentCategory,
        allowed: input.checked || input.disabled,
        required: input.disabled,
      }));

      const choose = (status, selectedPreferences = []) => {
        store.set(key, status);
        if (selectedPreferences.length > 0) {
          store.set(preferencesKey, JSON.stringify(selectedPreferences));
        } else {
          store.remove(preferencesKey);
        }
        body.dataset.consent = status;
        consentBanners.forEach(candidate => {
          rescueFocus(candidate);
          candidate.hidden = true;
        });
        window.dispatchEvent(new CustomEvent('desiderio:consent-change', {
          detail: { status, preferences: selectedPreferences },
        }));
      };

      const accept = banner.querySelector('[data-d-consent-accept], .cookie-banner__action--accept, .gdpr-banner__action--accept');
      const decline = banner.querySelector('[data-d-consent-decline], .cookie-banner__action--decline');
      const save = banner.querySelector('.gdpr-banner__action--save');

      accept?.addEventListener('click', () => {
        categoryInputs.forEach(input => { input.checked = true; });
        choose('accepted', preferences());
      });
      decline?.addEventListener('click', () => choose('declined'));
      save?.addEventListener('click', () => {
        const selectedPreferences = preferences();
        const optionalAllowed = selectedPreferences.some(preference => (
          !preference.required && preference.allowed
        ));
        choose(optionalAllowed ? 'accepted' : 'declined', selectedPreferences);
      });
    }
  }

  /* ------------------------------------------------------------------ */
  /*  8. Back to top                                                     */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-back-to-top]').forEach(btn => {
    const threshold = parseInt(btn.dataset.threshold, 10) || 300;

    const toggle = () => btn.classList.toggle('is-hidden', window.scrollY < threshold);
    toggle();
    window.addEventListener('scroll', toggle, { passive: true });

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduce.matches ? 'auto' : 'smooth' }));
  });

  /* ------------------------------------------------------------------ */
  /*  9. Pricing slider                                                  */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-pricing-slider]').forEach(root => {
    const range = root.querySelector('[data-d-pricing-slider-range]');
    const tiers = Array.from(root.querySelectorAll('[data-d-pricing-slider-tier]'));
    const ticks = Array.from(root.querySelectorAll('[data-d-pricing-slider-tick]'));
    const dialog = root.querySelector('[data-d-pricing-slider-dialog]');
    const openButton = root.querySelector('[data-d-pricing-slider-open]');

    if (!range || tiers.length === 0) return;

    // One slider step per tier: the stored template may still say 0-100.
    range.min = '0';
    range.max = String(tiers.length - 1);
    range.step = '1';
    root.setAttribute('data-enhanced', '');

    const text = (tier, selector) => tier.querySelector(selector)?.textContent?.replace(/\s+/g, ' ').trim() || '';
    const summary = tier => [
      [text(tier, '.pricing-slider__volume'), text(tier, '.pricing-slider__unit')].filter(Boolean).join(' '),
      text(tier, '.pricing-slider__price'),
    ].filter(Boolean).join(', ');

    const activeIndex = () => {
      const value = Math.round(Number(range.value));
      return Number.isFinite(value) ? Math.min(Math.max(value, 0), tiers.length - 1) : 0;
    };

    const activate = () => {
      const index = activeIndex();
      tiers.forEach((tier, i) => {
        tier.classList.toggle('pricing-slider__tier--active', i === index);
        tier.setAttribute('aria-current', String(i === index));
      });
      ticks.forEach((tick, i) => tick.classList.toggle('pricing-slider__tick--active', i === index));
      range.setAttribute('aria-valuetext', summary(tiers[index]));
    };

    ticks.forEach(tick => tick.addEventListener('click', () => {
      range.value = tick.dataset.dPricingSliderTick || '0';
      activate();
      range.focus();
    }));
    range.addEventListener('input', activate);
    range.addEventListener('change', activate);
    activate();

    if (!dialog || !openButton || typeof dialog.showModal !== 'function') {
      openButton?.setAttribute('hidden', '');
      return;
    }

    // The form's read-only "Your estimate" field carries the selection.
    const estimateField = () => dialog.querySelector('[data-d-pricing-slider-estimate]');
    const open = () => {
      const field = estimateField();
      if (field) field.value = summary(tiers[activeIndex()]);
      dialog.showModal();
      dialog.querySelector('input:not([readonly]):not([type="hidden"]), textarea, select')?.focus();
    };

    openButton.addEventListener('click', open);
    root.querySelector('[data-d-pricing-slider-close]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => openButton.focus());

    // After a submit the page comes back with the form's errors or its
    // confirmation inside the closed dialog: open it again so they are seen,
    // and restore the slider to the submitted selection.
    const submitted = estimateField()?.value;
    if (submitted) {
      const match = tiers.findIndex(tier => summary(tier) === submitted);
      if (match >= 0) {
        range.value = String(match);
        activate();
      }
    }
    // A submit is remembered for this estimator (by its range id) for the
    // one page load that follows; storage may be unavailable, then only
    // validation errors reopen the dialog.
    const flag = `d-pricing-slider:${range.id}`;
    let returning = false;
    try {
      returning = sessionStorage.getItem(flag) === '1';
      sessionStorage.removeItem(flag);
    } catch (error) { /* private mode or blocked storage */ }
    dialog.querySelector('form')?.addEventListener('submit', () => {
      try { sessionStorage.setItem(flag, '1'); } catch (error) { /* ignore */ }
    });
    const hasErrors = dialog.querySelector('.error, .has-error, [aria-invalid="true"]');
    if (returning || hasErrors) dialog.showModal();
  });

  /* ------------------------------------------------------------------ */
  /*  10. Solr suggest                                                   */
  /* ------------------------------------------------------------------ */
  const appendHighlightedText = (target, text, query) => {
    const source = String(text || '');
    const needle = String(query || '').trim();

    if (!needle) {
      target.textContent = source;
      return;
    }

    const lowerSource = source.toLocaleLowerCase();
    const lowerNeedle = needle.toLocaleLowerCase();
    let offset = 0;

    while (offset < source.length) {
      const match = lowerSource.indexOf(lowerNeedle, offset);

      if (match === -1) {
        target.append(document.createTextNode(source.slice(offset)));
        break;
      }

      if (match > offset) {
        target.append(document.createTextNode(source.slice(offset, match)));
      }

      const mark = document.createElement('mark');
      mark.className = 'd-solr-suggest__mark';
      mark.textContent = source.slice(match, match + needle.length);
      target.append(mark);
      offset = match + needle.length;
    }
  };

  const normalizeDocuments = documents => {
    if (Array.isArray(documents)) return documents;
    if (documents && typeof documents === 'object') return Object.values(documents);
    return [];
  };

  const createContentTypeLabels = input => ({
    pages: input.dataset.dSolrTypeLabelPages || 'Pages',
    tx_news_domain_model_news: input.dataset.dSolrTypeLabelNews || 'News',
    tt_address: input.dataset.dSolrTypeLabelAddresses || 'Addresses',
    tx_sfeventmgt_domain_model_event: input.dataset.dSolrTypeLabelEvents || 'Events',
    tx_jobapplications_domain_model_posting: input.dataset.dSolrTypeLabelJobs || 'Jobs',
    tx_dpnglossary_domain_model_term: input.dataset.dSolrTypeLabelGlossary || 'Glossary',
    tx_skillflow_skill: input.dataset.dSolrTypeLabelSkills || 'Skills',
    // Skillflow indexes the skill records of nr_llm under their own table.
    tx_nrllm_skill: input.dataset.dSolrTypeLabelSkills || 'Skills',
  });

  class DesiderioSolrSuggest {
    constructor(form) {
      this.form = form;
      this.input = form.querySelector('[data-d-solr-suggest], .js-solr-q, input[name$="[q]"]');
      if (!this.input) return;

      this.disableLegacySuggest();

      this.minChars = parseInt(form.dataset.suggestMinChars, 10) || 3;
      this.debounceMs = parseInt(form.dataset.suggestDebounce, 10) || 220;
      this.maxSuggestions = parseInt(form.dataset.suggestMaxItems, 10) || 10;
      this.queryParam = form.dataset.suggestParam || 'tx_solr[queryString]';
      this.contentTypeLabels = createContentTypeLabels(this.input);
      // A search form of a plugin (events): records only, because its own
      // search may not find every word of the index, and a search without a
      // word is valid when the form has other fields.
      this.documentsOnly = form.dataset.suggestResults === 'documents';
      this.allowEmpty = form.dataset.suggestAllowEmpty === 'true';
      this.timer = null;
      this.abortController = null;
      this.activeIndex = -1;
      this.items = [];

      const anchor = this.input.closest('.input-group') || this.input.parentElement || form;
      const listId = `d-solr-suggest-${Math.random().toString(36).slice(2)}`;

      anchor.classList.add('d-solr-suggest-anchor');
      this.list = document.createElement('ul');
      // A menu surface: it follows the site's menu colour and menu accent
      // (01-menu-surface.css), like the header's menus it opens next to.
      this.list.className = 'd-solr-suggest d-menu-surface d-menu-popover';
      this.list.id = listId;
      this.list.setAttribute('role', 'listbox');
      this.list.hidden = true;
      anchor.append(this.list);

      this.input.setAttribute('role', 'combobox');
      this.input.setAttribute('aria-autocomplete', 'list');
      this.input.setAttribute('aria-haspopup', 'listbox');
      this.input.setAttribute('aria-controls', listId);
      this.input.setAttribute('aria-expanded', 'false');
      this.input.setAttribute('autocomplete', 'off');

      this.input.addEventListener('input', () => this.onInput());
      this.input.addEventListener('keydown', event => this.onKeydown(event));
      this.input.addEventListener('focus', () => this.onInput());
      this.form.addEventListener('submit', event => this.onSubmit(event));
      document.addEventListener('click', event => {
        if (!this.form.contains(event.target) && !this.list.contains(event.target)) {
          this.close();
        }
      });
    }

    disableLegacySuggest() {
      this.input.classList.remove('tx-solr-suggest', 'tx-solr-suggest-focus');

      document
        .querySelectorAll('.autocomplete-suggestions.tx-solr-autosuggest, .tx-solr-autosuggest')
        .forEach(element => element.remove());
    }

    onSubmit(event) {
      if (this.allowEmpty || this.input.value.trim() !== '') return;

      event.preventDefault();
      this.input.focus();
      this.close();
    }

    onInput() {
      window.clearTimeout(this.timer);

      const query = this.input.value.trim();
      // The CJK analyzer indexes pairs of characters, including city names.
      const minimum = /^\p{Script=Han}+$/u.test(query) ? Math.min(2, this.minChars) : this.minChars;
      if (query.length < minimum) {
        this.close();
        return;
      }

      this.timer = window.setTimeout(() => this.fetchSuggestions(query), this.debounceMs);
    }

    async fetchSuggestions(query) {
      this.abortController?.abort();
      this.abortController = new AbortController();

      try {
        const url = new URL(this.form.dataset.suggest, window.location.href);
        url.searchParams.set(this.queryParam, query);

        const response = await fetch(url.toString(), {
          headers: { Accept: 'application/json' },
          signal: this.abortController.signal,
        });

        if (!response.ok) {
          this.close();
          return;
        }

        const data = await response.json();

        if (query !== this.input.value.trim()) {
          return;
        }

        this.render(data, query);
      } catch (error) {
        if (error.name !== 'AbortError') {
          this.close();
        }
      }
    }

    render(data, query) {
      this.list.replaceChildren();
      this.items = [];
      this.activeIndex = -1;

      // Solr's spell field has only bigrams for Chinese. Complete those
      // prefixes from the city facet of this search, including collapsed rows.
      const terms = new Map(Object.entries(this.documentsOnly ? {} : data?.suggestions || {}));
      if (!this.documentsOnly && /^\p{Script=Han}+$/u.test(query)) {
        const cities = this.form.closest('.d-solr-create')?.querySelectorAll('[data-facet-name="city"] [data-facet-item-value]');
        for (const city of cities || []) {
          const name = city.dataset.facetItemValue;
          if (!name.startsWith(query)) continue;
          if (name !== query) terms.delete(query);
          terms.set(name, city.querySelector('.d-facet-option__count')?.textContent.trim());
        }
      }
      const suggestions = [...terms]
        .slice(0, this.maxSuggestions)
        .map(([label, count]) => ({
          type: 'term',
          label,
          count,
        }));
      const documents = normalizeDocuments(data?.documents)
        .filter(document => document && document.title && document.link)
        .map(document => ({
          type: 'document',
          label: document.title,
          link: document.link,
          content: document.content || '',
          resultType: this.documentsOnly ? '' : this.getContentTypeLabel(document.type),
        }));

      suggestions.forEach(item => this.appendOption(item, query));

      if (documents.length > 0) {
        const group = document.createElement('li');
        group.className = 'd-solr-suggest__group';
        group.setAttribute('role', 'presentation');
        group.textContent = this.form.dataset.suggestHeader || 'Top results';
        this.list.append(group);
        documents.forEach(item => this.appendOption(item, query));
      }

      if (this.items.length === 0) {
        this.close();
        return;
      }

      this.list.hidden = false;
      this.input.setAttribute('aria-expanded', 'true');
    }

    getContentTypeLabel(type) {
      const documentType = String(type || '');
      return this.contentTypeLabels[documentType] || documentType;
    }

    appendOption(item, query) {
      const option = document.createElement('li');
      const optionId = `${this.list.id}-option-${this.items.length}`;

      option.className = `d-solr-suggest__option d-solr-suggest__option--${item.type}`;
      option.id = optionId;
      option.setAttribute('role', 'option');
      option.setAttribute('aria-selected', 'false');
      option.addEventListener('pointerdown', event => {
        event.preventDefault();
        this.choose(item);
      });

      if (item.type === 'term') {
        const term = document.createElement('span');
        term.className = 'd-solr-suggest__term';
        appendHighlightedText(term, item.label, query);
        option.append(term);

        if (item.count !== undefined) {
          const count = document.createElement('span');
          count.className = 'd-solr-suggest__count';
          count.textContent = item.count;
          option.append(count);
        }
      } else {
        const body = document.createElement('span');
        body.className = 'd-solr-suggest__document';

        const title = document.createElement('span');
        title.className = 'd-solr-suggest__title';
        appendHighlightedText(title, item.label, query);
        body.append(title);

        if (item.content) {
          const content = document.createElement('span');
          content.className = 'd-solr-suggest__content';
          content.textContent = item.content;
          body.append(content);
        }

        option.append(body);

        if (item.resultType) {
          const type = document.createElement('span');
          type.className = 'd-solr-suggest__type';
          type.textContent = item.resultType;
          option.append(type);
        }
      }

      this.items.push({ item, element: option });
      this.list.append(option);
    }

    onKeydown(event) {
      if (this.list.hidden) return;

      if (event.key === 'ArrowDown') {
        event.preventDefault();
        this.moveActive(1);
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        this.moveActive(-1);
      } else if (event.key === 'Enter' && this.activeIndex >= 0) {
        event.preventDefault();
        this.choose(this.items[this.activeIndex].item);
      } else if (event.key === 'Escape') {
        // Only close the list: Chrome and Safari would also empty the field.
        event.preventDefault();
        this.close();
      }
    }

    moveActive(direction) {
      if (this.items.length === 0) return;

      this.activeIndex = (this.activeIndex + direction + this.items.length) % this.items.length;
      this.items.forEach(({ element }, index) => {
        const active = index === this.activeIndex;
        element.classList.toggle('is-active', active);
        element.setAttribute('aria-selected', String(active));
      });

      const activeElement = this.items[this.activeIndex].element;
      this.input.setAttribute('aria-activedescendant', activeElement.id);
      activeElement.scrollIntoView({ block: 'nearest' });
    }

    choose(item) {
      if (item.type === 'document' && item.link) {
        window.location.href = item.link;
        return;
      }

      this.input.value = item.label;
      this.close();

      if (typeof this.form.requestSubmit === 'function') {
        this.form.requestSubmit();
      } else {
        this.form.submit();
      }
    }

    close() {
      this.list.hidden = true;
      this.list.replaceChildren();
      this.items = [];
      this.activeIndex = -1;
      this.input.setAttribute('aria-expanded', 'false');
      this.input.removeAttribute('aria-activedescendant');
    }
  }

  const initSolrSuggest = (scope = document) => {
    scope.querySelectorAll('form[data-suggest]').forEach(form => {
      if (form.dataset.dSolrSuggestInit === 'true') return;
      if (!form.querySelector('[data-d-solr-suggest], .js-solr-q, input[name$="[q]"]')) return;
      form.dataset.dSolrSuggestInit = 'true';
      new DesiderioSolrSuggest(form);
    });
  };

  initSolrSuggest();
  document.body?.addEventListener('tx_solr_updated', () => initSolrSuggest());

  /* ------------------------------------------------------------------ */
  /*  11. Powermail multi-step state                                     */
  /* ------------------------------------------------------------------ */
  const powermailErrorSelector = [
    '.border-destructive',
    '.parsley-error',
    '.powermail_field_error',
    '.powermail-errors-list.filled',
    '[data-powermail-error]',
  ].join(',');
  const powermailGeneratedErrorSelector = [
    '.powermail-errors-list:not(.d-powermail-field-error-list)',
    '[data-powermail-error]',
  ].join(',');
  const powermailControlSelector = [
    'input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="reset"])',
    'select',
    'textarea',
  ].join(',');
  const powermailAutocompleteByMarker = {
    name: 'name',
    email: 'email',
    phone: 'tel',
    company: 'organization',
  };
  const powermailErrorFallback = 'Please check this field.';
  const powermailMessageFallbacks = {
    required: 'Please complete this field.',
    number: 'Enter a number.',
    integer: 'Enter a whole number.',
    min: 'Enter a value of at least %s.',
    max: 'Enter a value of at most %s.',
  };

  const getPowermailFieldsets = form => Array.from(form.querySelectorAll('.powermail_fieldset'));

  const getVisiblePowermailIndex = fieldsets => {
    const visibleIndex = fieldsets.findIndex(fieldset => (
      fieldset.style.display !== 'none' && !fieldset.hidden
    ));

    return visibleIndex >= 0 ? visibleIndex : 0;
  };

  const showPowermailFieldset = (fieldsets, activeIndex) => {
    fieldsets.forEach((fieldset, index) => {
      fieldset.style.display = index === activeIndex ? '' : 'none';
    });
  };

  const setPowermailStepState = (button, active) => {
    button.classList.toggle('active', active);
    button.dataset.active = active ? 'true' : 'false';
    button.dataset.state = active ? 'active' : 'inactive';

    if (active) {
      button.setAttribute('aria-current', 'step');
    } else {
      button.removeAttribute('aria-current');
    }

    if (button.dataset.powermailStepLabel) {
      button.setAttribute(
        'aria-label',
        `${button.dataset.powermailStepLabel}${active ? (button.dataset.powermailStepCurrentSuffix || '') : ''}`,
      );
    }
  };

  const getPowermailFieldWrapper = control => control.closest('[class*="powermail_fieldwrap_"]');

  const getPowermailMarkerFromWrapper = wrapper => {
    if (!wrapper) return '';

    const markerClass = Array.from(wrapper.classList).find(className => (
      className.startsWith('powermail_fieldwrap_')
      && !className.startsWith('powermail_fieldwrap_type_')
    ));

    return markerClass ? markerClass.replace('powermail_fieldwrap_', '') : '';
  };

  const getPowermailMarkerFromControl = control => {
    const wrapperMarker = getPowermailMarkerFromWrapper(getPowermailFieldWrapper(control));
    if (wrapperMarker) return wrapperMarker;

    const idMatch = control.id?.match(/^powermail_field_(.+?)(?:_\d+)?$/);
    return idMatch ? idMatch[1] : '';
  };

  const getPowermailErrorContainer = (field, create = true) => {
    const { marker, wrapper } = field;
    if (!marker || !wrapper) return null;

    const byData = wrapper.querySelector(`[data-powermail-field-error="${marker}"]`);
    if (byData) return byData;

    const byId = wrapper.querySelector(`#powermail_field_error_${marker}`);
    if (byId) return byId;

    const byClass = wrapper.querySelector(`.powermail_field_error_container_${marker}`);
    if (byClass) return byClass;

    if (!create) return null;

    const container = document.createElement('div');
    container.id = `powermail_field_error_${marker}`;
    container.className = `powermail_field_error_container_${marker}`;
    container.dataset.powermailFieldError = marker;
    wrapper.appendChild(container);

    return container;
  };

  const getPowermailDescribedByIds = (control, removeId = '') => (
    (control.getAttribute('aria-describedby') || '').split(/\s+/).filter(existingId => {
      if (!existingId) return false;
      if (existingId === removeId) return false;

      const describedElement = document.getElementById(existingId);
      return Boolean(describedElement) && !describedElement.matches(powermailGeneratedErrorSelector);
    })
  );

  const setPowermailDescribedByIds = (control, describedBy) => {
    if (describedBy.length > 0) {
      control.setAttribute('aria-describedby', describedBy.join(' '));
      return;
    }

    control.removeAttribute('aria-describedby');
  };

  const addDescribedBy = (control, id) => {
    if (!id) return;

    const describedBy = new Set(getPowermailDescribedByIds(control));
    describedBy.add(id);
    setPowermailDescribedByIds(control, Array.from(describedBy));
  };

  const removeDescribedBy = (control, id) => {
    if (!id) return;

    setPowermailDescribedByIds(control, getPowermailDescribedByIds(control, id));
  };

  const getPowermailFields = form => {
    const fieldsByMarker = new Map();

    form.querySelectorAll(powermailControlSelector).forEach(control => {
      if (control.disabled) return;

      const marker = getPowermailMarkerFromControl(control);
      const wrapper = getPowermailFieldWrapper(control);
      if (!marker || !wrapper) return;

      if (!fieldsByMarker.has(marker)) {
        fieldsByMarker.set(marker, {
          marker,
          wrapper,
          controls: [],
          fieldset: control.closest('.powermail_fieldset'),
        });
      }

      fieldsByMarker.get(marker).controls.push(control);
    });

    return Array.from(fieldsByMarker.values());
  };

  const applyPowermailAutocomplete = form => {
    getPowermailFields(form).forEach(field => {
      const autocomplete = powermailAutocompleteByMarker[field.marker];
      if (!autocomplete) return;

      field.controls.forEach(control => {
        if (control.matches('select, textarea, input')) {
          const currentValue = control.getAttribute('autocomplete');
          if (currentValue === null || currentValue === '') {
            control.setAttribute('autocomplete', autocomplete);
          }
        }
      });
    });
  };

  const getPowermailValidationScope = form => {
    if (form.dataset.powermailA11yValidateScope === 'all') return 'all';
    if (form.dataset.powermailA11yValidateScope) return form.dataset.powermailA11yValidateScope;

    return '';
  };

  const shouldValidatePowermailField = (form, field) => {
    const scope = getPowermailValidationScope(form);
    if (scope === 'all') return true;
    if (scope) return field.fieldset?.id === scope;
    if (!form.classList.contains('powermail_morestep')) return form.dataset.powermailA11yValidated === 'true';

    return false;
  };

  const uniquePowermailMessages = messages => Array.from(new Set(
    messages.map(message => String(message || '').replace(/\s+/g, ' ').trim()).filter(Boolean),
  ));

  const getPowermailMessageTemplate = (form, key) => {
    const datasetKey = `powermailMessage${key.charAt(0).toUpperCase()}${key.slice(1)}`;
    return form.dataset[datasetKey] || powermailMessageFallbacks[key] || powermailErrorFallback;
  };

  const formatPowermailMessage = (message, value) => (
    String(message || powermailErrorFallback)
      .replace(/%s/g, String(value))
      .replace(/\{value\}/g, String(value))
  );

  const getPowermailRequiredMessage = (form, control) => (
    getPowermailMessageTemplate(form, 'required')
    || control.dataset.powermailRequiredMessage
    || control.validationMessage
  );

  const getPowermailConstraintValue = (control, attribute, dataAttribute) => (
    control.getAttribute(attribute) || control.getAttribute(dataAttribute) || ''
  );

  const getPowermailNumericValue = value => Number(String(value || '').trim().replace(',', '.'));

  const hasPowermailNumericValue = value => value !== '' && Number.isFinite(getPowermailNumericValue(value));

  const hasPowermailIntegerConstraint = control => {
    if (control.getAttribute('data-powermail-type') === 'integer') return true;
    if (control.getAttribute('type') !== 'number') return false;

    const step = control.getAttribute('step');
    return step === null || step === '' || step === '1';
  };

  const getPowermailGeneratedErrorElements = field => Array.from(
    field.wrapper.querySelectorAll(powermailGeneratedErrorSelector),
  ).filter(element => !element.closest('[data-powermail-field-error]'));

  const getPowermailRenderedMessages = field => uniquePowermailMessages(
    getPowermailGeneratedErrorElements(field)
      .flatMap(element => Array.from(element.matches('li') ? [element] : element.querySelectorAll('li')))
      .map(item => item.textContent),
  );

  const removePowermailGeneratedErrors = field => {
    getPowermailGeneratedErrorElements(field).forEach(element => element.remove());
  };

  const getPowermailControlMessages = (form, control) => {
    const messages = [];
    const value = String(control.value || '').trim();
    const validity = control.validity;
    const required = control.required
      || control.dataset.powermailRequired === 'true'
      || control.getAttribute('aria-required') === 'true';

    // Checkboxes and radio groups can be missing a selection while their value is nonempty.
    if (validity?.valueMissing || (required && value === '' && !validity?.badInput)) {
      messages.push(getPowermailRequiredMessage(form, control));
      return uniquePowermailMessages(messages);
    }

    if (value === '' && !validity?.badInput) return messages;

    const numericValue = getPowermailNumericValue(value);
    const hasNumericValue = hasPowermailNumericValue(value);
    const min = getPowermailConstraintValue(control, 'min', 'data-powermail-min');
    const max = getPowermailConstraintValue(control, 'max', 'data-powermail-max');

    if ((validity?.badInput || control.getAttribute('data-powermail-type') === 'integer') && !hasNumericValue) {
      messages.push(getPowermailMessageTemplate(form, 'number'));
    }

    if (
      hasPowermailIntegerConstraint(control)
      && hasNumericValue
      && (!Number.isInteger(numericValue) || validity?.stepMismatch)
    ) {
      messages.push(getPowermailMessageTemplate(form, 'integer'));
    }

    if (min !== '' && hasNumericValue && numericValue < Number(min)) {
      messages.push(formatPowermailMessage(getPowermailMessageTemplate(form, 'min'), min));
    }

    if (max !== '' && hasNumericValue && numericValue > Number(max)) {
      messages.push(formatPowermailMessage(getPowermailMessageTemplate(form, 'max'), max));
    }

    if ((validity?.typeMismatch || validity?.patternMismatch) && control.dataset.powermailErrorMessage) {
      messages.push(control.dataset.powermailErrorMessage);
    }

    if (messages.length === 0 && validity && !validity.valid && control.validationMessage) {
      messages.push(control.validationMessage);
    }

    return uniquePowermailMessages(messages);
  };

  const getPowermailFieldMessages = (form, field) => {
    const constraintMessages = uniquePowermailMessages(
      field.controls.flatMap(control => getPowermailControlMessages(form, control)),
    );
    if (constraintMessages.length > 0) return constraintMessages;

    const renderedMessages = getPowermailRenderedMessages(field);
    if (renderedMessages.length > 0) return renderedMessages;

    const control = field.controls.find(item => item.validationMessage) || field.controls[0];
    const required = control && (
      control.required
      || control.dataset.powermailRequired === 'true'
      || control.getAttribute('aria-required') === 'true'
    );

    return uniquePowermailMessages([
      required
        ? getPowermailRequiredMessage(form, control)
        : control?.dataset?.powermailRequiredMessage
          || control?.dataset?.powermailErrorMessage
          || control?.validationMessage
          || powermailErrorFallback,
    ]);
  };

  const renderPowermailFieldMessages = (container, messages) => {
    if (!container) return;

    container.textContent = '';
    if (messages.length === 0) {
      container.removeAttribute('role');
      return;
    }

    container.removeAttribute('role');

    const stack = document.createElement('div');
    stack.className = 'd-powermail-field-error-stack';

    const body = document.createElement('div');
    body.className = 'd-powermail-field-error-body';

    if (messages.length === 1) {
      const message = document.createElement('p');
      message.className = 'd-powermail-field-error-message';
      message.textContent = messages[0];
      body.appendChild(message);
    } else {
      const list = document.createElement('ul');
      list.className = 'd-powermail-field-error-list';
      messages.forEach(text => {
        const item = document.createElement('li');
        item.textContent = text;
        list.appendChild(item);
      });
      body.appendChild(list);
    }

    stack.appendChild(body);
    container.appendChild(stack);
  };

  const getPowermailFieldLabel = field => {
    const label = field.wrapper.querySelector('[data-slot="field-label"], [data-slot="field-legend"], label, legend');
    const labelText = label?.textContent?.replace(/\*/g, '').replace(/\s+/g, ' ').trim();

    return labelText || field.controls[0]?.getAttribute('name') || field.marker;
  };

  const isPowermailFieldRequired = field => (
    field.controls.some(control => (
      control.required
      || control.dataset.powermailRequired === 'true'
      || control.getAttribute('aria-required') === 'true'
    ))
  );

  const isPowermailFieldEmpty = field => {
    const firstControl = field.controls[0];
    if (!firstControl) return false;

    if (firstControl.type === 'checkbox' || firstControl.type === 'radio') {
      return !field.controls.some(control => control.checked);
    }

    if (firstControl.type === 'file') {
      return !field.controls.some(control => control.files?.length > 0);
    }

    return !field.controls.some(control => String(control.value || '').trim() !== '');
  };

  const hasPowermailRenderedError = field => {
    return field.wrapper.querySelector(powermailErrorSelector) !== null;
  };

  const getPowermailErrorSummaryMode = form => (
    String(form.dataset.powermailErrorSummaryMode || 'after-submit').trim().toLowerCase()
  );

  const getPowermailErrorFocusMode = form => (
    String(form.dataset.powermailErrorFocus || 'first-error').trim().toLowerCase()
  );

  const isPowermailErrorSummaryDisabled = form => (
    ['off', 'false', '0', 'none'].includes(getPowermailErrorSummaryMode(form))
  );

  const hasPowermailServerSummary = form => (
    form.querySelector('[data-powermail-server-error-summary]') !== null
  );

  const shouldShowPowermailErrorSummary = (form, invalidFields) => {
    if (invalidFields.length === 0 || isPowermailErrorSummaryDisabled(form)) return false;

    const mode = getPowermailErrorSummaryMode(form);
    if (['always', 'true', '1', 'on'].includes(mode)) return true;

    return (
      form.dataset.powermailA11ySubmitted === 'true'
      || invalidFields.some(({ field }) => hasPowermailRenderedError(field))
    );
  };

  const focusPowermailFirstInvalidControl = (invalidFields, options = {}) => {
    const firstInvalidControl = invalidFields.find(({ control }) => control)?.control;
    if (!firstInvalidControl) return;

    const focus = () => {
      if (!document.contains(firstInvalidControl)) return;

      firstInvalidControl.focus({ preventScroll: true });
      firstInvalidControl.scrollIntoView({
        behavior: options.behavior || 'auto',
        block: 'center',
        inline: 'nearest',
      });
    };

    const delay = Number(options.delay || 0);
    if (delay > 0) {
      window.setTimeout(focus, delay);
      return;
    }

    focus();
  };

  const isPowermailFieldInvalid = (form, field) => {
    if (hasPowermailRenderedError(field)) return true;
    if (!shouldValidatePowermailField(form, field)) return false;
    if (isPowermailFieldRequired(field) && isPowermailFieldEmpty(field)) return true;

    return field.controls.some(control => control.validity && !control.validity.valid);
  };

  const syncPowermailFieldAccessibility = form => {
    const invalidFields = [];

    getPowermailFields(form).forEach(field => {
      const errorContainer = getPowermailErrorContainer(field);
      const invalid = isPowermailFieldInvalid(form, field);
      const messages = invalid ? getPowermailFieldMessages(form, field) : [];

      removePowermailGeneratedErrors(field);

      if (invalid) {
        field.wrapper.dataset.invalid = 'true';
      } else {
        delete field.wrapper.dataset.invalid;
      }

      field.controls.forEach(control => {
        if (invalid) {
          if (errorContainer) addDescribedBy(control, errorContainer.id);
          control.setAttribute('aria-invalid', 'true');
          if (errorContainer) {
            control.setAttribute('aria-errormessage', errorContainer.id);
          }
        } else {
          if (errorContainer) removeDescribedBy(control, errorContainer.id);
          control.removeAttribute('aria-invalid');
          control.removeAttribute('aria-errormessage');
        }
      });

      if (invalid) {
        renderPowermailFieldMessages(errorContainer, messages);

        invalidFields.push({
          field,
          label: getPowermailFieldLabel(field),
          messages,
          control: field.controls.find(control => control.id) || field.controls[0],
        });
      } else if (errorContainer) {
        renderPowermailFieldMessages(errorContainer, []);
      }
    });

    return invalidFields;
  };

  const syncPowermailDocumentTitle = (form, hasErrors) => {
    if (!document.title) return;
    if (!form.dataset.powermailOriginalTitle) {
      form.dataset.powermailOriginalTitle = document.title;
    }

    if (hasErrors) {
      if (!document.title.startsWith('Error: ')) {
        document.title = `Error: ${form.dataset.powermailOriginalTitle}`;
      }
      return;
    }

    if (document.title.startsWith('Error: ')) {
      document.title = form.dataset.powermailOriginalTitle;
    }
  };

  const renderPowermailErrorSummary = (form, invalidFields) => {
    const summary = form.querySelector('[data-powermail-error-summary]');
    const list = summary?.querySelector('[data-powermail-error-summary-list]');
    const hasErrors = invalidFields.length > 0;
    const shouldShow = !hasPowermailServerSummary(form) && shouldShowPowermailErrorSummary(form, invalidFields);

    if (!summary || !list) {
      syncPowermailDocumentTitle(form, hasErrors);
      return;
    }

    list.textContent = '';
    summary.hidden = !shouldShow;
    summary.classList.toggle('hidden', !shouldShow);
    syncPowermailDocumentTitle(form, hasErrors);
    if (!shouldShow) return;

    invalidFields.forEach(({ field, label, messages, control }) => {
      const item = document.createElement('li');
      const link = document.createElement('a');
      const targetId = control.id || `powermail_field_${field.marker}`;

      link.href = `#${targetId}`;
      link.className = 'underline underline-offset-4';
      link.textContent = label;
      link.addEventListener('click', event => {
        event.preventDefault();

        const fieldsets = getPowermailFieldsets(form);
        const index = fieldsets.indexOf(field.fieldset);
        if (index >= 0) {
          showPowermailFieldset(fieldsets, index);
          form.querySelectorAll('[data-powermail-morestep-current]').forEach(button => {
            setPowermailStepState(button, Number(button.dataset.powermailMorestepCurrent) === index);
          });
        }

        control.focus({ preventScroll: false });
      });

      item.appendChild(link);
      if (messages.length > 0) {
        const messageList = document.createElement('ul');
        messageList.className = 'mt-1 list-disc space-y-1 ps-4 text-muted-foreground';
        messages.forEach(message => {
          const messageItem = document.createElement('li');
          messageItem.textContent = message;
          messageList.appendChild(messageItem);
        });
        item.appendChild(messageList);
      }
      list.appendChild(item);
    });
  };

  const syncPowermailA11y = (form, options = {}) => {
    applyPowermailAutocomplete(form);
    const invalidFields = syncPowermailFieldAccessibility(form);
    const hasServerErrors = invalidFields.some(({ field }) => hasPowermailRenderedError(field));

    renderPowermailErrorSummary(form, invalidFields);

    const shouldFocusServerErrors = (
      options.focusServerErrors
      && hasServerErrors
      && form.dataset.powermailServerErrorsFocused !== 'true'
    );

    if (shouldFocusServerErrors) {
      form.dataset.powermailServerErrorsFocused = 'true';
    }

    if (
      invalidFields.length > 0
      && getPowermailErrorFocusMode(form) === 'first-error'
      && (options.focusFirstError || shouldFocusServerErrors)
    ) {
      focusPowermailFirstInvalidControl(
        invalidFields,
        shouldFocusServerErrors ? { delay: 300, behavior: 'smooth' } : {},
      );
    }

    return invalidFields;
  };

  const getPowermailErrorIndex = fieldsets => fieldsets.findIndex(fieldset => (
    fieldset.querySelector(powermailErrorSelector) !== null
  ));

  const syncPowermailMultistep = form => {
    if (!form?.classList?.contains('powermail_morestep')) return;

    const fieldsets = getPowermailFieldsets(form);
    if (fieldsets.length === 0) return;

    const errorIndex = getPowermailErrorIndex(fieldsets);
    const activeIndex = errorIndex >= 0 ? errorIndex : getVisiblePowermailIndex(fieldsets);

    showPowermailFieldset(fieldsets, activeIndex);

    form.querySelectorAll('[data-powermail-morestep-current]').forEach(button => {
      setPowermailStepState(button, Number(button.dataset.powermailMorestepCurrent) === activeIndex);
    });
  };

  const initPowermailForms = (scope = document) => {
    scope.querySelectorAll('form').forEach(form => {
      if (!form.classList.contains('powermail_morestep') && !form.querySelector('.powermail_fieldset, [class*="powermail_fieldwrap_"]')) return;

      syncPowermailMultistep(form);
      syncPowermailA11y(form, { focusServerErrors: true });
    });
  };

  initPowermailForms();
  window.setTimeout(() => initPowermailForms(), 0);
  window.setTimeout(() => initPowermailForms(), 100);
  window.addEventListener('load', () => initPowermailForms(), { once: true });

  document.addEventListener('click', event => {
    const trigger = event.target.closest('[data-powermail-morestep-show]');
    if (!trigger) return;

    const form = trigger.closest('form');
    if (form && trigger.hasAttribute('data-powermail-morestep-validate')) {
      const fieldsets = getPowermailFieldsets(form);
      const activeFieldset = fieldsets[getVisiblePowermailIndex(fieldsets)];
      form.dataset.powermailA11yValidated = 'true';
      form.dataset.powermailA11yValidateScope = activeFieldset?.id || '';
    }

    window.requestAnimationFrame(() => {
      if (!form?.classList?.contains('powermail_morestep')) return;

      // Powermail's own MoreStepForm handler has already validated the
      // step (data-powermail-morestep-validate) and switched the visible
      // fieldset by now. Re-validating here would hit the NEWLY shown
      // step's untouched fields and pin the form to it via the error
      // snap — only mirror the tab state for whatever step powermail
      // decided to show. The error snap stays load-time-only, for
      // server-rendered submits that come back with errors.
      const fieldsets = getPowermailFieldsets(form);
      const activeIndex = getVisiblePowermailIndex(fieldsets);

      form.querySelectorAll('[data-powermail-morestep-current]').forEach(button => {
        setPowermailStepState(button, Number(button.dataset.powermailMorestepCurrent) === activeIndex);
      });

      window.setTimeout(() => {
        syncPowermailA11y(form, {
          focusFirstError: trigger.hasAttribute('data-powermail-morestep-validate'),
        });
      }, 0);
    });
  });

  document.addEventListener('invalid', event => {
    const form = event.target?.closest?.('form');
    if (!form) return;
    if (!form.querySelector('.powermail_fieldset, [class*="powermail_fieldwrap_"]')) return;

    event.preventDefault();
    form.dataset.powermailA11yValidated = 'true';
    form.dataset.powermailA11ySubmitted = 'true';
    form.dataset.powermailA11yValidateScope = 'all';
    window.setTimeout(() => syncPowermailA11y(form, { focusFirstError: true }), 0);
  }, true);

  document.addEventListener('submit', event => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (!form.querySelector('.powermail_fieldset, [class*="powermail_fieldwrap_"]')) return;

    form.dataset.powermailA11yValidated = 'true';
    form.dataset.powermailA11ySubmitted = 'true';
    form.dataset.powermailA11yValidateScope = 'all';
    const invalidFields = syncPowermailA11y(form);
    if (invalidFields.length === 0) return;

    event.preventDefault();
    window.setTimeout(() => {
      const refreshedInvalidFields = syncPowermailA11y(form);
      focusPowermailFirstInvalidControl(
        refreshedInvalidFields.length > 0 ? refreshedInvalidFields : invalidFields,
        { behavior: 'smooth' },
      );
    }, 0);
  }, true);

  ['input', 'change'].forEach(eventName => {
    document.addEventListener(eventName, event => {
      const form = event.target?.closest?.('form');
      if (!form || !form.querySelector('.powermail_fieldset, [class*="powermail_fieldwrap_"]')) return;

      window.setTimeout(() => syncPowermailA11y(form), 0);
    }, true);
  });

  if (document.body) {
    const powermailObserver = new MutationObserver(records => {
      const addedPowermailMarkup = records.some(record => Array.from(record.addedNodes).some(node => (
        node.nodeType === Node.ELEMENT_NODE
        && (
          node.matches?.('form, .powermail_fieldset, [class*="powermail_fieldwrap_"]')
          || node.querySelector?.('form, .powermail_fieldset, [class*="powermail_fieldwrap_"]')
        )
      )));

      if (addedPowermailMarkup) {
        window.setTimeout(() => initPowermailForms(), 0);
      }
    });

    powermailObserver.observe(document.body, { childList: true, subtree: true });
  }

  /* ------------------------------------------------------------------ */
  /*  12. Native carousel scroll controls                               */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-scroll-controls]').forEach(controls => {
    const track = document.getElementById(controls.dataset.dScrollControls);
    const previous = controls.querySelector('[data-d-scroll-previous]');
    const next = controls.querySelector('[data-d-scroll-next]');
    if (!track || !previous || !next) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const direction = () => getComputedStyle(track).direction === 'rtl' ? -1 : 1;
    const position = () => Math.abs(track.scrollLeft);
    const limit = () => Math.max(0, track.scrollWidth - track.clientWidth);
    const scrollTo = offset => track.scrollTo({
      left: direction() * Math.max(0, Math.min(limit(), offset)),
      behavior: motion.matches ? 'instant' : 'smooth',
    });
    const step = amount => {
      const first = track.firstElementChild;
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      scrollTo(position() + amount * ((first?.getBoundingClientRect().width || track.clientWidth) + gap));
    };

    let ticking = false;
    const sync = () => {
      ticking = false;
      const overflow = limit() > 1;
      if (!overflow && controls.contains(document.activeElement)) {
        track.tabIndex = -1;
        track.focus({ preventScroll: true });
      }
      controls.hidden = !overflow;
      controls.classList.toggle('hidden', !overflow);
      // Keep rescued focus stable when resizing removes the scroll overflow.
      // A negative tabindex leaves the static collection out of the Tab order.
      track.tabIndex = overflow ? 0 : -1;
      previous.disabled = position() <= 1;
      next.disabled = position() >= limit() - 1;
    };

    const requestSync = () => {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(sync);
    };

    previous.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));
    track.addEventListener('keydown', event => {
      // Preserve the keys used by links and gallery buttons within the track.
      if (event.target !== track) return;
      if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
        event.preventDefault();
        step((event.key === 'ArrowRight' ? 1 : -1) * direction());
      } else if (event.key === 'Home' || event.key === 'End') {
        event.preventDefault();
        scrollTo(event.key === 'Home' ? 0 : limit());
      }
    });
    track.addEventListener('scroll', requestSync, { passive: true });
    window.addEventListener('resize', requestSync, { passive: true });
    if ('ResizeObserver' in window) {
      const observer = new ResizeObserver(requestSync);
      observer.observe(track);
      Array.from(track.children).forEach(child => observer.observe(child));
    }
    sync();
  });

  /* ------------------------------------------------------------------ */
  /*  13. Reading progress                                               */
  /* ------------------------------------------------------------------ */
  document.querySelectorAll('[data-d-reading-progress]').forEach(root => {
    const scope = root.closest('.desiderio-editorial-template') || root.closest('article') || document;
    const selector = root.dataset.dReadingProgressTarget || '[itemprop="articleBody"]';
    const target = scope.querySelector(selector);
    const bar = root.querySelector('[role="progressbar"]');
    const indicator = bar?.querySelector('[data-slot="progress-indicator"]');
    if (!target || !bar || !indicator) return;

    // The generated Progress atom ships without an accessible name; give the
    // progressbar one so assistive tech announces what the value tracks.
    if (!bar.hasAttribute('aria-label')) {
      bar.setAttribute('aria-label', root.dataset.dReadingProgressLabel || 'Reading progress');
    }

    // Respect reduced-motion: drop the indicator's easing so the bar snaps to
    // the scroll position instead of animating toward it.
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const applyMotionPreference = () => {
      indicator.style.transitionDuration = reduceMotion.matches ? '0s' : '';
    };
    applyMotionPreference();
    reduceMotion.addEventListener?.('change', applyMotionPreference);

    let ticking = false;
    const measure = () => {
      ticking = false;
      const viewport = window.innerHeight || document.documentElement.clientHeight;
      const rect = target.getBoundingClientRect();
      const scrollable = rect.height - viewport;
      let ratio;
      if (scrollable <= 0) {
        // Body fits within the viewport: complete once its end is on screen.
        ratio = rect.bottom <= viewport ? 1 : 0;
      } else {
        ratio = -rect.top / scrollable;
      }
      const percent = Math.min(Math.max(ratio, 0), 1) * 100;
      indicator.style.transform = `translateX(-${100 - percent}%)`;
      bar.setAttribute('aria-valuenow', String(Math.round(percent)));
    };

    // Coalesce scroll/resize bursts into one layout read per frame.
    const requestMeasure = () => {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(measure);
    };

    measure();
    window.addEventListener('scroll', requestMeasure, { passive: true });
    window.addEventListener('resize', requestMeasure, { passive: true });
  });

  /* ------------------------------------------------------------------ */
  /*  14. Lightbox (one shared <dialog>, created on demand)              */
  /* ------------------------------------------------------------------ */
  let lightbox = null;
  let lightboxTrigger = null;

  const ensureLightbox = () => {
    if (lightbox) return lightbox;

    const dialog = document.createElement('dialog');
    dialog.className = 'd-lightbox-dialog';

    const img = document.createElement('img');
    img.className = 'd-lightbox-dialog__img';
    img.decoding = 'async';

    const closeButton = document.createElement('button');
    closeButton.type = 'button';
    closeButton.className = 'd-lightbox-dialog__close';
    closeButton.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

    const closeLabel = document.createElement('span');
    closeLabel.className = 'sr-only';
    closeButton.append(closeLabel);

    closeButton.addEventListener('click', () => dialog.close());
    // Backdrop click: the dialog element itself is only hit outside content.
    dialog.addEventListener('click', e => {
      if (e.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => {
      img.removeAttribute('src');
      lightboxTrigger?.focus();
      lightboxTrigger = null;
    });

    dialog.append(img, closeButton);
    document.body.append(dialog);

    lightbox = { dialog, img, closeLabel };
    return lightbox;
  };

  document.addEventListener('click', e => {
    const trigger = e.target.closest('[data-d-lightbox]');
    if (!trigger) return;

    const innerImg = trigger.querySelector('img');
    const src = trigger.dataset.dLightboxSrc || innerImg?.currentSrc || innerImg?.src;
    if (!src) return;

    const { dialog, img, closeLabel } = ensureLightbox();
    img.src = src;
    img.alt = innerImg?.alt || '';
    closeLabel.textContent = trigger.dataset.dLightboxClose || 'Close';

    lightboxTrigger = trigger;
    dialog.showModal();
  });

  /* ------------------------------------------------------------------ */
  /*  15. Double-submit guard for POST forms                             */
  /* ------------------------------------------------------------------ */
  const submitButtonsOf = form =>
    form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]');

  document.addEventListener('submit', event => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if ((form.method || '').toLowerCase() !== 'post') return;
    if (event.defaultPrevented) return;

    // Inside the TYPO3 visual editor canvas a native form POST is rejected
    // by its persistence middleware (it only accepts its own JSON saves)
    // and the exception page replaces the editing canvas — and a real
    // submission mid-edit would send mails and discard unsaved changes.
    if (document.querySelector('ve-editable-rich-text, ve-editable-text, img[data-veedit]')) {
      event.preventDefault();
      console.info('[desiderio] form submission blocked inside the visual editor');
      return;
    }

    if (form.dataset.dSubmitting === 'true') {
      event.preventDefault();
      return;
    }
    form.dataset.dSubmitting = 'true';

    // Disable after the browser has serialized the form data for this
    // submission — disabling synchronously would drop the trigger button's
    // name/value pair from the payload.
    window.setTimeout(() => {
      submitButtonsOf(form).forEach(button => {
        button.disabled = true;
        button.setAttribute('aria-disabled', 'true');
      });
    }, 0);
  });

  // bfcache restore (back button) revives the page with the guard still
  // armed — reset it so the form can be submitted again.
  window.addEventListener('pageshow', event => {
    if (!event.persisted) return;
    document.querySelectorAll('form[data-d-submitting="true"]').forEach(form => {
      delete form.dataset.dSubmitting;
      submitButtonsOf(form).forEach(button => {
        button.disabled = false;
        button.removeAttribute('aria-disabled');
      });
    });
  });

  /* ------------------------------------------------------------------ */
  /*  16. Balanced card grids: a lone last card moves to the middle      */
  /* ------------------------------------------------------------------ */
  // Four cards in three columns, or three in the two columns a tablet
  // shows, leave one card alone at the start of the last row. Which widths
  // collapse a grid to how many columns is each element's own business
  // (base classes, modifiers, their own breakpoints), so this reads the
  // column count the browser actually laid out instead of keeping a list.
  // Only below a centred heading: beside a heading at the left edge, or
  // without one (the lists of extensions), the row reads from the start.
  // It only marks the grid (data-d-lone) and hands over one track's width;
  // 22-modern-base.css centres the card. Without JavaScript the card simply
  // stays where the grid put it.
  // Candidates by name (element grids, the Layout Grid component, innesto's
  // blocks); whether one is a card grid is decided below by its children.
  const loneGridSelector = '.desiderio-section :is([class*="__grid"], [class*="__items"], [class*="__list"], [class*="__steps"], .grid, [class^="innesto-"])';
  const loneGridSkip = '.desiderio-section:is([class*="footer"], [class*="navbar"], .mega-menu, .feature-bento)';
  // Option lists in a form (radio and checkbox groups) keep their reading
  // order: a centred last option reads like a control of its own.
  const loneGrids = [...document.querySelectorAll(loneGridSelector)].filter(grid => !grid.closest(loneGridSkip) && !grid.closest('form'));

  const hasCentredHeading = grid => {
    const heading = [...(grid.closest('section, .desiderio-section')?.querySelectorAll('h1, h2, h3') ?? [])]
      .find(candidate => !grid.contains(candidate));
    return heading !== undefined && getComputedStyle(heading).textAlign === 'center';
  };

  const balanceGrid = grid => {
    const style = getComputedStyle(grid);
    const items = [...grid.children].filter(item => getComputedStyle(item).display !== 'none');
    const columns = style.display === 'grid' ? style.gridTemplateColumns.split(' ').filter(Boolean).length : 0;
    // A card grid: at least two columns, more cards than columns, one of
    // them alone in the last row, all children the same kind of element
    // (same tag and same first class: an icon, a title and a text are the
    // parts of one card, not three cards), and none placed or spanned by
    // the element itself (bento layouts).
    const placed = items.slice(0, -1).some(item => {
      const itemStyle = getComputedStyle(item);
      return itemStyle.gridColumnStart !== 'auto' || itemStyle.gridColumnEnd !== 'auto';
    });
    const lone = columns > 1
      && items.length > columns
      && items.length % columns === 1
      && items.every(item => item.tagName === items[0].tagName && item.classList[0] === items[0].classList[0])
      && !placed
      && hasCentredHeading(grid);
    if (lone) {
      grid.style.setProperty('--d-lone-width', `${items[0].getBoundingClientRect().width}px`);
      grid.dataset.dLone = '';
    } else if ('dLone' in grid.dataset) {
      delete grid.dataset.dLone;
      grid.style.removeProperty('--d-lone-width');
    }
  };

  if (loneGrids.length) {
    loneGrids.forEach(balanceGrid);
    if ('ResizeObserver' in window) {
      // One layout read per frame, however many grids resize together.
      const pending = new Set();
      let frame = 0;
      const flush = () => {
        frame = 0;
        pending.forEach(balanceGrid);
        pending.clear();
      };
      const schedule = grid => {
        pending.add(grid);
        frame ||= requestAnimationFrame(flush);
      };
      const resizeObserver = new ResizeObserver(entries => entries.forEach(entry => schedule(entry.target)));
      // Cards added or removed in the visual editor change the count
      // without changing the grid's size.
      const mutationObserver = new MutationObserver(records => records.forEach(record => schedule(record.target)));
      loneGrids.forEach(grid => {
        resizeObserver.observe(grid);
        mutationObserver.observe(grid, { childList: true });
      });
    }
  }
  /* ------------------------------------------------------------------ */
  /*  17. Copy a link                                                    */
  /* ------------------------------------------------------------------ */
  // A button with data-d-copy-link writes that URL (or the page's own) to
  // the clipboard. It ships hidden and only appears where the clipboard can
  // be written (a secure context). After a copy the button shows its
  // [data-d-copy-done] label for two seconds (data-copied, 23-blog.css) and
  // a polite status region tells screen readers.
  if (navigator.clipboard && window.isSecureContext) {
    document.querySelectorAll('[data-d-copy-link]').forEach(button => {
      button.hidden = false;
      const status = document.createElement('span');
      status.className = 'sr-only';
      status.setAttribute('role', 'status');
      button.after(status);
      let timer = 0;
      button.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(button.dataset.dCopyLink || window.location.href);
        } catch {
          return;
        }
        button.dataset.copied = '';
        status.textContent = button.querySelector('[data-d-copy-done]')?.textContent.trim() ?? '';
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
          delete button.dataset.copied;
          status.textContent = '';
        }, 2000);
      });
    });
  }

  /* ------------------------------------------------------------------ */
  /*  18. Videos that play by themselves                                 */
  /* ------------------------------------------------------------------ */
  // A <video data-d-autoplay> (its file reference has "autoplay" set) plays
  // while a third of it is on screen and pauses when it leaves. It never
  // starts for visitors who ask for reduced motion, and once someone pauses
  // it with its controls it stays paused. Without JavaScript the poster and
  // the controls remain.
  //
  // Sound: browsers allow a video to start by itself with sound only once
  // the visitor has clicked or typed on the page. Then the film starts with
  // sound and plays once; otherwise it plays muted in a loop and shows its
  // "Turn sound on" button, which unmutes and starts it again from the top.
  // Pressing play in the controls is a click too, so that plays with sound.
  const autoplayVideos = document.querySelectorAll('video[data-d-autoplay]');
  if (autoplayVideos.length > 0 && 'IntersectionObserver' in window) {
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
    const soundButton = video => video.parentElement?.querySelector('[data-d-video-sound]') ?? null;
    const withSound = video => {
      video.dataset.dSound = '';
      video.muted = false;
      video.loop = false;
      const button = soundButton(video);
      if (button) button.hidden = true;
    };
    const mutedLoop = video => {
      video.muted = true;
      video.loop = true;
      const button = soundButton(video);
      if (button) button.hidden = false;
    };
    const start = video => {
      video.dataset.dAuto = '';
      if ('dSound' in video.dataset || navigator.userActivation?.hasBeenActive) {
        withSound(video);
        video.play().catch(() => {
          mutedLoop(video);
          video.dataset.dAuto = '';
          video.play().catch(() => {});
        });
      } else {
        mutedLoop(video);
        video.play().catch(() => {});
      }
    };
    const pauseQuietly = video => {
      if (!video.paused) {
        video.dataset.dAutoPause = '';
        video.pause();
      }
    };
    const observer = new IntersectionObserver(entries => {
      entries.forEach(({ target: video, isIntersecting }) => {
        if (!isIntersecting) {
          pauseQuietly(video);
        } else if (!calm.matches && !('dHeld' in video.dataset)) {
          start(video);
        }
      });
    }, { threshold: 0.35 });
    autoplayVideos.forEach(video => {
      video.addEventListener('pause', () => {
        if ('dAutoPause' in video.dataset) {
          delete video.dataset.dAutoPause;
        } else {
          video.dataset.dHeld = '';
        }
      });
      video.addEventListener('play', () => {
        delete video.dataset.dHeld;
        if ('dAuto' in video.dataset) {
          delete video.dataset.dAuto;
        } else {
          withSound(video);
        }
      });
      video.addEventListener('volumechange', () => {
        if (!video.muted) withSound(video);
      });
      soundButton(video)?.addEventListener('click', () => {
        withSound(video);
        video.currentTime = 0;
        delete video.dataset.dHeld;
        video.play().catch(() => {});
      });
      observer.observe(video);
    });
    calm.addEventListener('change', () => {
      if (calm.matches) {
        autoplayVideos.forEach(pauseQuietly);
      }
    });
  }
  // A code block wider than its column scrolls sideways, and keyboard users
  // can scroll it only when it takes focus (WCAG 2.1.1; axe
  // scrollable-region-focusable on 16 blog posts, found by a crawl of the showcase on 2026-12-05).
  // Prism does this for highlighted blocks; a plain <pre> from the rich-text
  // editor gets it here, and only while it overflows.
  const preFocus = () => {
    document.querySelectorAll('pre').forEach(pre => {
      const ours = 'dScrollFocus' in pre.dataset;
      if (!ours && pre.hasAttribute('tabindex')) {
        return;
      }
      if (pre.scrollWidth > pre.clientWidth + 1) {
        pre.setAttribute('tabindex', '0');
        pre.dataset.dScrollFocus = '';
      } else if (ours) {
        pre.removeAttribute('tabindex');
        delete pre.dataset.dScrollFocus;
      }
    });
  };
  preFocus();
  let preFocusFrame = 0;
  window.addEventListener('resize', () => {
    cancelAnimationFrame(preFocusFrame);
    preFocusFrame = requestAnimationFrame(preFocus);
  }, { passive: true });

  // Keyboard focus that moves into an embedded frame (a map, a demo) leaves
  // this document, so the <iframe> matches neither :focus-visible nor
  // :focus-within and showed no ring (found in a keyboard walk through the styleguide). While the frame
  // holds the focus (it is then this document's activeElement) it carries
  // data-d-frame-focus, which 20-molecules.css rings like every other control.
  const frameFocus = () => {
    document.querySelectorAll('iframe[data-d-frame-focus]').forEach(frame => {
      if (frame !== document.activeElement) {
        delete frame.dataset.dFrameFocus;
      }
    });
    const active = document.activeElement;
    if (active instanceof HTMLIFrameElement) {
      active.dataset.dFrameFocus = '';
    }
  };
  const laterFrameFocus = () => setTimeout(frameFocus, 0);
  window.addEventListener('blur', laterFrameFocus);
  window.addEventListener('focus', frameFocus);
  document.addEventListener('focusin', frameFocus);
  document.addEventListener('focusout', laterFrameFocus);

  // Rich text tables and the shared Table molecule scroll inside their frame
  // on narrow screens (28-richtext-defaults.css, data-slot=table-container),
  // but that markup carries no tabindex, so keyboard users could not reach
  // the hidden columns (WCAG 2.1.1, axe scrollable-region-focusable, found on
  // /desiderio/content-elements/rte-combinations/ and /de/desiderio/content-elements/features-benefits/
  // at 320 px). While a frame actually scrolls it becomes a tab stop and gets
  // the shared [data-d-scroll-region] ring; a frame that fits again leaves
  // the tab order. Frames that hold a link or control already receive focus,
  // and frames whose wrapper owns the scrolling (overflow visible) stay
  // untouched.
  //
  // Chart plots carry tabindex="0" and data-d-scroll-region in their
  // template, so they are reachable without script. Here they leave the tab
  // order while the plot fits its card (a wide screen has nothing to scroll,
  // and nine silent tab stops on a dashboard page help nobody) and return to
  // it as soon as the plot scrolls.
  const scrollFrames = document.querySelectorAll(
    ':where(.d-richtext, .ce-bodytext) :is(figure.table, table:not(figure.table > table)), [data-slot="table-container"], [data-d-scroll-region]'
  );
  if (scrollFrames.length > 0) {
    const focusableInside = 'a[href], button, input, select, textarea, summary, [tabindex]:not([tabindex="-1"])';
    const authoredFrames = new WeakSet(document.querySelectorAll('[data-d-scroll-region]'));
    const syncScrollFrame = frame => {
      const authored = authoredFrames.has(frame);
      if (!authored && frame.querySelector(focusableInside)) {
        return;
      }
      const overflowX = getComputedStyle(frame).overflowX;
      const scrolls = (overflowX === 'auto' || overflowX === 'scroll') && frame.scrollWidth > frame.clientWidth + 1;
      if (authored || frame.dataset.dScrollRegion === 'auto') {
        if (scrolls) {
          frame.setAttribute('tabindex', '0');
        } else if (document.activeElement === frame) {
          // Removing tabindex here would blur the focused chart or table.
          // Keep the current position without an extra stop on the next pass.
          frame.setAttribute('tabindex', '-1');
        } else {
          frame.removeAttribute('tabindex');
          if (!authored) delete frame.dataset.dScrollRegion;
        }
        return;
      }
      if (scrolls && !frame.hasAttribute('tabindex')) {
        frame.setAttribute('tabindex', '0');
        frame.dataset.dScrollRegion = 'auto';
      }
    };
    if ('ResizeObserver' in window) {
      const frameObserver = new ResizeObserver(entries => entries.forEach(entry => syncScrollFrame(entry.target)));
      scrollFrames.forEach(frame => frameObserver.observe(frame));
    } else {
      scrollFrames.forEach(syncScrollFrame);
    }
    // Web fonts change the content width without resizing the frame.
    document.fonts?.ready.then(() => scrollFrames.forEach(syncScrollFrame));
  }
});
