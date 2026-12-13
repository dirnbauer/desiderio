/**
 * Applies the visitor's stored theme before the first paint, so someone who
 * chose dark never sees a light flash. Loaded in the head (priority asset);
 * desiderio.js takes over theme switching once the page is ready.
 */
(function () {
  'use strict';

  // Reserve the enhanced layout only until deferred scripts can run. If a
  // bundle fails, the wrapping navigation is still usable after parsing.
  if (document.readyState === 'loading') {
    document.documentElement.setAttribute('data-d-booting', '');
    document.addEventListener('DOMContentLoaded', function () {
      document.documentElement.removeAttribute('data-d-booting');
    }, { once: true });
  }

  try {
    var choice = window.localStorage.getItem('d-theme');
    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (choice === 'dark' || (choice === 'system' && prefersDark)) {
      document.documentElement.classList.add('dark');
    }
  } catch (e) {
    // Storage refused: the site's default theme applies a moment later.
  }
})();
