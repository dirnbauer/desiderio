..  include:: /Includes.rst.txt

..  _developer-build:

=======================
Local setup and builds
=======================

..  _developer-build-ddev:

DDEV environment
================

DDEV provides the supported PHP 8.4 and Node.js 24 environment. Start the local
TYPO3 application, install dependencies and build both the package assets and
the application manifest:

..  code-block:: bash

    ddev start
    ddev exec composer install
    ddev exec npm ci
    ddev exec npm run build
    ddev exec Build/CiApp/bootstrap.sh
    ddev exec -d /var/www/html/Build/CiApp npm ci
    ddev exec -d /var/www/html/Build/CiApp npm run build
    ddev launch

The disposable SQLite application lives in :file:`Build/CiApp`. Its bootstrap
seeds the element library and picks up the DDEV site URL automatically; its
Vite build clears TYPO3 caches so repeated builds keep asset URLs valid.

With PHP 8.4 or 8.5 and Node.js installed directly, the same commands run
without ``ddev exec``.
Set ``DESIDERIO_RUN_ON_HOST=1`` when running ``Build/Scripts/runTests.sh``
natively in an isolated checkout whose DDEV project name is already in use.

..  _developer-build-assets:

One build command
=================

``npm run build`` runs every generator in dependency order:

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   - Step
        - Output
    *   - ``build:presets``
        - :file:`Resources/Public/Css/shadcn-theme.css` (token blocks of all
          presets, from :file:`Build/Scripts/generate-shadcn-presets.php`).
    *   - ``build:preset-overview``
        - :file:`Resources/Public/Css/preset-samples.css` and the generated
          ``Partials/Pages/PresetOverview.fluid.html``.
    *   - ``build:css``
        - :file:`Resources/Public/Css/desiderio-tailwind.css` (Tailwind v4 over
          the ``@source`` list).
    *   - ``build:desiderio-css``
        - :file:`Resources/Public/Css/desiderio.css` — the partials of
          :file:`Resources/Private/Css/desiderio/` concatenated in
          :file:`manifest.txt` order and minified.
    *   - ``build:prism`` / ``build:hljs``
        - the two lightweight syntax highlighters.
    *   - ``build:iconfonts``
        - :file:`Resources/Public/IconFonts/` (see
          :ref:`configuration-icon-fonts`).

``Build/Scripts/check-generated-assets.sh`` runs that build and fails when the
working tree differs, which is exactly the "someone edited a template but did
not rebuild" case. The same script backs the ``assets`` suite of
:file:`Build/Scripts/runTests.sh`, the ``pre-commit`` hook and the CI job.

HugeIcons font updates
----------------------

``build:iconfonts`` also builds the HugeIcons fonts from the MIT-licensed
``@hugeicons/core-free-icons`` data. Python 3 with venv support is required;
the script installs the exact tools in :file:`Build/hugeicons/requirements.txt`
into a local :file:`var/picosvg-venv` directory. Nothing is installed globally.

:file:`Build/hugeicons/codepoints.json` records the published glyph order for
each font. Keep it append-only: new names fill the remaining BMP private-use
slots, then continue in another family. Each family holds at most 6,399 glyphs.
The public ``hgi hgi-<name>`` classes select the correct family automatically.
Do not renumber, reorder or reuse an existing slot.

When upstream removes a name, preserve its previous MIT artwork in
:file:`Build/hugeicons/legacy-icons.json`, including its provenance. The build
fails if a published name has no artwork. Upstream changes to existing artwork
are kept; preserving a mapping does not freeze the icon's appearance.

The build checks every generated WOFF2 cmap for complete, nonempty glyphs before
copying fonts to :file:`Resources/Public`. The outlining cache includes the
source artwork, outlining helper and pinned tools; deleting :file:`var/hugeicons-font` forces a
clean rebuild. Run ``Build/Scripts/runTests.sh -s iconfonts`` for the mapping
regressions and the ``assets`` suite for generation/reproducibility checks.
The outlining step sorts closed contours within each filled path, preserving
coordinates, winding and path-element paint order. This makes macOS and Linux
cold builds byte-identical despite native Skia contour-order differences.
The licensed published font in :file:`Build/hugeicons/published-4.2.0.woff2`
then preserves the original ordered glyph data only when all oriented contours,
point flags, metrics, bounds and empty instructions match exactly. Changed
upstream artwork keeps its new geometry. Aliases split when needed so preserving
an old glyph cannot change a new or updated character. Reference and public
mapping checksums are recorded in :file:`Build/hugeicons/published-4.2.0.json`.
This also preserves Linux raster output, which can depend on contour order.
The ``all`` suite includes mapping regressions; the ``assets`` suite runs the
Python contour regressions after provisioning the pinned outlining runtime.

With Playwright Chromium installed, ``npm run test:iconfonts:browser`` checks
every CSS mapping and actual font table, and compares representative glyphs
against a small licensed subset of the published font.

..  _developer-build-css-layers:

CSS cascade layers
==================

The Tailwind v4 entry point :file:`Resources/Private/Tailwind/desiderio.css`
uses native CSS cascade layers: ``@import "tailwindcss"`` declares the order
``theme, base, components, utilities`` as real ``@layer`` rules in the browser.

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   - Bucket
        - Contents and rules
    *   - ``@layer base``
        - Element defaults only: global border/outline colors, ``html`` font
          stack, ``body`` background and foreground tokens.
    *   - ``@layer components``
        - Shared component classes such as ``.frame``, ``.ce-frame`` and
          ``.desiderio-section``. Utility classes always win against this layer
          because ``utilities`` comes later — that is intentional and lets
          content elements override component defaults per instance.
    *   - ``@utility``
        - Custom utilities (``d-control-h``, ``d-control-text``,
          ``d-control-px``) and the extension of Tailwind's own ``container``
          (centred, ``1rem`` gutters, ``1.5rem`` from 640px), the way
          shadcn/ui's site extends it. Never write ``@layer utilities { … }``
          in Tailwind v4; ``@utility`` is the replacement and makes the class
          variant-aware.
    *   - Unlayered CSS
        - The per-feature stylesheets in
          :file:`Resources/Private/Css/desiderio/` deliberately use **no**
          ``@layer`` at all.

The unlayered files are a feature, not an omission: under native cascade
layers, unlayered CSS always beats layered CSS regardless of specificity. That
is what lets the feature stylesheets reliably override Tailwind utilities
without specificity hacks or ``!important``. Do not wrap them in
``@layer components`` — utility classes would suddenly win against them.

One exception: a class with the name of a Tailwind utility. Unlayered, it
beats every utility on the same element, so ``grid gap-2`` rendered a
``1.5rem`` gap, and ``sr-only md:not-sr-only`` would never show. Such a rule sits
in ``@layer components`` inside its unlayered file (``.grid`` and ``.sr-only``
do), or does not exist: Desiderio defines no ``.container`` and no ``.table``.
Layout code uses ``<d:layout.container>`` or the ``container`` utility, and
tables use shadcn/ui's Table (``<d:molecule.table>``, ``tableHeader``,
``tableRow``, ``tableCell``). :file:`Tests/Unit/ShadcnThemeTest.php` checks
the built stylesheet for both names.

The first four manifest entries (``components-01-base.css`` …
``components-04-layout.css``) are the former
:file:`Resources/Public/Css/components.css`. They come first so the feature
partials that were written to override them still do.

When adding styles, pick the bucket by intent: element default →
``@layer base``; reusable, utility-overridable class → ``@layer components``;
new variant-aware utility → ``@utility``; feature or preset styling that must
win over Tailwind → an unlayered file in
:file:`Resources/Private/Css/desiderio/`.

..  _developer-build-hooks:

Git hooks
=========

The repository ships its hooks under :file:`Build/Hooks/`, so the staleness
guard travels with the checkout. Enable them once per clone:

..  code-block:: bash

    Build/Scripts/setup-hooks.sh

The script points git at the committed hooks (``core.hooksPath =
Build/Hooks``) and is safe to re-run. Because ``core.hooksPath`` *replaces*
:file:`.git/hooks/`, the Git LFS hooks live there too — ``pre-push``,
``post-checkout``, ``post-commit`` and ``post-merge`` are thin ``git lfs``
shims. The only project-specific hook is ``pre-commit``, which rebuilds the
generated assets for commits that touch :file:`Classes/`,
:file:`Configuration/`, :file:`ContentBlocks/`, :file:`Resources/` or the npm
manifests.

..  _developer-build-tests:

Running the checks
==================

..  code-block:: bash
    :caption: Everything

    ddev exec Build/Scripts/runTests.sh

..  code-block:: bash
    :caption: One suite (positional or -s)

    ddev exec Build/Scripts/runTests.sh -s phpstan
    ddev exec Build/Scripts/runTests.sh unit
    ddev exec Build/Scripts/runTests.sh -s functional
    ddev exec Build/Scripts/runTests.sh -s optional
    ddev exec Build/Scripts/runTests.sh -s audit
    ddev exec Build/Scripts/runTests.sh -s assets
    ddev exec Build/Scripts/runTests.sh -p 8.5 -s functional

Directly with the tools:

..  code-block:: bash

    vendor/bin/phpstan analyse
    vendor/bin/phpunit -c Build/phpunit/UnitTests.xml
    Build/Scripts/runFunctionalTests.sh
    vendor/bin/php-cs-fixer fix --dry-run --diff
    vendor/bin/rector process --dry-run

CI covers PHP 8.4 and 8.5 on TYPO3 14.3.6 or newer: composer validity and
security audit, PHPStan level 8, unit and functional tests, and the generated
assets check. The `browser QA workflow
<https://github.com/dirnbauer/desiderio/blob/main/.github/workflows/browser-qa.yml>`__
additionally checks the seeded previews at three widths in light and dark mode.

The ``optional`` suite creates a temporary standalone Composer installation.
It checks that the address and job location cache tests skip cleanly without
their extensions. It then installs both extensions and requires the tests
to run on SQLite. The suite leaves the local dependencies and lock file
untouched. It runs in the default local suite and as an independent CI job.
