..  include:: /Includes.rst.txt

..  _configuration:

=============
Configuration
=============

Desiderio is configured through TYPO3 v14 site settings and optional site
sets. Edit the values in :guilabel:`Site Management > Settings`.

..  toctree::
    :maxdepth: 1

    PageTemplates
    Extensions
    Languages
    Glossary
    Jobs
    Members
    Downloads
    Events
    Addresses
    IconFonts
    VisualEditor
    RichTextEditor

..  _configuration-site-settings:

Core site settings
==================

..  list-table::
    :header-rows: 1
    :widths: 36 24 40

    *   - Setting
        - Default
        - Purpose
    *   - ``desiderio.shadcn.preset``
        - ``b6G5977cw``
        - Runtime token preset. Supports five ui.shadcn.com/create presets, ten
          house presets, and ``custom``.
    *   - ``desiderio.shadcn.style``
        - ``radix-lyra``
        - Source style metadata from the create page on ui.shadcn.com.
    *   - ``desiderio.shadcn.iconLibrary``
        - ``tabler``
        - Runtime icon library. Existing records keep semantic icon keys.
    *   - ``desiderio.shadcn.menuColor``
        - ``preset``
        - Menu colour of the create page on ui.shadcn.com: ``default``,
          ``inverted``, ``default-translucent`` or ``inverted-translucent``.
          ``preset`` follows the active theme. See :ref:`configuration-menus`.
    *   - ``desiderio.shadcn.menuAccent``
        - ``preset``
        - Menu accent of the create page: ``subtle`` or ``bold``; ``preset``
          as above.
    *   - ``desiderio.layout.density``
        - ``comfortable``
        - ``compact``, ``comfortable``, or ``spacious``.
    *   - ``desiderio.layout.container``
        - ``wide``
        - ``narrow``, ``wide``, or ``full``.
    *   - ``desiderio.layout.sectionSeam``
        - ``notch``
        - ``notch`` (hairline with a capsule in the theme's chart colours),
          ``dots`` (three dots in the chart colours, no line), ``line``
          (hairline only) or ``none``. Only between two sections on the page
          background; panels, coloured frames and sections with their own
          surface (a coloured call to action, a banner, a hero on a photo)
          never get one.
    *   - ``desiderio.layout.radius``
        - ``preset``
        - ``preset``, ``none``, ``sm``, ``md``, ``lg``, or ``full``.
    *   - ``desiderio.typography.fontSans``
        - ``preset``
        - ``preset``, ``inter``, ``geist``, ``nunito``, ``mono``, ``system`` or ``serif``.
    *   - ``desiderio.typography.fontHeading``
        - ``preset``
        - ``preset``, ``inherit`` (body font), ``inter``, ``geist``, ``nunito``, ``mono`` or ``serif``.
    *   - ``desiderio.layout.controls``
        - ``preset``
        - ``preset``, ``compact``, ``regular`` or ``large``.
    *   - ``desiderio.layout.focusRing``
        - ``preset``
        - ``preset``, ``thin`` (1 px), ``medium`` (2 px) or ``thick`` (3 px).
    *   - ``desiderio.layout.elevation``
        - ``preset``
        - Surface shadow. Choose ``preset``, ``none``, ``sm``, ``md`` or ``lg``.
    *   - ``desiderio.theme.editor``
        - ``false``
        - Enables the personal theme editor. See :ref:`configuration-theme-editor`.
    *   - ``desiderio.theme.darkModeDefault``
        - ``system``
        - ``light``, ``dark``, or ``system``.
    *   - ``desiderio.theme.darkModeToggle``
        - ``true``
        - Renders the header colour-scheme toggle.
    *   - ``desiderio.header.style``
        - ``glass``
        - ``glass`` (sticky, blurred), ``sticky`` (sticky, opaque),
          ``solid`` (static, opaque) or ``transparent`` (overlays the
          opening section).
    *   - ``desiderio.header.fixedPosition``
        - ``false``
        - Keeps the header pinned while scrolling.
    *   - ``desiderio.footer.style``
        - ``columns``
        - ``columns``, ``centered``, ``minimal``, or ``mega``.
    *   - ``desiderio.footer.trademarkNotice``
        - ``false``
        - One line of small print under the footer: TYPO3 is a registered
          trademark of the TYPO3 Association, and the site is independent of
          the TYPO3 Association and TYPO3 GmbH. Words only, no logo. The text
          is the translation label ``footer.trademarkNotice``.
    *   - ``desiderio.styleguide.enabled``
        - ``false``
        - Enables the styleguide page template.

The base TypoScript renders these values as ``data-*`` attributes on the
``<body>`` element. CSS in ``Resources/Public/Css/shadcn-theme.css`` uses
those attributes to apply the active preset.

..  _configuration-menus:

Menus
=====

The main menu shows three levels by default. To show five levels, set
``lib.fluidPage.dataProcessing.10.levels = 5`` in the site's TypoScript setup.

The link opens the parent page and the adjacent chevron opens its children.
On desktop, the first level opens a dropdown. Levels three and four open
beside their parent, and deeper levels expand inside the last panel.
In the mobile menu and the "More" panel every level expands inline.
Click, :kbd:`Enter` or :kbd:`Space` to toggle a submenu. Mouse users can
also hover over the parent. :kbd:`Escape` closes the innermost open level.

``desiderio.shadcn.menuColor`` and ``desiderio.shadcn.menuAccent`` are the
menu options of the create page on ui.shadcn.com and apply to every menu
that opens over the page: the header's dropdowns and flyouts, the language
and colour-scheme menus, the submenu of the Dropdown navbar element, Solr's
sorting menu and Solr's search suggestions. Navigation that sits in the page
(the other navbar elements, the Mega menu element) is not a menu in this
sense and keeps its own colours.

With both settings at ``preset``, imported themes use the pair encoded in
their create code. Default neutral (``b0``) stays solid and subtle. Olive
product system uses inverted menus and Lyra mono olive uses translucent
menus. Desiderio's own themes cover all eight combinations.

..  list-table:: House themes by menu surface and highlight
    :header-rows: 1

    *   - Menu colour
        - Subtle
        - Bold
    *   - ``default``
        - Lagoon
        - Marine, Blossom
    *   - ``inverted``
        - Forest
        - Ember, Citrus
    *   - ``default-translucent``
        - Bloom
        - Aurora
    *   - ``inverted-translucent``
        - Gold
        - Midnight

Each explicit site setting overrides only its own column or row. For
example, set ``desiderio.shadcn.menuAccent`` to ``bold`` and leave
``desiderio.shadcn.menuColor`` at ``preset`` to keep each theme's surface.
To retain the original solid, subtle menus on a house theme, set
``menuColor`` to ``default`` and ``menuAccent`` to ``subtle``.

The Themes page shows both values in each card and the comparison table.
Try a pair beside the sample menu, then open a header dropdown. Unsaved
changes last for the current page.

A menu of your own follows the options when its panel carries the classes
``d-menu-surface d-menu-popover`` and its rows read
``--d-menu-highlight``, ``--d-menu-highlight-foreground`` and
``--d-menu-muted`` (or carry ``d-menu-row``); see
:file:`Resources/Private/Css/desiderio/01-menu-surface.css`.

*   ``inverted`` shows the menus in the preset's dark colours on a light
    page, as the create page does; a dark page needs no change. The colours
    are generated from :file:`shadcn-theme.css` by
    :file:`Build/Scripts/build-menu-surface-tokens.php` (part of
    ``npm run build:desiderio-css``); re-run it after changing a preset.
*   ``translucent`` gives the menus a 70 % surface over a blurred backdrop.
    Secondary text and the focus ring move towards the foreground colour, so
    they keep WCAG 2.2 AA over any content.
*   ``bold`` highlights menu items with the primary colour. Unlike shadcn,
    which changes the global ``--accent``, Desiderio changes it for the menus
    only: the accent colours of cards and tinted boxes stay as they are.

..  _configuration-presets:

shadcn presets
==============

``desiderio.shadcn.preset`` supports:

..  code-block:: text
    :caption: Supported preset ids

    b0, b4hb38Fyj, b3IWPgRwnI, b6G5977cw, b27GcrRo,
    aurora, marine, forest, ember, bloom, lagoon, gold,
    midnight, blossom, citrus, custom

The create presets are copied from ``https://ui.shadcn.com/create``. The
house presets reuse the same token model and vary accent, radius,
typography, density, focus ring, and icon library.

..  _configuration-presets-overview-page:

The themes page
---------------

The styleguide seeder creates a :guilabel:`Themes` page that renders every
preset as a live sample — real buttons and badges painted by that preset's
tokens — plus a matrix of the parts that are not colour: fonts, corner
radius, control density, focus-ring width, elevation, and icon library. It
is the fastest way to answer "what changes if I pick a different preset".

The page uses the ``DesiderioThemes`` backend layout, and its body is
generated from the compiled stylesheet:

..  code-block:: bash

    php Build/Scripts/build-preset-overview.php

That writes ``Resources/Public/Css/preset-samples.css`` (each preset
re-scoped from ``body[data-shadcn-preset]`` to
``[data-shadcn-preset-sample]``, which is what lets fifteen presets paint
themselves on one page) and the generated
``Partials/Pages/PresetOverview.fluid.html``. Re-run it after changing a
preset; ``Tests/Unit/PresetOverviewTest.php`` fails if the committed
artefacts and ``shadcn-theme.css`` disagree.

..  _configuration-theme-editor:

Create and save a personal theme
--------------------------------

Enable the editor in the site's :file:`settings.yaml` and flush the TYPO3
frontend cache. The default installation keeps the editor off.

..  code-block:: yaml

    desiderio.theme.editor: true

Link to ``#theme-editor`` on the same page to open the editor directly
from an article. On a desktop, hover over a navigation item to compare
the menu with the controls still visible.

#.  Open :guilabel:`Theme editor` in the footer or :guilabel:`Try theme`
    on a Themes card. Selecting a base applies its palette, icons, menus
    and type and resets individual layout overrides. The colour scheme
    stays selected. The samples keep their own colours for comparison.
#.  Choose an icon set under :guilabel:`Icons`. The house, rocket, settings
    and check mark in the preview change along with Desiderio icons on the
    page. Brand logos and images keep their original artwork.
#.  Adjust the two menu fields, fonts, corners, controls, focus ring, shadows,
    spacing, width, divider, header and footer. Close the panel with Escape
    to try the real navigation. Reopen it to keep editing.
#.  Enter a name and choose :guilabel:`Save`. The theme now follows you
    across pages and languages of this site in this browser. Choose it in
    :guilabel:`My themes` to edit it. Use :guilabel:`Update` to replace it
    or give it a new name to save a copy.
#.  Choose :guilabel:`Site theme` to stop applying a personal theme while
    keeping saved copies. This restores the page's own preset and the
    visitor's normal colour preference. :guilabel:`Delete` removes the
    selected copy after confirmation.

To compare shadows, keep a pricing card in view and change :guilabel:`Shadow`
from :guilabel:`None` to :guilabel:`Large`. Look below the card and reopen
the navigation. The same choice controls the dropdown and the card on
hover. A thin border still marks the edge when the shadow is off.
:guilabel:`From theme` restores each component's own shadow.

Check the focus ring by tabbing to a button. Headings have their own
font setting. Choose :guilabel:`Body font` to make them follow the text.
A divider appears between adjacent plain sections. A full-width layout
needs a window wider than the normal content area to show the difference.

Personal themes live in local storage, scoped to the origin and TYPO3 site
identifier. Clearing browser data removes them. The editor runs on top-level
pages using a bundled preset and requires browser popover support. If storage
is unavailable, preview and YAML download still work.

To use a design for everyone, download :guilabel:`YAML` and merge its keys
into the site's :file:`settings.yaml`, keeping unrelated settings. Flush
the cache and check the result with :guilabel:`Site theme`. A page preset
override still takes priority over the site's base palette. The export
contains explicit menu and icon choices. Set either menu key back to
``preset`` if it should follow page overrides. The editor combines the
bundled palettes and runtime settings. It leaves the build-time
``desiderio.shadcn.style`` recipe and the preset catalogue intact.

..  _configuration-presets-per-page:

Per-page preset override
------------------------

Every page record offers :guilabel:`Theme preset (this page and subpages)`
in the :guilabel:`Appearance` tab (``pages.tx_desiderio_shadcn_preset``).
A non-empty value wins over the site setting for that page and is inherited
by all subpages (TypoScript ``levelfield:-1, tx_desiderio_shadcn_preset,
slide``). Leave the field empty to fall back to the parent page or
``desiderio.shadcn.preset``. The styleguide seeder uses this field to give
each demo chapter its own theme.

The preset is the same in every language of a page (``l10n_mode`` exclude,
since 4.39.0): translations take the default language's value when the page
is saved or translated, and the field is not offered on a translation. Run
``vendor/bin/typo3 desiderio:theme:sync-translations`` once after updating to
4.39.0, so pages translated earlier follow their default language too; until
then such a translation renders the site setting's preset.

..  _configuration-search:

Search
======

..  list-table::
    :header-rows: 1
    :widths: 36 24 40

    *   - Setting
        - Default
        - Purpose
    *   - ``desiderio.search.enabled``
        - ``true``
        - Shows the header search form.
    *   - ``desiderio.search.targetPageId``
        - empty
        - Page uid of the search result page.
    *   - ``desiderio.search.queryParameter``
        - ``q``
        - Query parameter used by the search form.

When ``webconsulting/desiderio-solr`` is enabled, Desiderio also
registers a JSON suggest page type and shadcn-styled Solr result
templates.

..  _configuration-forms:

Forms
=====

..  list-table::
    :header-rows: 1
    :widths: 38 22 40

    *   - Setting
        - Default
        - Purpose
    *   - ``desiderio.forms.receiverAddress``
        - ``hello@example.com``
        - Default receiver for generated form fixtures.
    *   - ``desiderio.forms.receiverName``
        - ``Desiderio``
        - Receiver name.
    *   - ``desiderio.forms.senderAddress``
        - ``no-reply@example.com``
        - Sender address.
    *   - ``desiderio.forms.senderName``
        - ``Desiderio``
        - Sender name.
    *   - ``desiderio.forms.friendlyCaptchaTestMode``
        - ``false``
        - Simulates successful Friendly Captcha validation in TYPO3
          Development context.
    *   - ``desiderio.forms.brevo.enabled``
        - ``false``
        - Enables the Brevo contact finisher.
    *   - ``desiderio.forms.brevo.listIds``
        - empty
        - Comma-separated Brevo list ids.
    *   - ``desiderio.forms.brevo.strict``
        - ``false``
        - Fails the form when Brevo synchronization fails.
    *   - ``desiderio.forms.brevo.trackEvent``
        - ``false``
        - Sends a sanitized Brevo event after contact sync.
    *   - ``desiderio.forms.brevo.eventName``
        - ``form_submit``
        - Event name for Brevo tracking.
    *   - ``desiderio.forms.brevo.doubleOptInTemplateId``
        - empty
        - Brevo DOI email template id; enables double opt-in for the
          newsletter form when set together with list ids.
    *   - ``desiderio.forms.brevo.doubleOptInRedirectUrl``
        - empty
        - URL shown after the subscriber confirms the DOI email.

Set ``BREVO_API_KEY`` outside the repository when Brevo is enabled.

Newsletter registration via Brevo
---------------------------------

The bundled ``DesiderioNewsletter`` form (rendered by the
``newsletter-signup``, ``newsletter-inline``, and ``footer-newsletter``
elements) carries the ``BrevoContact`` finisher with ``doubleOptIn: true``.
With ``desiderio.forms.brevo.enabled``, ``BREVO_API_KEY``, list ids, and a
DOI template id in place, signups go through Brevo's double opt-in flow
(``POST /v3/contacts/doubleOptinConfirmation``): the contact only joins the
configured lists after confirming the email. Without a DOI template the
finisher falls back to the direct contact sync, so signups are never lost.

..  _configuration-friendly-captcha:

Friendly Captcha
================

Desiderio integrates with the ``studiomitte/friendlycaptcha`` extension.
For TYPO3 14, install the maintained fork from
`github.com/dirnbauer/friendlycaptcha-typo3
<https://github.com/dirnbauer/friendlycaptcha-typo3>`__:

..  code-block:: json
    :caption: composer.json (root project)

    {
        "repositories": [
            { "type": "vcs", "url": "https://github.com/dirnbauer/friendlycaptcha-typo3.git" }
        ]
    }

..  code-block:: bash

    composer require "studiomitte/friendlycaptcha:~2.3.0.1"

When the extension is installed and configured, the real Friendly Captcha
widget renders and validates as usual — Desiderio never removes it, it only
overrides the rendering in the two situations below.

Production sites need real Friendly Captcha site and API keys. Outside of
production the bypass works like this:

*   **Development context (ddev):** the captcha is bypassed automatically —
    forms work out of the box without keys. No setting needed.
*   ``desiderio.forms.friendlyCaptchaForceReal``: forces the real widget and
    validation even in Development, e.g. to test real keys on a ddev site.
    Wins over the automatic bypass and over test mode.
*   ``desiderio.forms.friendlyCaptchaTestMode``: explicit bypass for other
    non-production contexts (e.g. Testing).
*   **Production:** the real captcha always runs; a test-mode setting left
    on by mistake is ignored and logged.

While bypassed, the forms render a decorative, inert verification widget
(a disabled button that does nothing) instead of the real puzzle, and
validation always passes. The request middleware maps the bypass to the
Friendly Captcha skip flag used by TYPO3 Form Framework and Powermail.

When ``studiomitte/friendlycaptcha`` is not installed at all, Desiderio
registers a fallback form setup
(:file:`Configuration/Yaml/FriendlyCaptchaFallbackFormSetup.yaml`): the
``Friendlycaptcha`` element of the bundled forms then renders the same
placeholder widget and its validator always passes, so demo forms keep
working without the extension. Install and configure the real extension
before collecting production traffic.

..  _configuration-page-layouts:

Backend layouts
===============

..  list-table::
    :header-rows: 1
    :widths: 30 30 40

    *   - Layout
        - Content areas
        - Page template
    *   - ``DesiderioStartpage``
        - ``main``
        - ``Pages/DesiderioStartpage.fluid.html``
    *   - ``DesiderioContentpage``
        - ``main``
        - ``Pages/DesiderioContentpage.fluid.html``
    *   - ``DesiderioContentpageSidebar``
        - ``main``, ``sidebar``
        - ``Pages/DesiderioContentpageSidebar.fluid.html``
    *   - ``DesiderioStyleguide``
        - ``main``
        - ``Pages/DesiderioStyleguide.fluid.html``
    *   - ``DesiderioBlog``
        - ``main``, ``sidebar``
        - ``Pages/DesiderioBlog.fluid.html``
    *   - ``DesiderioNews``
        - ``main``, ``sidebar``
        - ``Pages/DesiderioNews.fluid.html``
    *   - ``DesiderioExtension``
        - ``sidebar``, ``main``
        - ``Pages/DesiderioExtension.fluid.html``
    *   - Fallback
        - ``main``
        - ``Pages/Default.fluid.html``

..  _configuration-rss:

Blog RSS headers
================

The Blog set registers RSS page types with explicit
``Content-Type: application/rss+xml; charset=utf-8`` headers for recent
posts, categories, tags, archive, comments, and author feeds.
