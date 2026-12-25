..  include:: /Includes.rst.txt

..  _developer-commands:

================
Console commands
================

Desiderio ships Symfony console commands for demo content, integration setup
and quality gates. Commands are thin orchestration shells; shared seeding logic
belongs in ``Classes/Seeding/``.

..  list-table::
    :header-rows: 1
    :widths: 34 66

    *   - Command
        - Purpose
    *   - ``desiderio:templates:lint``
        - Lint every shipped Fluid template against the Fluid 5 parser. See
          :ref:`developer-template-lint`.
    *   - ``desiderio:styleguide:seed``
        - Create or update styleguide fixture pages below a parent page.
          Requires the live workspace; refuses Production without
          ``--allow-production``. ``--pages=<uids or slugs>`` reseeds only
          those pages (see :ref:`developer-styleguide-seed-pages`).
    *   - ``desiderio:starter:seed``
        - Create or update the corporate starter site structure and content.
    *   - ``desiderio:blog:seed-pages``
        - Put a Blog page tree on a Desiderio blog page template and seed the
          English demo posts. A blog keeps "Blog – Classic" or "Blog – Modern"
          when it has one and gets Blog – Classic otherwise; ``--layout=classic``
          or ``--layout=modern`` chooses. No-op when ``t3g/blog`` is not loaded.
    *   - ``desiderio:login:seed-pages``
        - Create a login page, a page for members only, a user folder and the
          user group "Members" with EXT:felogin. ``--demo-user=<name>`` adds a
          user, ``--behind=<page-uid>`` places the login page in the menu.
    *   - ``desiderio:news:seed-taxonomy``
        - Assign default category/tag relations to visible News records that
          have none. No-op when ``georgringer/news`` is not loaded.
    *   - ``desiderio:library:seed``
        - Create or update the element library records used by the picker.
    *   - ``desiderio:library:urls``
        - List isolated element preview URLs, optionally as JSON.
    *   - ``desiderio:library:warm``
        - Warm rendered element previews in the TYPO3 page cache.
    *   - ``desiderio:migrate-rte-content``
        - Report legacy plain-text fields that need RTE markup; ``--apply``
          writes the conversion.
    *   - ``desiderio:theme:sync-translations``
        - Copy each page's theme fields (preset, screen-reader-only title) to
          its translations, for pages translated before 4.39.0;
          ``--dry-run`` lists them. Not a seeder: it repairs real pages, also
          in Production.

..  code-block:: bash
    :caption: Typical invocations

    vendor/bin/typo3 desiderio:templates:lint
    vendor/bin/typo3 desiderio:styleguide:seed --parent=<page-uid>
    vendor/bin/typo3 desiderio:starter:seed
    vendor/bin/typo3 desiderio:blog:seed-pages --root=<blog-root-uid> [--layout=classic|modern]
    vendor/bin/typo3 desiderio:login:seed-pages --parent=<page-uid> [--demo-user=<name>]
    vendor/bin/typo3 desiderio:news:seed-taxonomy --storage-pid=<news-storage-pid>
    vendor/bin/typo3 desiderio:theme:sync-translations [--dry-run]

Seed commands write FAL assets under :file:`fileadmin/desiderio-styleguide/` or
:file:`fileadmin/desiderio-starter/`. Re-running a seeder overwrites
live-workspace fixture metadata in place. Every seeder refuses to run in the
Production application context unless ``--allow-production`` is passed
(``ProductionContextGuard``).

..  _developer-styleguide-seed-pages:

Reseeding selected pages
========================

A full ``desiderio:styleguide:seed`` rewrites every page, and the full
translate run afterwards takes hours. When only a few fixtures changed,
``--pages`` reseeds just those pages:

..  code-block:: bash
    :caption: Reseed two pages, then re-create their translations

    vendor/bin/typo3 desiderio:styleguide:seed --parent=505 \
        --pages=/pricing/how-we-earn,desiderio/content-elements/hero-landing-intros
    # last line: Reseeded pages: 1012,1013
    vendor/bin/typo3 sitepackage:content:translate --pages=1012,1013

A selector is a page uid or a slug as the seeder writes it, with or without
the leading or trailing slash: ``/pricing/how-we-earn``,
``pricing/how-we-earn/``, a chapter such as
``/desiderio/content-elements/hero-landing-intros``, ``/desiderio/content-elements`` for the hub, and
``home`` or ``/`` for the ``--parent`` page. A URL or path copied from the
browser works too; the site base path (``/desiderio/``) is stripped. A
selector names one page, never its subpages.

*   Only the selected pages get their page fields written and their seeded
    content replaced. The other pages of the plan are looked up, never
    written, so ``{{page:…}}`` links in the new content still resolve.
*   The run stops before writing anything when a selector matches no page
    (the message lists the valid slugs) or when a page the selection needs,
    its parent or a page its content links to, does not exist yet. Run a
    full seed first in that case.
*   The Powermail and news demos, the legacy page cleanup and the menu
    placement belong to a full seed and are skipped. Blog categories and
    tags, adopted heroes (``/downloads``), adopted menu texts
    (``/desiderio/innesto/demo``) and former-slug redirects are written for selected
    pages only.
*   Replacing a page's content removes its translated content too. The last
    line, ``Reseeded pages: <uids>``, is the list to pass to
    ``sitepackage:content:translate --pages=<uids>``.
*   ``--dry-run --pages=…`` lists the selected pages with their uids and
    element counts and writes nothing.
*   A retired page (below) goes when its successor is among the selected
    pages.

..  _developer-styleguide-seed-retired:

Retired pages and pages of other packages
=========================================

``StyleguideShowcasePages::retiredPages()`` names showcase pages that gave
way to others, by slug, with the page that holds their content now and the
anchor of that content there. When the successor is written (a full seed, or
``--pages`` with the successor selected), the seeder deletes the old page,
its translations and their content, and writes a permanent redirect from the
old URL to the successor's anchor in every language. Redirects TYPO3 made
when the old page changed its slug (``t3://page?uid=<old>&_language=1``) are
pointed at the successor's anchor too. The ten one-skill pages below
``/ai/agentic-skills`` became twelve group pages this way.

``StyleguideShowcasePages::leadingChildPages()`` names pages another package
owns that come first below a showcase page: the skill search
``/ai/agentic-skills/find``. The seeder never writes, moves or hides them;
it counts the sorting of its own pages below that parent from theirs, so they
stay first.

Internal links in seed data
===========================

The styleguide showcase data and the elements' :file:`fixture.json` never
hard-code a path such as ``/pricing``: a path is wrong on every site with
another base, language or slug. They name the target page with a placeholder,
which ``desiderio:styleguide:seed`` replaces with a ``t3://page?uid=…`` link
once every seeded page exists:

..  list-table::
    :header-rows: 1
    :widths: 40 60

    *   - Placeholder
        - Links to
    *   - ``{{page:home}}``
        - The page given as ``--parent`` (the styleguide root).
    *   - ``{{page:chapter-<group>}}``
        - A content-type chapter, for example ``{{page:chapter-pricing}}``.
    *   - ``{{page:<slug>}}``
        - The seeded page with that slug (without the leading slash), for
          example ``{{page:desiderio/technology}}``, or any other live page with
          that slug below the root, such as the Powermail demo pages
          (``{{page:desiderio-powermail/callback}}``).
    *   - ``{{page:<slug>|<fallback>}}``
        - The first of the slugs that a page answers, for a page another
          package may or may not have created:
          ``{{page:ai/netresearch-talk|ai}}`` links the talk where it exists
          and the AI hub otherwise.

Text after the placeholder stays: ``{{page:ai/agentic-skills/code-migration}}#typo3-rector``
links an element's anchor, and ``{{page:search}}&tx_solr%5Bq%5D=Desiderio``
adds a query. Inside rich text, write the query separator as ``&amp;``;
TYPO3 decodes the link before it builds the URL.

A placeholder that resolves to no page becomes the GitHub repository URL, and
the seeder names it in a warning. ``StyleguideSeedCommandTest`` fails for a
fixture that links a plain path or a placeholder the seeder cannot resolve.

..  _developer-template-lint:

The template lint gate
======================

``desiderio:templates:lint`` parses every template with the same
``RenderingContext`` TYPO3 uses at runtime and reports what the Fluid 5 parser
would throw, plus static checks the parser cannot do:

..  list-table::
    :header-rows: 1
    :widths: 28 72

    *   - Rule
        - Checks
    *   - ``parse``
        - Unknown ViewHelpers, unknown or missing arguments, unknown
          namespaces, unknown components.
    *   - ``namespace-usage``
        - A prefix used without a declaration, a declaration that is never
          used, and a non-canonical ``xmlns:f`` URI.
    *   - ``partial-resolves``
        - Every ``f:render partial="…"`` resolves inside the partial roots that
          apply to the template's context.
    *   - ``deprecated-constructs``
        - ``{namespace}``, ``f:widget.*``, ``f:be.*`` and
          ``f:base`` must not appear.
    *   - ``component-arguments``
        - Every attribute at a component call site is declared with
          ``<f:argument>``, and every required argument is passed.

..  code-block:: bash
    :caption: Options

    --path=EXT:desiderio          # repeatable: EXT:key, a directory or one file
    --strict                      # fail on namespaces/partials of extensions that are not installed
    --format=text|json
    --rule=parse                  # repeatable: run only these rules

Templates whose ViewHelper namespace belongs to an extension that is not
installed are reported as "skipped" instead of failing, so the gate is usable
on an installation without EXT:news, EXT:solr, EXT:powermail or
EXT:friendlycaptcha. ``Tests/Functional/Templates/ShippedTemplatesLintTest.php``
runs the same gate over the whole extension and requires zero errors.

..  _developer-commands-seeding-services:

Shared seeding services
=======================

..  list-table::
    :header-rows: 1
    :widths: 34 66

    *   - Service
        - Responsibility
    *   - ``ExtensionFalSeeder``
        - FAL import and ``sys_file_reference`` writes.
    *   - ``CollectionRecordSeeder``
        - Recursive Content Blocks collection inserts.
    *   - ``CollectionCleanupService``
        - Live-workspace-scoped collection and FAL cleanup.
    *   - ``ContentBlockCollectionMap``
        - Parent-table to collection-table lookup from block definitions.
    *   - ``LiveWorkspaceQueryHelper``
        - ``t3ver_wsid`` / ``t3ver_oid`` constraints for destructive queries.
    *   - ``StyleguideFixtureResolver``
        - Styleguide YAML fixture normalization.
    *   - ``StarterContentBuilder``
        - Starter-site content block payloads.
    *   - ``BlogPageTreeSeeder``
        - Blog layout alignment and demo post seeding.
    *   - ``FixtureFieldNormalizer``
        - Shared scalar, file, checkbox and date field normalization.

``BrevoConfigurationResolver`` centralizes Brevo finisher configuration
precedence; the finisher itself only handles HTTP and form value mapping.
