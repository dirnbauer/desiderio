..  include:: /Includes.rst.txt

..  _configuration-extensions:

=====================
Optional integrations
=====================

Blog, News, Solr and Powermail support is delivered as separate site sets that
only do something when the matching extension is installed. Enable the set in
:guilabel:`Site Management > Sites` after installing the extension.

The TYPO3 Form Framework, the frontend login and the classic content elements
need no extra set: their templates are part of the base set. Every integration
takes its buttons, fields, cards and alerts from the component library, so a
theme preset reaches all of them.

..  _configuration-extensions-forms:

Forms
=====

Desiderio ships shadcn-styled TYPO3 Form Framework templates and a shared
``d:molecule.formRenderer`` component. Form controls use neutral theme borders
by default and switch to destructive styling only for invalid states.

*   TYPO3 Form Framework finishers
*   frontend login and password recovery (EXT:felogin) built from the same
    fields and alerts
*   Friendly Captcha integration with a Development-context bypass
    (:ref:`configuration-friendly-captcha`)
*   Brevo contact synchronization through ``BrevoContactFinisher``, including
    double opt-in
*   sanitized Brevo event tracking
*   DDEV/Mailpit-friendly local mail configuration
*   styled validation messages and accessible required-field indicators

The ``desiderio.forms.*`` settings are listed under
:ref:`configuration-forms`; the Brevo API key comes from the environment
(``BREVO_API_KEY``), never from site settings.

..  _configuration-extensions-login:

Login area (EXT:felogin)
========================

One command creates a login area for website users (``fe_users``):

..  code-block:: bash

    vendor/bin/typo3 desiderio:login:seed-pages --parent=<page-uid> --demo-user=demo

It adds a login page with "Forgot your password?", a page that only the group
"Members" may open, a folder for the users and the group itself, in every site
language Desiderio has texts for (English, German, Chinese, Hungarian). The
command prints two configuration snippets with the new page IDs:

*   The TYPO3 error handler for code 403 sends visitors from a protected page
    to the login and, after logging in, back to that page.
*   ``desiderio.login.pageId`` shows a person icon in the header. It leads to
    the login page or, for logged-in visitors, to
    ``desiderio.login.memberPageId``. Both settings are empty by default, the
    header then shows no icon.

Registration is not part of EXT:felogin. Create users in the folder "Website
users" or add an extension for it.

..  _configuration-extensions-search:

Search (EXT:solr)
=================

``webconsulting/desiderio-solr`` registers shadcn-styled search templates,
result cards, facets, suggestions and a JSON suggest page type. The header
search form is enabled and pointed at a result page with the
``desiderio.search.*`` settings (:ref:`configuration-search`).

The frontend JavaScript enhances compatible Solr forms with debounced
suggestions and keyboard-accessible result options.

..  _configuration-extensions-facets:

Filters are checkboxes
----------------------

Each facet group renders as a ``<fieldset>`` of checkboxes with a result count
per option, because several options of one group can be active at once — a
list of links cannot say that. The configured facets are:

..  list-table::
    :header-rows: 1
    :widths: 24 26 50

    *   - Facet
        - Solr field
        - Notes
    *   - Content type
        - ``type``
        - Pages, News and any other indexed record type, relabelled through
          the ``renderingInstruction`` of the set.
    *   - Category
        - ``category_stringM``
        - Filled by the ``IndexQueueNews`` configuration the set imports
          (``SOLR_RELATION`` over ``categories``). The group only appears once
          categorized records are indexed.

Both use ``operator = OR`` with ``keepAllOptionsOnSelection = 1`` and
``minimumCount = 0``: ticking a second option widens the result set, and every
option keeps the count it would have on its own, so the numbers do not
collapse to zero while filtering.

Checking a box navigates to the URL that adds the filter; unchecking it to the
URL that removes it. The 40-line
:file:`Resources/Public/Js/solr-facets.js` only saves the extra click —
it validates the same origin, disables the group while the page loads, and
never swaps results by AJAX. Without JavaScript every option is still a plain
link inside ``<noscript>``, and a :guilabel:`Reset filters` link appears as
soon as something is filtered.

To add another facet, point it at an indexed field and reuse the ``Options``
partial:

..  code-block:: typoscript
    :caption: config/sites/<site>/setup.typoscript

    plugin.tx_solr.search.faceting.facets.author {
        label = LLL:EXT:my_sitepackage/Resources/Private/Language/labels.xlf:facet.author
        field = author
        partialName = Options
        operator = OR
        keepAllOptionsOnSelection = 1
        minimumCount = 0
    }

..  _configuration-extensions-blog:

Blog (EXT:blog)
===============

With ``t3g/blog`` installed, ``webconsulting/desiderio-blog`` adds shadcn-styled
Blog template paths covering list, detail, sidebar widgets, comments, author
blocks, related posts, metadata badges, categories, tags and RSS output
headers.

Existing Blog page trees are aligned with ``desiderio:blog:seed-pages``
(:ref:`developer-commands`).

..  _configuration-extensions-blog-templates:

Two blog page templates
-----------------------

A blog picks its look with its page template, set on the blog's start page
for the page and its subpages:

**Blog – Classic** (``DesiderioBlogClassic``)
    A journal. A centred masthead, one post after another with a date leaf
    in the margin, the widgets in a sidebar panel, a drop cap on the first
    paragraph and a dinkus (three dots in the chart colours) where other
    lists draw a rule.

**Blog – Modern** (``DesiderioBlogModern``)
    A magazine. The newest post as a large card, the others in a card grid
    whose last row always fills, topics as a tab row, tags, archive and
    comments on one panel below the posts. A post gets a wide picture, a
    table of contents from its headers, share buttons (copy link, LinkedIn)
    and a reading progress bar (site setting
    ``desiderio.editorial.readingProgress``).

Each template is a page template in
:file:`Resources/Private/ShadcnUi/Templates/Pages/` and a folder with the
EXT:blog templates it changes:

..  code-block:: text

    Resources/Private/Extensions/Blog/
    ├── Templates/ Partials/ Layouts/   shared by every blog page template
    ├── Classic/Templates/ Partials/    what Blog – Classic changes
    └── Modern/Templates/ Partials/     what Blog – Modern changes

A ``[tree.pagelayout == "pagets__DesiderioBlogClassic"]`` (or ``…Modern``)
condition in the ``webconsulting/desiderio-blog`` set puts the folder at
``templateRootPaths.300`` and ``partialRootPaths.300``, in front of the
shared ones at ``.200``; a template missing there falls back to the shared
folder. The older ``DesiderioBlog`` template keeps working unchanged and is
listed as "Blog (previous version)".

..  _configuration-extensions-news:

News (EXT:news)
===============

With ``georgringer/news`` installed, ``webconsulting/desiderio-news`` adds
shadcn-styled list and detail templates that use the available news images,
category and tag badges, responsive grids, metadata and ``NewsArticle``
structured data.

The set supports the ``DesiderioNews`` backend layout and the progressive
load-more list mode (``desiderio.news.useLoadMore``).
