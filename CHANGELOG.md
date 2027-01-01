# Changelog

All notable changes to **webconsulting/desiderio** are documented in this
file. The format follows [Keep a Changelog](https://keepachangelog.com/)
and the project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [4.47.6] — 2027-01-01

### Fixed

- The structured data of an event had no image and no address of its organiser.
  Google Search Console reported both as missing. Both now come from the
  records: the images of the event and the link of the organiser.

## [4.47.5] — 2026-12-30

### Fixed

- The title picture of the Technology page showed 67 Fluid components. A new
  screenshot shows the current 76.
- Eight more demo pictures show the current pages and numbers: the homepage,
  the dashboard, the llms.txt and AGENTS.md files with their backend fields,
  and the search results. The Solr and homepage pictures have a corrected
  alternative text; sites with their own translations need the changed strings.

### Added

- `Build/Scripts/refresh-feature-screenshots.php` also exchanges PNG pictures
  and covers the homepage, dashboard and llms.txt pictures. The list for this
  release is `Build/Data/feature-screenshots.refresh-20261228.manifest.json`.

## [4.47.4] — 2026-12-28

### Changed

- The TYPO3 v14 strategy page has an eleventh principle: watch every site from
  outside and treat a missing report as a failure. Principle 2 now also says
  that a key must stop working when its site is copied. Sites with their own
  translations of this page need the changed strings.
- The Records List page shows six new screenshots of Records List Types 2.2.0.
  The Canvas picture has a corrected alternative text; sites with their own
  translations need the changed string.

### Fixed

- The data table demo now gives the Leads & Conversion group its 24 elements.
- The strategy page links to the software factories page at its current address
  again instead of falling back to the resources page.

## [4.47.3] — 2026-12-28

### Fixed

- Desiderio now preserves the cache lifetimes TYPO3 sets for records when
  adding dependencies for Blog category counts, addresses, events and jobs.
- Address profiles use the original and translated record tags supplied by
  tt_address. Blog reading times skip record tags for elements without text
  and still refresh when an editor adds text or moves it to another post.
- The team element's demo text now names the 76 shipped components.

## [4.47.2] — 2026-12-28

### Changed

- Corrected the component counts in demo content and showcase pages to the
  shipped 76 Fluid components: 19 atoms, 47 molecules, 6 layouts and 4 organisms.
- Replaced unverified figures in the demo content (sign-up numbers, Lighthouse
  scores, time savings, test and team counts) with counted package facts, or
  labelled them as fictional sample data.
- Demo companies are now called “Example Studio GmbH”. Copyright lines name
  webconsulting GmbH.
- Revised the German labels and messages of the Powermail demo forms, and named
  the German overview page “Powermail Lab”.
- Clarified the T3 Ops, MedAtlas and skill pages: dedicated Coolify hosting,
  covered TYPO3 versions, reporting periods and adapted upstream skills.

## [4.47.1] — 2026-12-27

### Changed

- Unified the TYPO3 Form Framework (`ext:form`) HTML email layout and template
  (`Resources/Private/Form/Email/Layouts/SystemEmail.fluid.html` and
  `Templates/Default.fluid.html`) with Desiderio’s 620 px slate-teal
  transactional email design (`#103846` header/footer, `#66c4e1` accent stripe,
  `#f0f7fa` canvas, Outlook MSO wrapper, PNG retina logo or custom site
  wordmark, uppercase `#15637b` section headings, and stacked label/value form
  entry rows with clickable `mailto:` links).
- Extended `ConfigureDesiderioFormEmailFinisher` to provide the active site
  language (`emailLang`), custom site brand wordmark (`emailBrandName`,
  `emailUseDefaultLogo`), and a published absolute logo URL (`emailLogoUrl`) via
  `SystemResourcePublisherInterface`.

## [4.47.0] — 2026-12-26

### Added

- Branded Powermail email templates in the `webconsulting/desiderio-powermail`
  site set (`Layouts/Mail.html`, `Templates/Mail/SenderMail.html`,
  `ReceiverMail.html`, `OptinMail.html`, `DisclaimedNotificationMail.html`,
  `Templates/Form/PowermailAll.html`, `Partials/PowermailAll/Mail.html`,
  `Partials/Mail/DisclaimerLink.html`, and
  `Partials/Misc/MarketingInformation.html`), using a 620 px Outlook-compatible
  slate-teal layout (`#103846` header/footer with `#66c4e1` accent stripe,
  `#f0f7fa` canvas, uppercase section headings, and stacked label/value form
  entry rows).
- `PreparePowermailMailView` listener on Powermail’s
  `SendMailServiceCreateEmailBodyEvent` to supply language, published logo URL
  (or custom site wordmark), clean source page links, configurable palette and
  footer overrides under `plugin.tx_powermail.settings.setup.desiderio.mail.*`,
  and automatic inclusion of submitted form entries in sender confirmation
  emails when `sender.body` omits `{powermail_all}`.
- English, German, Chinese, and Hungarian XLIFF 2.0 translations for all
  Powermail email headings, kinds, disclaimer links, and footer labels.

### Changed

- Excluded `friendlycaptcha` fields from `{powermail_all}` in
  `DesiderioPowermail` so spam-protection tokens do not appear in form
  confirmation screens or emails.

## [4.46.11] — 2026-12-25

### Changed

- Blog category post counts now scope their queries and page cache tags to the
  configured blog storage folders (`pageId_<pid>`) and matching post records
  (`pages_<uid>`), falling back to the table-wide `pages` tag only when no
  storage folder is configured.

### Fixed

- Updated two styleguide seeder functional test assertions to match the
  `/desiderio/content-elements/` and `/extensions` showcase structure introduced
  in 4.46.8.

## [4.46.10] — 2026-12-25

### Fixed

- Cards that are one image link with a caption now have padding beside and
  below the caption, as in the compact shadcn/ui card. The image still fills
  the full width.

## [4.46.9] — 2026-12-25

### Changed

- Corrected the type annotations of `MenuGroupsProcessor` to match TYPO3’s
  `DataProcessorInterface`. Its behaviour is unchanged.
- The CI workflows sign in to GitHub when Composer downloads packages.

## [4.46.8] — 2026-12-25

### Added

- Dark mode has a light of its own. The colour band moves from the top of the
  header to its lower edge, as one lit thread whose bright spot glides along
  with the scroll position. Its light falls on the opening section, panels,
  cards and primary buttons. All colours come from the theme (`--d-lustre`);
  neutral themes get the white, lilac and peach of a pearl. Light mode is
  unchanged.
- “Menu separator” pages become group headings in the header’s dropdown. The
  panel then shows the whole second level in columns, with the page subtitle as
  a hint. Dropdowns without separators look as before.

### Changed

- In dark mode each of the ten house themes tints its page, cards, panels and
  borders with its own hue instead of sharing one neutral grey.
- Showcase pages use the new addresses of the lab, such as `/extensions/news`
  and `/desiderio/themes`.
- The showcase covers the Visual Editor’s drop zones and Easy Workspace’s
  optional translation step, and has new Agent Nexus screenshots.
- Updated the Lucide, Tabler and Hugeicons icon fonts. Some icons are drawn
  slightly differently.
- `ext_emconf.php` now lists the Form, Vite Asset Collector, Visual Editor and
  Visual Editor Enhancements extensions, which `composer.json` already required.
- Release archives no longer contain the build scripts, tests and CI files.

### Fixed

- Cached pages now refresh when the records behind them change: reading times
  and category counts in the blog, categories in address profiles and events,
  employers and locations in job lists, links to pages by path, and the
  previews in the element library.

## [4.46.7] — 2026-12-23

### Fixed

- The blog showcase links to Blog classico, the site shown in its screenshots.

## [4.46.6] — 2026-12-23

### Fixed

- Detail pages now show the localized record name in the current breadcrumb.
  List pages and ancestor links keep their navigation labels.

## [4.46.5] — 2026-12-23

### Changed

- Made the theme editor’s shadow levels easier to distinguish on light and dark surfaces.
- Refreshed the blog showcase screenshots for the post list, article and comments.

## [4.46.4] — 2026-12-23

### Changed

- Reorganised the TYPO3 v14 strategy page around ten principles, practical
  examples and safeguards for editors.
- Updated the WorkOS login gallery and the illustrations for the installer
  and Dev Companion to reflect the current login flow and all 69 TYPO3 skills.

## [4.46.3] — 2026-12-22

### Fixed

- Switching icon libraries now changes the SVG artwork for 89 icons. The
  theme editor previews four of them beside the selector. Brand marks stay
  the same across all five libraries.

### Changed

- Refined German labels and aligned English spelling across content blocks
  and theme settings.
- Members confirm account deletion by typing or pasting their current
  username. The server checks it before femanager deletes the account.
  Custom profile templates must include the `deleteConfirmation` field in
  the deletion form. See the member area configuration guide.

## [4.46.2] — 2026-12-22

### Changed

- The site header follows the configured menu depth. Nested demos and search
  pages can open beside their parent. Levels five and deeper expand inline.
- The showcase groups Demo forms under Powermail and Innesto demo under
  Innesto. The content elements menu label includes the count of 244.
- Solr result cards keep the title link and omit the separate URL line.

## [4.46.1] — 2026-12-22

### Fixed

- Apply the chosen shadow to open menus and hovered pricing cards. The
  preset keeps each component's original shadow.
- Use the selected heading font for page titles, section headings and
  card titles. Keep narrow four-plan grids readable in two columns.
- Translate the wide footer option in the theme editor.

## [4.46.0] — 2026-12-21

### Added

- Enable `desiderio.theme.editor` for live theme previews, named browser
  saves and TYPO3 settings export from the footer and the Themes page.
  An article can open the same editor with a link to `#theme-editor`.
- Choose heading fonts, control size, focus ring and surface shadow
  independently of the preset.

### Changed

- House presets now cover all eight menu and accent combinations. Imported
  presets keep their encoded values, including Default neutral.
- Content width and footer style now respond to the existing site settings.

## [4.45.10] — 2026-12-21

### Changed

- Group the extension examples under the Desiderio menu in the showcase.
  The demo forms and style guide now have their own pages under Desiderio.

## [4.45.9] — 2026-12-21

### Changed

- The TYPO3 v14 strategy explains how to verify agent work, resume an
  interrupted translation and test a change of provider. The form example
  shows how to turn a correction into a repeatable check.

## [4.45.8] — 2026-12-21

### Fixed

- Classic and Modern blog posts preserve the top padding of the first
  content block. Filled highlights and call-to-action banners now have
  balanced spacing and rounded corners in the article column.

## [4.45.7] — 2026-12-20

### Fixed

- A link button that opens a new tab renders without custom attributes.
  This restores the map panel on address pages and in the element library.

## [4.45.6] — 2026-12-20

### Changed

- The event calendar pairs a compact month grid with an agenda. Every day
  of a conference links to it, and its complete date range appears once.
  A Today button returns to the current month.

### Fixed

- Calendar navigation keeps its link relationships on shadcn buttons.
- The content audit recognizes container breakpoints. The map uses the shared
  spacing scale. Component fixtures cover facts, filter rows and page links.

## [4.45.5] — 2026-12-20

### Changed

- Address search results show the industry and services as badges that wrap
  on narrow screens. The cards omit the URL and the repeated industry label.

## [4.45.4] — 2026-12-20

### Fixed

- The Solr sort button shows the active field and direction. Best match now
  restores relevance even when a page initially sorts by name.

### Changed

- Address contacts, events, jobs, member profiles, glossary definitions,
  downloads and newsletter benefits share responsive, theme-aware summaries.
- Member forms use localized labels in all four frontend languages.

## [4.45.3] — 2026-12-20

### Fixed

- Address autocomplete suggests cities and companies. Reindex the addresses
  queue to populate the Solr subtitle field.
- Map panels follow the active colour scheme and stack in narrow columns.
- File counts and form navigation use the language of the page.

## [4.45.2] — 2026-12-20

### Fixed

- Solr filters now reveal the remaining options when you select “Show more”.
  The desktop sidebar leaves room for keyboard focus outlines and shows a
  clearer scrollbar.

## [4.45.1] — 2026-12-20

### Added

- Ten Fluid components for extension lists, detail panels and search results.
  See [Record views](Documentation/Developer/RecordViews.rst) for the slots,
  fact kinds and search index configuration.

- Visual Editor 1.12 or later can edit text and rich text in the detail
  views of events, jobs, addresses, glossary terms, members, news and blog
  posts. Click a title in the list to edit it, or Ctrl/Cmd-click to open
  the detail view.
- Events: the search suggests events while a visitor types, when the set
  `webconsulting/desiderio-solr-records` is active. It also pages its results:
  `desiderio.events.searchItemsPerPage`, 9 by default, 0 for all on one page.
- `d:molecule.pagination` takes `linkArguments`, further plugin arguments for
  every page link.
- Addresses: visitors choose how many entries a page of the directory shows
  (`desiderio.addresses.pageSizes`, 20, 50, 100 or 500). `di:pageSize` brings
  the same menu to any other Extbase list.

### Changed

- Addresses: the directory shows 20 entries per page instead of 12
  (`desiderio.addresses.itemsPerPage`).
- Jobs: the cards name each fact, and the page of a job follows the page of an
  event: facts, buttons and contact in a box beside the text, above it on a
  phone.
- Event, job, address, member, glossary and News lists share responsive cards.
  News uses one title link across the card and dates in the page language.
  Blog Classic and Modern keep their own layouts.
- Solr shares the fact icons, menus and pager with the other lists. Reindex
  pages, News, addresses, events, jobs and glossary terms to show typed facts.
  Existing plain values remain readable. Update overrides of
  `Solr/Partials/Result/Document.html` that use `d-solr-result-card__*`.
- A lone last card in a grid moves to the middle only below a centred heading.
  Otherwise it stays at the start of the row.
- The pager of all lists shows the first, the last and the pages around the
  current one instead of every number. On a phone it stays on one line.
- Cards of events, jobs and addresses open their page with a click anywhere.
  Hover and keyboard focus mark the whole card.
- The search of the events plugin also looks in description, programme, venue
  and city, not only in title and teaser.
- Suggestions find events by venue, city and country. Reindex the events after
  the update.
- Events: "My registrations" shows one section per state with a sentence on what
  it means, the venue and the last day to cancel. A registration for several
  people is one entry instead of one per person.
- Glossary: the synonyms of a term are plain text instead of badges, which
  looked like links.

### Fixed

- Bulleted lists: bullet and text have the same position in every browser, and
  all lines of an item start at the same edge.
- Search suggestions: Escape closes the list and keeps the typed words.
- Photos of speakers and contacts are round, like the placeholder without one.
- The organiser links of an event are large enough to tap.
- Facts of a job form a valid description list for screen readers.

## [4.45.0] — 2026-12-20

### Added

- Newsletter form: with `webconsulting/webcon-newsletter` on the site, the
  `BrevoContact` finisher hands its double opt-in to that extension. The new
  option `consentField` names a consent checkbox.
- Addresses: templates for `friendsoftypo3/tt-address` (set
  `webconsulting/desiderio-addresses`) with a search, an A to Z list, a detail
  page with opening hours and schema.org data, and five fields to filter by.
- Search: the set `webconsulting/desiderio-solr-records` indexes addresses,
  events, jobs and glossary terms. The filters follow the chosen content type,
  and results show the facts that matter for their type. Events and jobs are
  found by venue, city and country.
- Events: templates for `derhansen/sf_event_mgt` (set
  `webconsulting/desiderio-events`) with list, filters, calendar, search,
  detail page, registration, member page, mails and schema.org `Event` data.
- Glossary: templates for `featdd/dpn-glossary` (set
  `webconsulting/desiderio-glossary`) with an A to Z list, term page and
  previews, explanations in running text that work with mouse, touch and
  keyboard, and schema.org `DefinedTerm` data.
- Jobs: templates for `itx/jobapplications` (set `webconsulting/desiderio-jobs`),
  the fields "Employer" and "Employer website" on a job, and schema.org
  `JobPosting` data on its detail page.
- Member area: templates for `in2code/femanager` 14 (set
  `webconsulting/desiderio-members`) for registration, confirmation, profile,
  directory and mails in four languages.
- Documentation for member areas and protected downloads.

### Changed

- `d:molecule.pagination` takes `pageArgument` for plugins whose page argument
  is not called `currentPage`.

### Fixed

- Search: a request that is too long for an address goes to Solr as POST.
  Before, many filters ended in an error.
- Search results mark terms of up to three letters as whole words only: "AI" no
  longer lights up in "main".
- The search field of the results page keeps its icon and its line on phones.
- `desiderio:login:seed-pages` sends members back to the protected page they
  asked for. A second run corrects login elements that still hold the old
  redirect settings.
- File lists show the title and description of a file instead of its name.
- Text of a record in `.prose` (news, blog, comments, addresses, events) keeps
  the space between its paragraphs and the markers of its lists.

## [4.44.1] — 2026-12-19

### Fixed

- Demo content, fixtures and the showcase state the current numbers: 66
  components, 19 of them atoms.
- A code block or card keeps its bottom outline when the next section joins
  it (`space_before_class = joined`).

## [4.44.0] — 2026-12-19

### Added

- Shadcn-styled templates for the TYPO3 Form Framework and for the frontend
  login (EXT:felogin), including password recovery and validation messages.
  Both belong to the base set and need no extra configuration.
- `desiderio:login:seed-pages` sets up a login area for website users: login
  page, protected member page, user folder and group, in four languages. The
  settings `desiderio.login.pageId` and `desiderio.login.memberPageId` show a
  person icon in the header; they are empty by default.
- `Configuration/Yaml/FormControls.yaml`: the generator writes the class
  recipes for text fields, selects, text areas, uploads and form buttons, so
  Form Framework fields look like `d:atom.input` and its siblings.
- `id` and `attributes` on `d:atom.input`, `d:atom.select` and
  `d:atom.textarea`; `attributes` on `d:atom.avatar`, `d:molecule.alert` and
  `d:molecule.table`; `role` on `d:molecule.alert`; `scope` on
  `d:molecule.tableCell` for header cells.
- Link variants `title` and `action`, and the `linkRow` slot of
  `d:atom.controlClass` for archive and facet rows.
- `Solr/Partials/Result/TypeLabel.html`: override this one file to name
  further index types.
- Documentation: how to add a language, with the plural forms of TYPO3 14.
- A unit test that fails when an element or extension template draws its own
  table, card or icon instead of calling the component.

### Changed

- Content elements, page header, cookie notice and the templates for Solr,
  News, Powermail and Blog take buttons, fields, cards, badges, alerts,
  tables and icons from the component library. The integrations retain their
  own routing, form binding, validation and JavaScript hooks. No content
  migration is needed.
- The card surface is defined once. An element that emphasises one card only
  adds its accent.

### Removed

- `d:atom.searchInput`. Use `d:atom.input type="search"`; it has the same
  height, border and focus ring.
- 60 labels that no template used or that existed twice. `locallang.xlf` has
  68 labels left to translate.

### Fixed

- `desiderio:templates:lint` no longer calls `f:security.*` deprecated. TYPO3
  14 supports these ViewHelpers.
- The alert element no longer stacks its icon and close button above the text.
- Sidebars, the Powermail captcha image and three item labels had English
  names in every language. The Chinese label of the review links read as if the
  platform were a number.

### Upgrade notes

- Projects that override `Solr/Partials/Result/Document.html` should drop the
  copy or adopt the new card and badge atoms: the CSS that styled the former
  markup is gone.

## [4.43.3] — 2026-12-19

### Fixed

- The writing skills section of the skills hub credits Felicity Brand alongside Mathias Bolt Lesniak and names the TYPO3 Association as publisher of the seven prompts.

## [4.43.2] — 2026-12-19

### Fixed

- The skills hub no longer puts the seven TYPO3 Association writing skills under CC BY-SA 4.0: only webconsulting’s own content is CC BY-SA, those skills stay under the original guide’s CC BY 4.0 and the 20 vendored skills keep their own licences.

## [4.43.1] — 2026-12-19

### Fixed

- The picture credits of the European Civilization Atlas carry the Copernicus WorldDEM™-90 liability sentence next to its notice, as the licence asks.

## [4.43.0] — 2026-12-19

### Added

- A fifth software product: `/software/civilization-atlas` presents the European Civilization Atlas (Beta), 29 strategy-game maps of Europe from official open data on atlas.webconsulting.at. Ten screenshots of the start page and the Austrian atlas, the Atlas in figures, the five yields, the Austrian atlas as an example, a beta note, the credits of every data source and a thank-you to Andrej Karpathy for usaciv. The Software hub and the "Everything in this lab" card count five products.
- Technical features opens with a hero, explains in four cards why Content Blocks and typed Fluid components pay off and shows a whole element built from components.

### Changed

- The Software hub says the four apps run on Next.js and PostgreSQL and the Atlas is a static site.

## [4.42.3] — 2026-12-19

### Added

- The agentic skills hub shows eight writing skills and credits Mathias Bolt Lesniak's AI-assisted writing workflows. The hub counts 69 skills.

## [4.42.2] — 2026-12-18

### Changed

- The TYPO3 v14 strategy page now opens with ten practical decisions. It explains the plans for editing individual elements through chat and giving agents scoped access to every interface action. A translation example shows how to resume interrupted work.
- Keep the ten lab areas in the comparison table and link each decision to examples, sources or tests. Update the capture headings for the overview film.

## [4.42.1] — 2026-12-14

### Fixed

- Omit the blank space left by empty section tabs and sitemap grids. Keep active tabs, standalone sitemap headings and Visual Editor controls available.

## [4.42.0] — 2026-12-13

### Fixed

- Show a single confirmation heading on newly seeded Powermail thank-you pages.
- Give wrapped feature tabs their own touch targets so adjacent rows no longer overlap.
- Emit absolute URLs for the fallback Open Graph and Twitter card images so link previews can fetch them.
- Increase contrast for text on dark-mode primary buttons in the ten generated presets.
- Choose screenshots in alternating feature rows by rendered width and device pixel ratio. Small screens can load a 320, 480 or 640 pixel image while larger displays retain the high-resolution versions.
- Keep focus on a table or plot when the viewport widens. Once the content fits, it leaves the tab order until it overflows again.
- Omit empty regions, tables and controls from 38 content elements when the editor has not yet entered any content. The Visual Editor retains the editable fields.
- Show search categories without links as text and link the style guide examples to the corresponding content chapters.

- Hyphenate long compounds in page and section headings on phones instead of cutting them off at the edge of the page ("Datenschutzerklärung", "Barrierefreiheitsprüfungen"). Applies to `h1` and `h2` up to 640px and to words of 16 letters or more; a browser that cannot limit hyphenation that way breaks the word without a hyphen.
- Keep sections at full contrast while they rise into view. The rise follows the scroll position, and its fade left the first lines of a section almost invisible for as long as a reader stopped scrolling there (1.02:1 measured). Sections now only move.
- Make chart plots that scroll sideways on narrow screens reachable by keyboard (chart, area, bar, contribution, heatmap, line, sparkline, stacked bar, metric dashboard) and give them a shared focus ring. A plot is a tab stop only while it scrolls, so wide screens gain no extra stops. Rich text tables and the shared table that scroll inside their frame behave the same way.
- Fall back to the intended labels when optional fields are empty: navigation, footer and region labels, iframe titles, search labels, table captions and image alternative texts no longer render empty. The new `dv:fallback` ViewHelper treats blank strings like `null`; `f:or` only replaces `null`, while TYPO3 hands empty fields and missing alternative texts to Fluid as `''`. Class modifiers and column counts use it too, so an empty value no longer leaves `grid--cols-` behind.
- Accept only absolute http(s) URLs as embed sources in the video and map elements (`dv:embedUrl`). The video testimonial renders no frame without such a URL.
- Render the gallery without items instead of failing, and skip empty headings, quotes and figures in article hero, case study, compare, footer, founder quote, video embed and privacy notice.
- Leave out what lost its content: the gallery and the logo carousel without any picture (no empty focusable region), the social links and the utility bar without any linked entry (no empty navigation landmark), logos without a file. The new `dv:anyWith` ViewHelper tells whether any entry of a collection has its link or file. A list or navigation without a single element inside is hidden for everyone, including screen readers.
- Show a pagination entry without a link (the ellipsis between two page ranges) as text instead of dropping it and leaving an empty list item.
- Show the deadline of the countdown hero in the page language ("31. März 2027, 23:59") instead of a fixed English date format.
- Use valid ARIA roles: carousel slides in the review and testimonial carousel are plain groups, and the testimonial wall wraps each figure in its list item.
- Let long words in the feature matrix wrap on phones (German, Hungarian), so the table needs no sideways scrolling there.

### Added

- Functional test that renders all 244 content elements filled, empty and without files and links, and checks each render for unresolved Fluid, duplicate ids, dangling ARIA references, missing alt attributes, empty headings, blank landmark labels, frames without a title or source, unsafe frame sources, cut-off class names, empty list items and, where the record has content, empty landmarks and empty tab stops.
- Unit tests that render `dv:fallback`, `dv:embedUrl` and `dv:anyWith` through Fluid and check that editor text is escaped exactly once.

## [4.41.2] — 2026-12-13

### Fixed

- Adapt the Dev Companion and T3 Ops diagrams to the selected light or dark theme.
- Keep video frames visible under native playback controls.
- Show Visual Editor insertion points in empty page regions.

## [4.41.1] — 2026-12-13

### Fixed

- Route all content element links and buttons through the shared atoms. Preserve native keyboard controls, custom styling and Visual Editor row markers. Keep the complete TYPO3 link for each gallery image.
- Improve focus rings, chart series and sidebar contrast across light and dark presets.
- Remove an unused Blog namespace and update the functional test configuration for PHPUnit 13.

## [4.41.0] — 2026-12-13

### Added

- The Image atom supports TYPO3 file references, responsive image candidates and crop variants alongside existing URL calls.
- File and Typolink atoms use TYPO3's link generation. Button and Link accept a complete TypolinkParameter as an alternative to href.
- Shared SearchInput and DismissButton components bring the library to 67 components.

### Changed

- The content elements share density-aware spacing for related content, grids and groups. TYPO3 frame settings still control the outer margins.
- File downloads use FAL metadata for the size when the editor leaves it empty.

## [4.40.0] — 2026-12-09

### Fixed

- Rich text while editing matches the published page in both the Visual Editor and the backend form: `Build/Scripts/lib/richtext-css.mjs` generates editing copies of rich-text rules for CKEditor's DOM (`desiderio.css` and each content block's `frontend.css`), `25-richtext-editing.css` resets CKEditor's content defaults and keeps list markers on the same line as `.ck-list-bogus-paragraph`, `28-richtext-defaults.css` supplies zero-specificity shared heading and table defaults, `rte-contents-desiderio.css` and `rte-contents-classic.css` style the backend RTE presets in light and dark mode, and `stored-markup-plugin.js` keeps `<em>` and omits `data-list-item-id` on save.

- Demo photos: 77 stock photographs whose photographer and photo page were never recorded are removed, among them 43 portraits of real people that the starter sites, testimonials, profile headers and avatars showed next to invented names, roles and quotes. Portrait and avatar fields now take the generated cast in `Resources/Public/Styleguide/People/` (`StyleguidePortraitAssets`), and the fixtures that used the other photos take generated images from `Styleguide/Library/`. The profile header and testimonial examples are now Isabel Martin, a member of the cast. The 14 remaining Unsplash photos carry their photographer and photo page in every fixture and file reference (`ShowcaseBlocks::UNSPLASH_CREDITS`) instead of the wrong "collection #25880" credit. `Build/Scripts/fetch-unsplash-portraits.php` is gone. The AI notice above the footer says, in English, German, Hungarian and Chinese, that names and quotes in the demo content are invented, that the people in the stock photographs have no connection to them, and that the films are narrated by a synthetic voice.

- The product film's music is no longer generated by ElevenLabs Music: the film's own code synthesises the bed (`Build/Film/music/synthesiser.mjs`, plain JavaScript, no sample, no network), `render-film.mjs` makes it at the film's length, measures it with `Build/Film/music/check.mjs` and mixes it at the same level, ducking and fades as before; picture and narration are unchanged. `generate-film-audio.mjs` makes only the narration. The 14 voice takes (`voice-*.mp3`) are no longer part of the repository and are listed in `.gitignore`. `THIRD_PARTY_NOTICES.md` now lists every generated asset with its service and the terms that cover it.

- Remix Icon is back on 4.8.0, its last Apache-2.0 release, and pinned there. 4.9.0 changed the library's licence to the "Remix Icon License v1.0", whose restrictions (no standalone sale, no competing icon library, no logo use) cannot be combined with the GPL, and the bundled font had carried that licence in a file named `LICENSE-APACHE-2.0.txt`. Font, stylesheet and licence text are re-synced from 4.8.0. No Desiderio template or setting uses one of the 41 glyphs that exist only in 4.9.

### Added

- The Themes page shows the two menu options of the create page on ui.shadcn.com. Every preset card and every row of the comparison table states the preset's **Menu** (Default or Inverted, Solid or Translucent) and **Menu accent** (Subtle or Bold), read from the same class that writes the body tag (`MenuAppearance`), so the page says what a site on that preset renders. A new section below the table has the two controls of the create page next to a menu specimen: choosing a value sets `data-menu-color` / `data-menu-accent` on the page, and the specimen and the real navigation follow. Nothing is stored, and without JavaScript the controls stay hidden. Labels in en, de, zh and hu.
- `d-menu-row`: a menu row for menus without a stylesheet of their own (resting ink, highlight, current choice, focus ring), reading the menu tokens.

### Changed

- Powermail fields show their help text. A field's description used to be a tooltip on its label, which touch screens and most screen readers never showed. It is now a line below the control (`Partials/Form/FieldDescription.html`, with the id Powermail's own templates use), and every control of the field points at it with `aria-describedby` through the new `di:powermail.describedBy` ViewHelper, next to the error message the validation adds there. Checkbox and radio groups do the same. A field without a description renders exactly as before.
- Powermail 14.3: the form and the confirmation's submit form pass `requestToken`, so the new request-token option (off by default) can be turned on; the upload field's kept file carries `respectSubmittedDataValue="false"`, so an upload survives a failed validation with its name. Both attributes are harmless on earlier 14.x releases.
- Three more menus are menu surfaces and follow `desiderio.shadcn.menuColor` and `desiderio.shadcn.menuAccent`: the submenu of the Dropdown navbar element, Solr's sorting menu and Solr's search suggestions. Until now only the menus of the site header did. With the default options they look as before, except that the sorting menu takes the theme's corner radius and marks the current sorting with the accent pair instead of the muted one.
- Not changed, on purpose: navigation that sits in the page instead of opening over it (the Navbar, Icon navbar, Tabbed navbar, Mobile navbar, Sidebar navbar and Mega menu elements). The two options are about menus that pop over the page, as on the create page.

## [4.39.0] — 2026-11-22

### Fixed

- A page's theme preset (`pages.tx_desiderio_shadcn_preset`) now applies in every language. The field had no `l10n_mode`, so a translation kept its own value from the moment it was created — usually empty — and the body tag, which reads the preset through the translated rootline, fell back to the site setting: the showcase rendered preset b0 at `/` and lagoon at `/de/`, `/zh/` and `/hu/`, and every chapter with its own preset lost it in the other languages. The field is `l10n_mode` exclude now, like the screen-reader-only title: TYPO3 copies the default language's value to the translations when a page is saved or translated, and the backend no longer offers the field on a translation. The field description says so in en, de, zh and hu.

### Added

- `desiderio:theme:sync-translations [--dry-run]` repairs pages translated before this release: it lists every live translation whose theme fields (all `tx_desiderio_*` page fields with `l10n_mode` exclude: the preset and the screen-reader-only title) differ from its default page, and hands those default pages to the DataHandler, which copies the fields the same way a save does. Hidden translations are included, deleted ones and workspace versions are not; a second run finds nothing. Run it once after the update and flush the page cache. On the lab showcase it fixed 45 values on 15 pages in 41 s.

## [4.38.0] — 2026-11-21

### Added

- `dv:imageSrcset` ViewHelper: the `srcset` of an `f:image` call — the same picture, crop and file format at 1x, 1.5x and 2x of the size the call asks for (`maxWidth`/`maxHeight`, or `width`/`height` with `c`/`m`). It never asks for more pixels than the (cropped) source has, lists each file once with its real width (`w`, with a `sizes` attribute) or its real density (`descriptor: 'x'`), resolves Extbase file references like `f:image`, and returns nothing for SVG or when there is only one file, so `f:image` drops the attribute. The 1x entry is the same processed file as `src`; `width`, `height`, lazy loading, the WebP conversion and the Visual Editor's image overlay stay as they were.
- `d:molecule.figure` takes `sizes`; with it the image lists file widths, without it pixel densities.

### Fixed

- Pictures were soft on screens with a pixel ratio of 2: `f:image` rendered one file of about the box's size, and the browser upscaled it. The text-and-media element showed media beside the text as a 640 px file for a 592 px box (358 px on phones), so screenshots with small UI text — all ten on the Netresearch talk pages — looked blurred. It now offers 640, 960 and 1280 px (above or below the text: 1216, 1824 and 2432 px) with `sizes` that follow its grid; a 2x desktop takes 1280 px, a 2x phone 960 px, a 1x screen the same file as before. The lightbox keeps its 1920 px file.
- The same cause, found by measuring every element preview at 1440 and 1920 px: about-us, article-hero, awards, brand-story, card-overlay, case-study-card (picture and logo), case-study-featured (picture and logo), case-study-grid, client-list, company-culture, contact-split, cta-with-image, demo-request, download-form, feature-bento, footer-app-links (its QR code was 120 px for a box of 128–192 px), gallery (stage and thumbnails), hero-asymmetric, hero-carousel, how-to-steps, infographic, investor-grid, logo-grid, partner-grid, press-mentions, pricing-enterprise, product-card, product-comparison, product-feature, product-gallery, product-grid, product-hero, product-specs, rating-display, team and team-with-bio (figure), team-member and testimonial-featured (logo) now carry a srcset and `sizes` from their measured box. Where the old size was smaller than the box itself (article-hero, feature-bento, investor-grid, pricing-enterprise, product-specs) the 1x size now matches the box. Large pictures (card-overlay, gallery, article-hero) also offer a half-size file, so phones load less than before.
- Classic content (Text & Media, Text & Images, Images) offers 0.5x to 2x of its 1200/1440 px with `sizes` by position and number of files; the blog's featured images had a `sizes` attribute without a srcset and now get one.
- The gallery and product-gallery browsers swap the stage picture's `srcset` with its `src`, so a thumbnail click shows the chosen picture on every screen.

Left as they were, on purpose: elements whose single file already covers a pixel ratio of 2 (feature-split, feature-highlight, feature-image, feature-tabs, feature-accordion, feature-alternating, blog-teasers, certifications, content-carousel, hero-app, hero-illustration, hero-saas, hero-product, logo-carousel, logo-cloud), full-bleed hero and banner photos whose source is the limit (hero, hero-stacked, hero-parallax, header-banner, team-cta), the existing hand-written 1x/2x lists (avatars, cards, team), CSS background images, video posters, the backend previews and EXT:news templates (sizes come from news settings; no lab page to verify them).

## [4.37.0] — 2026-11-21

### Changed

- `/ai/ai-assistant` now presents the backend chat this lab runs: **nr-mcp-agent by Netresearch DTT GmbH**, on their nr-llm, in the lab's shadcn/ui skin. The page names and credits Netresearch in the hero, badge, credits and call to action, links `github.com/netresearch/t3x-nr-mcp-agent` and the Netresearch talk pages, says what the chat does here (questions in natural language, tools with approval cards, an activity trace, kept conversations, usage and cost in nr-llm), what webconsulting adds (the skin by CSS only, a configuration seed, the workers in the container) and its limits. Four new live screenshots (start, approval, activity, toolbar) replace the five of the retired `webconsulting/typo3-ai-assistant`, whose install snippet and repository link are gone from every showcase page. The slug stays, so links, menus and translations keep working; title and navigation title read “AI chat by Netresearch”. The AI hub, nr-llm and MCP Server pages follow the new wording, and the nr-llm facts name version 0.51 on PHP 8.5.
- `{{page:<slug>|<fallback>}}` placeholders link the first slug a page answers, for pages another package may not have created (the Netresearch talk).
- Powermail forms show server-side errors that carry no field marker (a failed CAPTCHA) also when the client-side error summary is switched off; the form renders `Misc/FormError` always. This was a patch in the lab until now.

- Requires `praetorius/vite-asset-collector` `^2.0.1` (was `^1.18`). Both page shells (`Layouts/Pages/Default`, `Pages/ElementPreview`) add `Main.entry.css` with `<vite:asset.css priority="{false}"/>` and `<vite:asset.font preload="{false}"/>`. 2.x adds entry CSS with priority by default, which would move it in front of `page.includeCSS` (the Corporate preset, site package overrides) and change which rules win; and it preloads every woff2 file the CSS references, 22 font subsets that browsers otherwise fetch only for their unicode-range. Cascade and font loading stay as they were with 1.x. Asset identifiers in the AssetCollector changed (`vite:<uri>`).
- Manifest keys must be the unresolved `vendor/` paths of an extension: 2.x no longer falls back to the symlink target. `vite-plugin-typo3` 3.x sets `resolve.preserveSymlinks` and builds such keys, also for a package linked into `vendor/` from a development clone.

## [4.36.0] — 2026-11-08

### Added

- Collection row markers for the Visual Editor: every `<f:for>` over a Content Block Collection marks each entry's root element with `f:mark.item` (Visual Editor Enhancements 1.6+), so the editor highlights, dims and — from Visual Editor Enhancements 1.7 — offers row controls on the page. 185 of 189 collection loops in 156 elements carry markers (149 HTML roots, 39 component roots, 2 of them merged with existing `attributes`), including the 13 loops over nested Collections; 4 loops without one element per entry are listed exceptions with reasons (chart, chart-contribution and chart-donut computation/JSON loops, the gallery's featured view). Outside edit mode the marker renders nothing: all 263 element previews render byte-identical to 4.34.1 (checked before this branch was rebased onto 4.35.0).
- `Build/Scripts/codemod-collection-markers.php` adds missing markers (`--dry-run`, `--check`; idempotent) with the rules in `Classes/Templates/CollectionMarker`; `ContentBlockCollectionMarkerTest` gates every loop. Guide: Developer → Collection row markers.
- `CheckedListItem`, `TableRow`, `TableCell`, `FeatureItem`, `TabsTrigger` and `TabsContent` accept an `attributes` argument and spread it onto their root tag, like `Card`.

### Changed

- Requires `webconsulting/visual-editor-enhancements` `^1.6` (was `^0.8 || ^1.0`). Where that extension is not loaded, desiderio registers a stand-in `f:mark.item` that renders nothing, so templates never meet an unknown ViewHelper.
## [4.35.0] — 2026-11-08

### Added

- `/ai/agentic-skills` rebuilt around twelve skill groups. The hub reads short first: the ten superfeature skills as its second element (each opens the skill search), what a skill is and why it helps, the community talks the skills build on (MTUG and TYPO3camp München, credited and linked to their slides), three ways to install and call a skill, calling by name versus pasting a SKILL.md link, and the TYPO3 Dev Companion. Twelve group pages show three or four skills each: what you can do, what is cool, why to use it, how to call it, and an invitation to improve them.
- TYPO3 Dev Companion section with Benjamin Kott’s diagram from his article on news.typo3.com, redrawn in TYPO3 colours with a typo3-skills card. The credit “Original diagram © Benjamin Kott” is part of the image and opens the text below it; title, alt text and description name him too.
- Retired showcase pages: `StyleguideShowcasePages::retiredPages()` names pages that gave way to others. The seeder deletes them with their translations and content, writes regex redirects to the successor’s anchor in every language and re-points TYPO3’s own slug redirects. The ten one-skill pages now lead to their group pages. A page of another package that leads a showcase page’s children (the skill search) stays first.
- Element anchors: `tt_content.tx_desiderio_anchor` (Appearance tab) renders a readable anchor such as `#pricing` next to `#c345`, the same in every language.
- Optional TYPO3 trademark notice under the footer (`desiderio.footer.trademarkNotice`, off by default), marked `data-trademark-notice` so a site-wide notice does not repeat it. Words only, never the logo. Labels in English, German, Chinese and Hungarian.
- MedAtlas Austria: how a system connects through the open API (OpenAPI 3.1, a Bearer key, rate limits, JSON errors, CSV and Excel), a request with its spreadsheet export, why the numbers are useful, and five reasons AI agents answer better with it.

### Changed

- Documentation covers the trademark notice setting, the Anchor field, anchors and queries after `{{page:}}` placeholders, and retired showcase pages.

## [4.34.1] — 2026-11-07

### Changed

- Three live screenshots recaptured with Visual Editor Enhancements 1.6.1: the Entries inspector, the connected translation and the tray layout now show the entry count alone for lists without a limit ("3" instead of "3 / 99999") and the accordion titles in their multi-line field. The Packages overview, the Suite Companion page and `/features/visual-editor` reference the new files; the old files are removed. Text and alt text are unchanged.

## [4.34.0] — 2026-11-07

### Changed

- Visual Editor Enhancements product page follows release 1.6: Add entry in the element toolbar, the Entries inspector (rename, reorder, show or hide, insert after, remove), small hover labels on toolbar buttons, translations with per-language visibility and three panel layouts. Copy keeps the words “Entries”, “Add entry” and “New entries start hidden”.
- Inline records showcase (`/content-types/visual-editor-inline`) explains what saves immediately (adding, removing, moving) and what saves with the page (titles, visibility).
- Live screenshots recaptured with Visual Editor Enhancements 1.6.0: Entries inspector, entry form and field settings, plus three new shots (Add entry with its label, a connected translation, the tray layout). The Packages overview and the Suite Companion page use the new Entries screenshot.

### Added

- `Build/Scripts/capture-visual-editor-entries.mjs` finds the accordion by its content type instead of a fixed uid, accepts the lab runtime suite's disposable session (`VE_STATE`) and takes the six 1.6 shots (`--only=` selects some). `refresh-feature-screenshots.php` accepts the six `feature-visual-editor-*` entries shots for in-place swaps.

## [4.33.0] — 2026-11-07

### Added

- Packages overview and an independent Suite Companion page for buyers of the official TYPO3 Suite. Public software stays free; the optional add-on uses annual Studio support at €590 plus VAT. Both pages disclose that these are webconsulting offers, not official products of TYPO3 GmbH or the TYPO3 Association.
- Year-end campaign: one 60-minute onboarding session for verified Suite buyers with annual Studio, requested by 31 December 2026 and held by 31 March 2027. Existing annual Studio customers qualify without paying twice. Native content scheduling expires the promotion at midnight in Vienna; the starter content builder now preserves nonnegative integer starttime/endtime values.

### Changed

- Main navigation labels the audience overview “Packages”, retaining `/target-groups/` and the existing audience pages.
- Plan enquiries go to the real webconsulting contact page instead of the bundled demo lead form with example recipients.

## [4.32.0] — 2026-11-06

### Added

- Video Feature Section supports up to ten WebVTT caption tracks. Name files with a language suffix (`film.en.vtt`, `film.de.vtt`, `film.zh.vtt`, `film.hu.vtt`); the player labels each track in its own language and selects the page language by default. Existing single-track videos remain supported.
- Visual Editor Enhancements product page explains the Entries panel, contextual entry editing and field settings, with three live screenshots, setup instructions and the distinction between immediate entry changes and field changes saved with the page. `Build/Scripts/capture-visual-editor-entries.mjs` reproduces the screenshots using a disposable English backend session.

## [4.31.0] — 2026-11-05

### Added

- Hidden, non-searchable `/content-types/visual-editor-inline` showcase with 23 blocks: shared child tables, compact and spacious lists, RTE, nested tables and pricing, plus media fallbacks. Prices read from `ShowcasePricing`. The page enables the collection feature through its stable TSconfig switch; anonymous rendering needs no editor features.
- Optional `noSearch` showcase page attribute, persisted by targeted seeding. Read-only `Build/Scripts/audit-collection-limits.php` reports actual child counts, language coverage and SQL before enabling collection limits.

### Fixed

- Normalize `minItems`/`maxItems` in 130 Content Block YAML files to the lowercase keys the installed parser supports. No configured values were lowered. Five File fields declared `required: true`, which the File parser also ignores; after a separate FAL audit these now use `minitems: 1`, including the required gallery image. Audit existing content on each installation before upgrading: this activates backend validation previously ignored by Content Blocks.

## [4.30.0] — 2026-11-05

### Added

- `desiderio:styleguide:seed --pages=<list>` reseeds only the named pages: comma-separated page uids or slugs as the seeder writes them (`/pricing/how-we-earn`, `pricing/how-we-earn/`, `content-types/hero-landing-intros`, `home` or `/` for the parent page; a URL with the site base path works too). Only those pages are written and refilled; every other page is looked up so links still resolve, and the run fails before writing when a selector matches no page (it lists the valid slugs) or when a page the selection needs does not exist yet. The Powermail and news demos, the legacy page cleanup and the menu placement are skipped; blog relations, adopted heroes, menu texts and former-slug redirects are written for selected pages only. `--dry-run` lists the selection with element counts, and the last line `Reseeded pages: <uids>` feeds `sitepackage:content:translate --pages=<uids>`, since reseeding a page removes its translated content. A production runner reseeds the changed pages in minutes instead of a three-hour full reseed and translate. Without `--pages` the command behaves as before.

## [4.29.1] — 2026-11-05

### Fixed

- The old dark pricing screenshot `frontend-pricing-midnight-dark-87c4160e.png` showed the retired plans (Pro €49, Agency €149). Five element fixtures (gallery, product gallery, hero carousel, download form, content carousel) now show the current dark pricing screenshot, the case-study grid the dark contact form; the capture script no longer makes the old shot, the file is deleted, and `RetiredScreenshotTest` keeps its name out of every source.
- Copy the content audit flagged on the Desiderio site: the design system page title fits 50 characters, its call to action has seven words, two alt texts and the plans sentence of the news demo are shorter.

### Added

- `.github/FUNDING.yml`: GitHub shows a "Sponsor" button that leads to the How we earn page (Supporter, sponsored features, plans, Care). GitHub Sponsors stays a prepared comment until the owner has enrolled; `FundingFileTest` checks both.

## [4.29.0] — 2026-11-05

### Added

- A **How we earn** page (`/pricing/how-we-earn`, "Free software, paid care") that explains the open-source model: the four ways to work with us, what is always free and what costs our time, where the money goes, Care, Supporter, the sponsored feature and an honest FAQ, with a generated hero photo.
- **Care** (€390 a month per live site), **Supporter** (€190 a year) and **sponsored features** (from €1,290) in the price source `ShowcasePricing`, together with `ways()`, `alwaysFree()`, `costsMoney()`, `modelFaq()`, `modelSentence()`, `service()` and the seller constants, so every page reads its prices and model copy from one place.
- The talk page `/usability-slogans` is back, restored under Resources.
- A two-tier free/paid section (`pricingtwotier`) on the model page and the audience pages, replacing the pro-and-con compare.
- `feature-numbered` renders two columns for four or ten items (template and CSS, no schema change).
- Unit tests for the price source, the pricing pages, the audience pages, the talk page and the home page.

### Changed

- The home page is trimmed to 15 sections with the model block and a link to the lab page; the films, the other sites and the sample quotes moved off it.
- The Resources hub is now "Lab and resources" with the lab cards and the other sites.
- The target-group hub and the three audience pages carry the model block, "Your path with Desiderio" and "What you pay, what you get".
- The pricing page gets a Care block, eight service cards including the sponsored feature, "Other ways to support", the FAQ entries "Why is Desiderio free?" and "Who sends the invoice?", and the hero line "Paid plans add our time".
- The order page names webconsulting GmbH as the seller; support hours cost €690 for 5 hours.
- The dark-mode pricing screenshot shows the current plans.
- The tech facts page carries the components and speed blocks, the product hub the integrations block.

### Fixed

- Prices typed by hand on the tech facts and pricing pages now come from the price source.
- The `message-circle` icon replaces the missing `lightbulb` on the feature card.
- A stale comment in a functional test.

## [4.28.0] — 2026-11-04

### Added

- A **Software** section on the Desiderio site, between "AI and agents" and the audience pages: a hub (`/software`, "Software by webconsulting", two-column product cards, a generated hero photo) and four product pages from the showcase generator, T3 Ops (`/software/t3-ops`), Ledger (`/software/ledger`), MedAtlas Austria (`/software/medatlas`) and CapexOne Plus (`/software/capex-one`), each with a hero, a problem block, a screenshot tour of the running product, benefits, product-specific sections, FAQ and CTA. The screenshots come from the products' demo instances with fictional data only (`Build/Data/feature-screenshots.software-*.json`, captured by the new `Build/Scripts/capture-app-screenshots.mjs`, which signs in with credentials from environment variables).
- An **Agentic skills** entry in the AI section (`/ai/agentic-skills`, first in "Skills and safety") with ten skill detail pages below it (`ShowcaseSkillPages`) on one shared outline: trigger phrases, prerequisites, commands and quotes from the skills' own SKILL.md files, with credits for the vendored skills.
- Showcase definitions can carry extra `sections` (a feature definition renders them between the benefits and the FAQ, a hub before its CTA), a category can set its `columns`, and seeded elements may set the shared appearance fields (`frame_class`, the spacing, `layout`) although no block declares them.
- Home page: a "Strategy 2026–2030" checklist with the five points (shared with the strategy page through `ShowcaseStrategyPages::fivePoints()`), a "Not only TYPO3" bar saying the strategy is the standard for everything we build, and "Everything in this lab" category cards with live counts. The strategy page gets the "Not only TYPO3" highlight and "The floor under the five points" with eight standards.
- The Video Feature Section has a `variant` select: `portrait` puts a 9:16 click-to-play player beside the text column (the lab uses it for Kurt's five-minute usability-slogans talk on the home page); `default` renders as before.
- Strategy page stills (`Build/Data/feature-screenshots.strategy.json`) for the strategy film.

### Changed

- The product film is rendered on the new `mesh` background with the frame sheen (`Build/Film/backgrounds.mjs`, shared with the lab's film pipeline); scenes, narration and timing are unchanged. `Build/Scripts/render-film.mjs` serves `.mjs` modules with the right content type.
- A copy pass over the new pages: one wording of the strategy line (`ShowcaseStrategyPages::standardLine()`), "11 AI tools" on the AI hub, a shorter credits heading, fewer copy-lint warnings.
- Layout: chart bars and donut segments on the primary surface take their colour from the band ink, so they stay readable in dark mode; the CapexOne and Ledger grids have no orphan cells; skill pages with one screenshot use a full-width text-and-media block instead of a one-image gallery.

### Fixed

- The 4.27.4 tag still declared 4.27.3 in `ext_emconf.php` and `composer.json`; both say 4.28.0 now.
- Code style in four test files that `cgl:check` flagged.

## [4.27.3] — 2026-10-27

### Removed

- Remove the home-page mega menu. The site's root page now uses the same three-level main menu as every other page, including its "More" overflow. Gone with it: the `d:organism.megaMenu` component, the `desiderio.navigation.megaMenu` site setting, and the note `desiderio:styleguide:seed` wrote under the home page's product film. The Mega Menu Panel content element is unchanged.

## [4.27.2] — 2026-10-27

### Fixed

- A required Powermail checkbox or radio group now shows the page's translated required message when nothing is selected. Its value stays nonempty either way, so the validator used to skip its own message and show the browser's instead (German on an English page, for example).

## [4.27.1] — 2026-10-26

### Changed

- Slim the home page's mega menu down: only the feature card at the top of each panel keeps its abstract, the subpages below it are title-only links. Every subpage used to carry its own two-line description, which made the Website tools panel (20 subpages) almost 500px tall and the menu hard to scan. The burger accordion follows, and the seeded note under the home page's product film now says what the menu shows (English, German, Chinese and Hungarian).

### Fixed

- Keep the home page's mega menu on one row. It had no overflow handling, so between 1025px and about 1450px the six first-level pages of the lab wrapped onto a second row and doubled the header's height. The triggers that do not fit now leave the row for a trailing "More" trigger, as in the main menu on every other page; its panel lists those pages and their subpages, in menu order. It shows only when something overflows and never in the burger menu.

## [4.27.0] — 2026-10-26

### Added

- Add four feature pages below /features/, in the shape of the other tool pages (hero, problem, screenshot tour, benefits, FAQ, install, thanks, call to action), each with live screenshots from the TYPO3 v14 lab:
  - **Innesto**: the 19 grafted shadcn/ui, Magic UI and blocks.so elements, the content wizard, dark mode, and `innesto:add`.
  - **News**: Desiderio's templates for EXT:news (list with page numbers, article, record form, dark mode). Thanks Georg Ringer.
  - **Context Edit Records**: editing news, pages and addresses in the TYPO3 v14 side panel next to the Records list. Thanks Georg Ringer.
  - **nr-vault**: the Secrets module, the security readiness check, and the hash-chained audit log, without any secret value. Thanks Netresearch DTT GmbH.
- Add the capture spec for their 14 screenshots (`Build/Data/feature-screenshots.extension-pages.json`).

### Changed

- The website tools hub lists 17 tools: Innesto and News join the design systems, Context Edit Records joins editing and publishing, and nr-vault joins sign-in, payments and APIs.

## [4.26.2] — 2026-10-26

### Fixed

- Keep the page title of a page that opens with an adopted sales hero (the lab's Download page) for screen readers only, as intended: the check for the `tx_desiderio_h1_sronly` column looked at the values of a column map keyed by name, so it never matched and the page showed its title above the hero. The flag now also reaches the page's translations (the field is `l10n_mode` exclude and the direct update skipped them).

## [4.26.1] — 2026-10-26

### Fixed

- Remove the broken bits from the homepage film's narration. Six of its 14 voice takes ended on a stray fragment: given the next line as context, the voice started that line's first sound ("s", "f") after the sentence and the take stopped in the middle of it, so the film played a short hiss that broke off, half a second after "…from nothing.", "This is Desiderio.", "…before it ships." and three other lines (up to -13 dBFS, well above the music). `generate-film-audio.mjs` now finds such an ending (new `--trim` checks existing takes without the API) and writes where the speech ends into narration.json (`end`); `render-film.mjs` uses each take up to there, with a 30 ms fade. The soundtrack is otherwise sample-identical before AAC, the picture, captions and poster are unchanged (desiderio-film-ad4cf1bf.mp4).

## [4.26.0] — 2026-10-26

### Added

- Give the main menu a third level. A second-level page with subpages opens a flyout beside its dropdown (shadcn DropdownMenuSub look: same popover surface, radius, shadow and item highlight), on the left when the window's right edge is too close, and never taller than the window: long lists such as the 15 success stories scroll inside it. Every chevron is a disclosure button (click, Enter, Space); mouse users also get hover-open with hover intent and a safe pointer path, so moving diagonally into a flyout across neighbouring rows keeps it open. Escape closes the innermost level and returns focus to its chevron, an outside click closes all, focus leaving a branch closes it. The burger menu and the Priority+ "More" panel expand all three levels inline. `lib.desiderioPageDataProcessing` now reads `levels = 3`.
- Add a mega menu for the home page (`d:organism.megaMenu`, after the shadcn/ui NavigationMenu recipe). With the new site setting `desiderio.navigation.megaMenu = home`, the site's root page shows it in the header in place of the main menu: one trigger per first-level page, each opening a panel led by a feature card for the page (brand mark, title and abstract, across the top of the panel so it never stretches into an empty block beside a tall list), its subpages with their abstract as a two-line description, and their own subpages as compact links. The burger opens it as an accordion with the same summaries. Every other page renders none of its markup. Default `off`.
- Give the Video Feature Section an optional note below the video (`caption`, the shared column Video Embed already uses, so no schema change): one small, muted line with an info icon inside the film's own section, so no seam or section spacing separates it from the player. Labels in English, German, Chinese and Hungarian.
- Seed a short note about the mega menu as that line under the home page's product film when the site shows the mega menu there (`StyleguideShowcasePages::homeContentFor()`). The seeder reads the site's setting; installs without the mega menu never get it.
- Support the two menu options of the create page on ui.shadcn.com: site settings `desiderio.shadcn.menuColor` (`default`, `inverted`, `default-translucent`, `inverted-translucent`) and `desiderio.shadcn.menuAccent` (`subtle`, `bold`), both defaulting to `preset`, which decodes them from the preset's create code (`Classes/Theme/ShadcnPresetCode.php`, a port of shadcn's decoder: `b4hb38Fyj` has inverted menus, `b6G5977cw` translucent ones; house presets the defaults). They apply to the header dropdowns and flyouts, the mega menu and the language and colour-scheme menus, through `data-menu-color`/`data-menu-accent` on `<body>`. Inverted menus use the preset's real dark tokens, generated into `26-menu-surface-tokens.css` by `Build/Scripts/build-menu-surface-tokens.php`. Bold changes the highlight of menu items only, not the global `--accent`, which stays tuned for content boxes. Translucent menus move secondary text and focus rings towards the foreground, so they keep WCAG 2.2 AA over any backdrop, and the glass header moves its own blur behind its content so the menus blur the page and not just the header.

### Changed

- Name every menu entry by what it holds, on all three levels: first level "Elements and themes", "Website tools", "AI and agents", "For your team", "Pricing and plans", "News and demos"; tools say what they do and with which product ("Single sign-on with WorkOS", "Site search with Apache Solr", "AI model setup with nr-llm"); content-group pages say what their elements are for ("Hero sections and page intros"); the invented success stories start with "Example: ". Slugs and page titles stay. Every menu page gets an abstract, which the mega menu shows (content-group pages open with their element count).
- Thank Netresearch DTT GmbH on the pages of extensions that build on their work: AI Assistant grew out of nr-mcp-agent and runs on nr-llm; Skillflow, Skillspector and Image Workbench require nr-llm; Jev keeps its token in nr-vault; Agent Nexus, the Abilities Registry and the Desiderio styleguide can use nr-llm. Credits take an optional text of their own, which must still link the upstream project.
- Open the product film on a start card ("Desiderio in 90 seconds") instead of black and end on the plans card held still; the scenes, narration and music are unchanged, 1.5 s later (91.2 s in all). The film pipeline keeps the cards on a re-render.

- Draw each main-menu item with a submenu as one pill: label, 4px, a 12px chevron centred on the text, one shared hover, open and current background, and a clear gap to the next item (law of proximity, as shadcn's NavigationMenuTrigger). Link and chevron stay two controls; their focus rings sit inside the pill. preset-corporate keeps its text-only hover through `--d-nav-hover-bg`.

## [4.25.2] — 2026-10-26

### Changed

- Name the /features/desiderio page "Desiderio design system", like its sibling "Astryx design system": the menu entry, page title, hero badge and headline, meta description, abstract, benefits, install and closing headers now say design system instead of "Desiderio + Innesto". The hero says what it is (shadcn/ui for TYPO3 v14), and a new first FAQ answer explains what makes it a design system: one set of design tokens read by all 244 elements, 62 Fluid components, 15 presets and 5 icon libraries. The slug stays `/features/desiderio`; the hub card keeps "Desiderio + Innesto" as its product line.

## [4.25.1] — 2026-10-25

### Fixed

- Rank element library search results with equal scores deterministically. One exact keyword hit scores the same in every element that lists the term ("probestunde" scored booking, hero and CTA alike on the Yoga Fitness site, then fell back to alphabetical titles). Ties now follow the authored keyword order: the element whose primary keywords list the matched term earlier ranks first, then an element whose title matches, then catalogue order (the order the panel lists the elements). Scores, the matched set and the suggestions are unchanged; where scores differ, the score alone decides. Scores that differ only in float noise count as equal.
- Send the element library's category as its title. A provider's group went out as its key (`social-proof`, `magic-ui`), which the panel only disguised by title-casing every word; it is now the label the provider registered with `addTcaSelectItemGroup()` in the editor's language ("Vertrauen & Referenzen"). A site's own group from `elementLibrary.labels` is passed through as written.

## [4.25.0] — 2026-10-25

### Added

- Let a site's element library show only its own elements, in its own words. The site setting `elementLibrary.onlySeeded` lists only the elements with a demo record in the site's library folder and limits search, suggestions and "did you mean" to the same set. `elementLibrary.labels` names an XLIFF file whose `<cType>.title`, `.description`, `.short`, `.keywords` and `.group` units replace the provider's texts in the editor's language; missing units keep them. The category chips use the site's groups, the list is sorted by the site's titles, and the search indexes the site's texts in a cache entry keyed by the labels file and its modification times. Both settings default to the previous behaviour.
- Add a set `labels.xlf` (+ German) for the Desiderio site set, carrying the labels of the two new settings.

## [4.24.4] — 2026-10-24

### Changed

- Pin the asset toolchain to Node 26.12.1, npm 12.2.1 and Python 3.15.1; include Python in the font cache identity and pin pip 26.2.2. Refresh npm transitive locks and the CI-app build lock.
- Update PHP development tools to PHPUnit 13.4.3, PHPStan 2.3.1, PHP CS Fixer 3.95.27 and the current TYPO3 testing/coding standards. Migrate PHPUnit configuration and current coding conventions; retain both supported PHP CI lines.
- Rebuild every JS, CSS and font asset. The resulting assets remain byte-identical, with all 6,782 icon mappings, 6,156 frozen legacy mappings and strict raster goldens verified.


## [4.24.3] — 2026-10-23

### Fixed

- Update HugeIcons to 4.3.5 using two self-hosted BMP font shards. Preserve all 6,156 published class/codepoint mappings and the original MIT artwork for 32 removed names; expose all 6,782 current and compatible classes.
- Make icon mappings append-only, validate every generated WOFF2 glyph, fail on outlining errors, and invalidate the artwork cache when its sources or tools change.
- Include HugeIcons generation and mapping regressions in the regular asset build and CI checks.
- Canonicalize filled contour order so native macOS and Linux font builds are byte-identical, preserving geometry, winding, published mappings and rendered glyphs. Cover the real platform differences and hole winding with outlining regressions.
- Preserve published contour order for exactly equivalent unhinted glyphs, splitting aliases when needed; keep changed upstream artwork current and retain exact Linux legacy rasters.

## [4.24.2] — 2026-10-23

- Update Tailwind and its CLI to 4.3.3, shadcn CLI to 4.22.1, Fontsource to 5.3.0, icon libraries and Highlight.js to their current releases.
- Rebuild the theme CSS, syntax highlighter and Lucide/Tabler icon webfonts. Keep HugeIcons pinned to 4.2.0: newer releases exceed the generator’s 6,399 safe private-use codepoints and cannot be bundled correctly yet.
- Synchronize every font face referenced by generated Tailwind CSS during the build, including new Geist language subsets.
- Refresh browser/a11y tooling and the CI-app Vite lock; fix vulnerable transitive npm dependencies.

## [4.24.1] — 2026-10-12

### Changed

- Refresh feature and showcase screenshots after publishing the current
  frontend, editor and backend preview changes. Update translated descriptions,
  fixture references and nested screenshot previews to match the captured pages.
- Make screenshot capture recipes repeatable with authenticated production
  access and unsent Agentation feedback drafts in Development.
- Add a scoped screenshot reference updater that validates image hashes and
  matches before importing files, preserves existing content relationships,
  and defaults to a dry run.

## [4.24.0] — 2026-10-12

### Changed

- Rework the backend previews of all 244 content elements around their
  headlines, images, actions and collection items. Keep record details in a
  quiet footer and adapt the layout to narrow columns and TYPO3 light or dark
  mode.
- Give every content element a distinct, readable outline icon in the page
  module and content wizard, including when TYPO3 loads the SVG as an image.

### Fixed

- Render collection records, zero values, prices and descriptions correctly
  in backend previews. Show collection totals and translate the preview limit
  and billing-period labels.
- Render one icon library per backend preview item while retaining theme-based
  icon switching on the frontend.

## [4.23.2] — 2026-10-12

### Fixed

- Supply a track ID when rendering the new ScrollControls component in the
  functional test fixture, completing the component rendering gate.

## [4.23.1] — 2026-10-12

### Fixed

- Let section eyebrows inherit theme typography without a decorative dot.
- Stack static card collections on small screens. Give horizontal feature,
  team and gallery tracks shared shadcn outline controls with keyboard, RTL,
  reduced-motion and scroll-boundary support.
- Share rich-text list rules across content elements: align markers with the
  paragraph edge, use the primary colour for bullets and text colour for
  numbers, and preserve nested lists and native ordered-list counters.
- Align FAQ hover with the shadcn accordion's underlined trigger; remove the
  extra background and negative side margins while retaining separators
  and visible keyboard focus.
- Restore focus after theme selection, focus the mobile menu on keyboard
  opening, close its submenu before the menu on Escape, identify active
  footer links and correct the legacy styleguide landmarks and disclosures.

## [4.23.0] — 2026-10-12

### Changed

- **Product film:** the homepage film is a new 89-second sales cut, "Desiderio
  in 90 seconds". It opens with the sections every relaunch rebuilds, then
  lists six features and explains each over real screens: 244 elements in ten
  groups, 15 presets with their real fonts, corners and icon libraries plus
  light and dark mode, editing on the page with a cursor working the Visual
  Editor, Powermail, Solr, news and the blog in one theme, the WCAG 2.2 AA
  colour pairs of every preset and the 62 components, and the four languages
  in semantic HTML. A recap and the plans close it. New narration (library
  voice) and score; the captions stay in the picture. 6.5 MB.
- `render-film.mjs --reencode` makes the web file and soundtrack from the last
  master without capturing the frames again; the web encode uses CRF 27 and
  128 kbit/s audio. The score can enter late (`musicAt` in narration.json),
  and film.html names its poster frame.

## [4.22.5] — 2026-10-11

### Fixed

- Release styleguide fixture references at each collection boundary and avoid
  reusing the counting-loop variable. This preserves generated content and
  satisfies current PHPStan strict rules.

## [4.22.4] — 2026-10-11

### Fixed

- Expose the link picker on every authored content-element button. Fourteen
  missing controls across thirteen templates in cards, feature sections, carousel
  slides, job listings, maps, product comparisons, team profiles and minimal CTAs
  now use the same editable-link helper as the hero buttons. Visitor markup and
  link destinations are unchanged.
- Add template coverage for the button inventory and rendered regression tests
  for content-record and collection-record button editing.

## [4.22.3] — 2026-10-05

### Fixed

- **Select atom:** `<d:atom.select>` was only as wide as its longest option
  (shadcn's trigger is `w-fit`) while its wrapper and chevron spanned the
  column, so in a wide field the chevron sat away from the box. It fills its
  field now, like an input. The `select` and `selectNative` control classes
  carried `w-fit` next to `w-full`, which left the width to the order of the
  compiled CSS; the shadcn sync script drops `w-fit` from the select recipe.
  Powermail's select fields were already full width and look the same.

## [4.22.2] — 2026-10-05

### Fixed

- **Checkboxes outside Powermail forms showed no tick.** The tick icon's
  classes (`ControlClass` slot `checkboxIcon`) carried both `text-current`,
  from shadcn's checkbox indicator, and `text-background`. shadcn's indicator
  sits inside the checkbox; Desiderio's is a sibling of a native input, and
  `text-current` won in the compiled CSS, so the tick took the label's
  colour on a checked box filled with that same colour. The GDPR banner's
  consent checkboxes showed a solid square. Powermail forms were unaffected,
  because a Powermail-only rule already set the tick's colour. The shadcn
  sync script now drops `text-current` from the indicator recipe.

## [4.22.1] — 2026-10-04

### Fixed

- **Partner grid:** a partner's label wider than its card (two cards side by
  side on a phone leave about 120px) was cut off mid-letter. It now ends in
  an ellipsis and keeps the whole label as a tooltip; the element library's
  demo labels are badge-length ("Engineering", "Typefaces", "Testing").
  Browser QA's render sweep reported it.

## [4.22.0] — 2026-10-04

### Added

- **KPI cards without a trend.** The trend field offers "No trend", now the
  default for new figures: the card shows the number and its label without
  an arrow and without the trend colour. Figures that state a fact (244
  elements) no longer have to claim a direction.
- `<dv:opensPage record="{data}"/>` tells a content element whether it opens
  the page: the first element of the main column on the page being rendered,
  read the way the page reads its content (visibility, language overlay,
  workspace).

### Fixed

- **KPI cards:** "steady" showed a minus sign, which read as "down"; it is a
  level line now (the new `trending-flat` icon). The trend options carry
  translated labels (en, de) instead of English text.
- **Split Text & Media:** the picture of the element that opens a page (the
  starter's service pages, the success stories) loads at once with a high
  fetch priority instead of lazily; it is usually the largest paint. Every
  other picture stays lazy.
- **Sitemap grid:** on phones the 44px link rows left 14px more air below the
  last link than above the heading; the grid gives it back.
- The styleguide seeding test counted the homepage's "More sites on this
  TYPO3 installation" block, which the seeder rightly leaves out on an
  installation without those sites; the functional suite passes again.

## [4.21.0] — 2026-10-04

### Added

- **Demo blog posts with pictures.** `desiderio:blog:seed-pages` gives each
  demo post a featured image (generated photographs in
  `Resources/Public/Styleguide/Blog/`, imported into `fileadmin/desiderio-blog/`)
  when the post has none, so every card of the Modern template's grid shows
  one. A picture an editor chose stays.

### Changed

- **TYPO3 topics instead of lifestyle posts.** The demo blog's spring
  walk and Easter egg posts give way to "Writing teasers for the blog list"
  and "A calm layout for long posts". Reseeding soft-deletes the old two
  with their content, comments and file references, and drops their tags
  once no post uses them.
- **One comment per post, each its own.** Every demo post gets a reader
  comment with its own author and text, so "Recent comments" no longer
  lists the same example comment three times; the old shared comment is
  removed.

### Fixed

- **CTA card:** the footer's top border floated as a short line above the
  button, with 4rem of card below it. The element padded the card itself
  and broke the card's own spacing; it now sets `--card-spacing`, so the
  footer is a band across the card again. Badge, title and lead are one
  group in the card header.
- **Feature timeline:** a marker longer than three characters ("Week 1")
  reached the edge of its circle, on phones most of all. Such markers get
  a smaller face on two lines, and on phones the list keeps the full circle
  size.
- **Search:** a results page without facets no longer shows an empty filter
  block in its sidebar.
- **Blog list:** an element below the posts (the blog search) no longer
  sits flush against the last post with a section seam on its edge; it
  keeps the list's spacing, and the column draws no seams.
- `desiderio-tailwind.css` is rebuilt from the current templates; 4.20.0
  shipped it without `no-underline`, which the pagination uses.

## [4.20.0] — 2026-10-04

### Changed

- **Both blog templates, polished.** Bylines stay on one line; category and
  tag badges get shadcn's hover fill and focus ring, the open one is filled
  and marked as current; sidebar widgets sit under one heading; pagination
  is centred; overview cards are clickable as a whole and read "All posts";
  the author page shows picture and role; the first picture loads eagerly;
  an empty comment box offers "Write comment"; hover motion only on fine
  pointers, one gentle zoom, reduced-motion safe.
- **The corporate starter, page by page.** A stronger first screen, calm
  bands alternating with panels, full card rows, sector photos and studio
  portraits, figures, steps and a quote on each service page, fictional but
  complete contact data, legal pages from the legal elements, a 404 with
  popular pages, search that stays on the starter, clearer English.

### Fixed

- The starter's buttons and links lead somewhere: the seeder stored them as
  `#contact`, `#case-studies` and `/`, and now creates the pages first and
  writes `t3://page` links.
- The pagination's page numbers are no longer underlined, and a single post
  reads "1 post" next to "8 posts".

## [4.19.0] — 2026-10-03

### Added

- **"Turn sound on" on a film that plays by itself.** Browsers start a
  video by itself only without sound until the visitor has clicked or typed
  on the page. A visitor who has gets the film with sound, played once;
  everyone else sees it muted in a loop with a button, translated into all
  six languages, that unmutes it and starts it again from the top.

### Fixed

- **The film's voice is in front and the music softer.** The music sits
  15 LU below the narration and rises by only 10 % between lines; one
  measured gain brings the film to -16 LUFS. Before, a compressor and a
  single-pass loudness normaliser let the music surge above the voice in
  every pause.

## [4.18.0] — 2026-10-03

### Added

- **The product film has music, narration and captions.** One narration
  line per scene, in an ElevenLabs library voice, over an instrumental
  film-score cue from ElevenLabs Music; both are generated through fal.ai by
  `Build/Scripts/generate-film-audio.mjs` (needs `FAL_KEY`). The render
  places each line at its scene, ducks the music under the voice and
  normalises the mix to -16 LUFS. The lines are captions in the picture, so
  the same film serves every language. `render-film.mjs --remix` scores the
  current picture again. The homepage says to turn the sound on.
- Showcase blocks can link another site anywhere in a field:
  `{{site:<identifier>}}` for its root page and `{{site:<identifier>/<slug>}}`
  for a page in it.

### Fixed

- **Links in translations open the page in the reader's language.** Fourteen
  showcase links were plain paths, which never get a language prefix: from
  /de/, /zh/ and /hu/ they opened the English page. They are page and site
  placeholders now, resolved to `t3://page` links that DataHandler's
  localize copies into every translation.

## [4.17.2] — 2026-10-03

### Fixed

- **The large testimonial's quotation mark shows again.** The mark sits
  behind the first line with a negative z-index, and since the card paints
  its own background that sent it behind the card: only a teal sliver beside
  the first line was left. The quote is now the mark's stacking context.

## [4.17.1] — 2026-10-03

### Fixed

- **The search facets list only what this site has.** The sites of an
  installation share their Solr cores, and with `minimumCount = 0` Solr
  returned every value of the field in the core: the content type facet
  showed another site's retired skill type and the category facet the
  blog's "News" category, each with 0 results. Both facets count from 1
  now.
- **Skills have their label.** EXT:skillflow indexes nr_llm's skill
  records, so their type is `tx_nrllm_skill`. The facet printed that table
  name; it now says Skills (Skills, 技能, Skills in German and Hungarian),
  and the old `tx_skillflow_skill` type keeps the same label.
- **Frequent searches take a few lines instead of a screen.** Eight terms
  instead of twenty, without the bare `*` wildcard. They are outline badges
  that wrap instead of one full-width row per term, under a heading set
  like the facet legends.

## [4.17.0] — 2026-10-03

### Added

- **A thank-you on the pages that present other people's extensions.** A
  feature definition can carry `credits`: the names as the installed
  package states them (composer.json, ext_emconf.php, its README or
  third-party notices), the project and its upstream repository. The page
  then thanks them in a bordered content highlight below its main content
  and above the closing call to action, never first. Eight feature pages
  have one: Astryx (Meta's Astryx team), the Blog extension (TYPO3 GmbH),
  the Visual Editor (Matthis Vogel and anders und sehr), Apache Solr for
  TYPO3 (dkd Internet Service GmbH), Powermail (in2code), sg_apicore
  (Stefan Galinski), nr-llm (Netresearch DTT GmbH) and the original TYPO3
  MCP Server (Marco Pfeiffer and hauptsacheNet). The /news page thanks
  Georg Ringer below the news list. `ShowcaseBlocks::thankYou()` builds the
  block; our own extensions have no credits.

### Changed

- The blog page's closing call to action no longer repeats the thanks to
  TYPO3 GmbH; the thank-you right above it says it.

## [4.16.1] — 2026-10-03

### Added

- **The other sites of the installation, on the showcase homepage.** A
  card grid after the integrations names each site of this TYPO3 with a
  tag, one line on what it shows and a link to its root page. Showcase
  blocks can link `{{site:<identifier>}}`: the seeder resolves it to the
  site's root page through the site configuration and leaves out the cards
  (and the block) for sites an installation does not have.

## [4.16.0] — 2026-10-03

### Added

- **A product film.** "Desiderio in 26 seconds" opens the showcase homepage
  after the hero: one page in all 15 presets, light and dark mode, the 244
  elements, the demo in four languages and the editor tools. It is rendered
  from code over real screens of the seeded site: `Build/Film/film.html` is
  the editable source (one paused Web Animations timeline),
  `Build/Scripts/capture-film-assets.mjs` takes the screens and
  `Build/Scripts/render-film.mjs` steps the timeline frame by frame in
  headless Chromium and encodes MP4 and a poster with ffmpeg.
- **Videos that play by themselves.** The Video Feature Section reads the
  file reference's autoplay flag: such a video plays muted while a third of
  it is on screen, never for visitors who ask for reduced motion, and stays
  paused once someone pauses it. Its controls remain.
- `ShowcaseBlocks::productFilm()`, and an `autoplay` key for seeded media.
- **The testimonial carousel's autoplay works.** The editor checkbox was
  there, but the runtime never read it. Now the slides advance every six
  seconds behind a pause/play button (WCAG 2.2.2), hold while the carousel
  is hovered, focused, off screen or in a background tab, stop for good once
  the visitor picks a slide, and never move for visitors who ask for reduced
  motion. While it plays, the status region stays silent.

### Changed

- **Every element template, one by one.** All 244 Content Block elements
  went through a design pass in ten groups. Their shadcn/ui classes,
  `data-slot` attributes, component calls and icons stay as they were; the
  work is in layout, spacing, states and the markup around them:
  - Grid tracks are `minmax(0, 1fr)`, so a long word no longer widens its
    column, and card rows share subgrid rows, so titles, lists and buttons
    line up across a row (pricing plans, feature cards, the mega menu).
  - A card that leads somewhere is clickable as a whole, with the focus
    ring on the card. Links in its text stay clickable, and in the Visual
    Editor the overlay lets clicks through to the text.
  - Hover effects only where a pointer hovers, transitions on the motion
    tokens, 44 px touch targets on phones, and swipe rows instead of long
    stacks when a phone gets five or more cards.
  - Images take their alternative text from the file reference instead of
    repeating the headline, fixed-size images crop instead of stretching,
    and processed images match the size they are shown at.
  - Lists are lists (`role="list"`), quotation marks follow the page
    language, struck prices are announced as the regular price, and rich
    text gets visible links, list markers and paragraph spacing.
  - Fixed on the way: a white-on-white outline button and a grey lead on the
    dark scrim in the background hero, an invisible eyebrow on the primary
    feature highlight, step 1 of the steps bar cut off on phones, the second
    column of feature comparisons cut off at 390 px, numbered features
    reading "001", a breadcrumb whose undefined spacing token ran the crumbs
    together, stats bars that hid every row without JavaScript, a parallax
    hero that never moved, a logo cloud 3,676 px tall on phones (now
    1,315 px), a donut chart that never drew its ring, and a leaderboard
    initial that read "N…".
  - Charts keep readable labels on phones: line, sparkline, contribution,
    stacked-bar and dashboard charts scroll sideways at their drawing size
    instead of shrinking their axis labels to about 5 px.
- **Tailwind sees the element templates.** The `@source` glob for the
  Content Block templates matched no files, so a utility class that only an
  element template used never reached the CSS. It does now: elements such
  as the card overlay render with the padding they were written with.
- **Motion.** A stronger ease-out (`--d-ease`), a fast step
  (`--d-motion-fast`) and an in-out curve. The opening section arrives in
  420 ms instead of 640 ms, and images only move, so the hero photo is never
  held back by a fade. Inner pages get the entrance and the scroll rise too;
  a section with its own reveal no longer animates twice. Hover lifts on
  cards and buttons only happen where a pointer hovers. Buttons transition
  named properties instead of `all`.
- **Details.** Headings balance their lines, running text avoids a lonely
  last word, prices and values use tabular figures, anchors stop below the
  sticky header, and `color-scheme` follows the theme.
- **Grids of five cards** in three columns show three on top and two wider
  ones below instead of leaving an empty cell.
- **Inner pages** have one side gutter: the corporate content template no
  longer wraps every section in a second container, so full-width bands are
  full width again. A page that opens with a hero leads with it: the seeder
  makes its page title screen-reader only (`tx_desiderio_h1_sronly`, now the
  same in every language).
- **Header.** Navigation links use the theme's muted text colour instead of
  an opacity that dropped below 4.5:1; on phones the header is about 24 px
  lower.
- **Reveal, counters, marquee, tilt.** Content is hidden for a reveal only
  after the runtime armed it below the fold, so nothing stays invisible
  without JavaScript. Counters keep their real value for screen readers and
  find-in-page, and values under ten no longer count up. The marquee's copy
  is inert and the marquee pauses on keyboard focus. Tilt needs a fine
  pointer.
- **Copy.** The showcase pages say what is true: Desiderio installs from
  GitHub (it is not on Packagist), needs TYPO3 v14.3.6 and PHP 8.4 or 8.5,
  and a custom preset goes into shadcn-theme.css. Plans add guaranteed answer
  times; only Partner gets passed-on enquiries. Page titles no longer repeat
  the site name. Typographic apostrophes throughout.
- The lightbox keeps the image's own description as its name, and its dialog
  eases in. Decorative icons without artwork render nothing. The footer
  tagline keeps its capitals, and an internal note no longer ships as an
  HTML comment.
- **Display sizes are fluid.** The hero and section headline sizes
  (`--d-text-4xl` to `--d-text-6xl`) now scale with the screen up to the
  sizes they had before: a hero headline on a phone is 36 px instead of
  48 px. The fluid values sat on `:root`, below the fixed ones on `body`, so
  they never applied.
- Demo content links real pages: element fixtures pointed at page 1, which
  rendered empty links on most installs; they now name seeded pages through
  `{{page:<slug>}}` placeholders. The GDPR banner's default button labels
  are in sentence case.

### Fixed

- Classic content elements (text, tables, menus) no longer grow wider than
  a phone screen when they hold a long code line or URL.
- Storage refused by the browser no longer stops the menu, search and
  lightbox scripts. The phone menu closes on Escape (focus returns to its
  toggle), on an outside click and when the window grows to the desktop
  layout. A visitor who chose dark mode no longer sees a light flash.
- Tab labels are no longer squeezed: tab triggers keep their width and the
  tab list scrolls sideways, as its shadcn classes intend.
- The card focus ring is visible (an unlayered card shadow hid it), a
  centred section intro centres its lead, and an icon given `hidden` stays
  hidden.
- Carousels announce "Slide 2 of 5" in the page language instead of
  English.
- Text & Media plays a video file instead of failing on it.
- Social proof counters are valid HTML (the icon moved into the `dd`), and
  the navigation bar's two buttons have the same height.
- The interactive card's link is named by the link title, or "Learn more"
  plus the card title, instead of "View automation guide" wherever it led;
  a notification without a link target no longer renders an empty link.
- The table of contents and the sidebar navigation keep the page's side
  gutter when they run full width.
- A focused element no longer loses focus to the top of the page when a
  notice or the consent banner closes around it.

## [4.15.0] — 2026-09-28

### Added

- Forms with powermail_cond conditions start in their final state: where
  powermail_cond is active, the form renders the conditions' starting
  state with the page, so a field a condition hides is never visible
  first and no request goes to the condition endpoint on load.

### Fixed

- The thank-you state after sending reads as a result: a titled card
  with a check, the text in body type and "Back to the form". Muted small
  text in a bordered box read as an empty field.
- The confirmation step's title and description render again; both
  templates wrapped the card header's content in `<f:slot>`, which drops
  it.

## [4.14.5] — 2026-09-27

### Fixed

- A multi-step Powermail form renders one submit button, on its last
  step. A submit field an editor added to an earlier page rendered as a
  real submit button next to Next and sent the whole form from that
  step; the Jev examples 10 and 11 had two of them.

## [4.14.4] — 2026-09-27

### Fixed

- Timeline and Feature Timeline chevrons sit on the card's outer edge,
  level with the numbered dot, and the connector runs straight into
  their tip. Feature Timeline's chevron sat inside the card, so its arms
  poked through the border, and the connector met it off-centre and
  short of the tip; Timeline's connector sat up to 2.5px off the dot and
  ran into the chevron.
- The timeline lines stay crisp on 1x screens.

## [4.14.3] — 2026-09-27

### Fixed

- Counters keep a year ungrouped until the last frame. The 4.10.1 fix
  set the grouping on the first frame only; the count-up animation read
  its settings back without it, so Hero Stats still ended on "2,029"
  ("2.029" in German).

## [4.14.2] — 2026-09-27

### Fixed

- The styleguide seed gives a page's translations the template it writes
  to the page. The success stories moved to Blog – Classic in English
  only; in German, Chinese and Hungarian they kept the previous blog
  template, because each translation renders its own copy of the page
  template.

## [4.14.1] — 2026-09-27

### Changed

- Blog – Modern: the post count on each topic tab is a small round badge
  (a light circle on the tab track, the theme's primary on the open
  topic) instead of a bare number beside the name. Screen readers hear
  the count as "4 posts".

## [4.14.0] — 2026-09-27

### Changed

- **No more `.container` and `.table` classes in Desiderio's CSS.** Both
  had the name of a Tailwind utility and, unlayered, beat every utility on
  the same element. Now it is done the shadcn/ui way: `container` is
  Tailwind's own utility, extended with `@utility container` (centred,
  1rem gutters, 1.5rem from 640px) as shadcn's site does it, so `px-*`,
  `mx-*` and `max-w-*` next to it win. Tables are shadcn's Table markup
  (`data-slot` plus utilities). The theme overview's preset matrix uses the
  Table components in a card, like the classic Table element, and the
  component browser renders its previews the same way. The BEM classes
  `.container--*`, `.table-wrapper` and `.table__*` are gone; use
  `<d:layout.container>` and `<d:molecule.table>` instead. Powermail's
  confirmation table is unchanged: the content frame's table rules style it.
- `.sr-only` sits below the utilities, like `.grid`, so `md:not-sr-only`
  on the same element works.
- **The seed commands use the new blog templates.**
  `desiderio:blog:seed-pages` puts a blog on Blog – Classic, or keeps Blog –
  Classic or Blog – Modern when the blog already has one, so reseeding
  never undoes an editor's choice; `--layout=classic` or `--layout=modern`
  chooses. The success stories seeded by `desiderio:styleguide:seed` use
  Blog – Classic. Nothing seeds the previous single blog template any more,
  and existing posts no longer get a made-up example comment (the demo
  posts still have theirs).
- The Blog feature page describes the two templates, with new screenshots
  of the TYPO3 v14 blog (Blog – Modern) and of a post and its comments in
  Blog – Classic.

### Fixed

- The preset matrix scrolls in a labelled region that takes keyboard
  focus on narrow screens (axe: scrollable-region-focusable), like the
  data-table element.

## [4.13.2] — 2026-09-27

### Fixed

- **Tailwind spacing and display utilities work on grids again.** The
  layout block's base rule `.grid { display: grid; gap: 1.5rem }` has the
  name of Tailwind's `grid` utility and beat every utility on a Tailwind
  grid, so 89 grids in the lab rendered 1.5rem where their templates asked
  for another gap, and `grid hidden` stayed visible. It now sits in
  Tailwind's `components` layer, below the utilities. Visible changes:
  card headers keep title and description 4px apart (shadcn's `gap-1`,
  was 24px), alerts 2px, Powermail option lists 12px, team, board and
  investor grids 32px, and `<d:layout.grid gap="sm|lg|xl">` finally
  applies its gap. A grid without a gap utility keeps 1.5rem; the block's
  modifiers work as before.
- Pricing Two Tier and Pricing Four Tier put their price 0.75rem below the
  plan name, as the other pricing elements do (their CSS spaced a price
  row the templates do not render).
- Radio and checkbox groups in forms keep their order: the balanced-grid
  script no longer centres a lone last option.

## [4.13.1] — 2026-09-27

### Fixed

- A hero photo keeps its own alternative text. Seven elements (Hero
  Section, App Hero, SaaS Hero, Stacked Hero, Product Spotlight Hero,
  Article Hero and Profile Header) gave their image the headline as alt
  text, so the description typed on the file never reached the page and a
  screen reader read the headline twice. They use the image's alternative
  now and fall back to the headline only when it is empty.

## [4.13.0] — 2026-09-27

### Added

- **Two blog page templates.** Editors pick the look of a blog in the page
  properties, like any page template; both are shadcn/ui throughout and
  follow the active preset, light and dark.
  - **Blog – Classic** (`DesiderioBlogClassic`) is a journal: a centred
    masthead, one post after another with a date leaf in the margin, the
    widgets in a sidebar panel, a drop cap on the first paragraph and a
    dinkus (three dots in the chart colours) where other lists draw a rule.
  - **Blog – Modern** (`DesiderioBlogModern`) is a magazine: the newest
    post as a large card, a card grid whose last row always fills, topics
    as a tab row with post counts, and tags, archive and comments on one
    panel below the posts. A post gets a wide picture, a table of contents
    from its headers, share buttons (copy link, LinkedIn) and a reading
    progress bar (`desiderio.editorial.readingProgress`).
  - Each template keeps the EXT:blog templates it changes in its own folder,
    `Resources/Private/Extensions/Blog/Classic/` and `.../Modern/`; a
    `tree.pagelayout` condition puts it in front of the shared templates.
    The backend layouts come with thumbnails for the page properties. The
    old `DesiderioBlog` template keeps working as "Blog (previous version)".
- **Reading time** for blog posts: `<di:blog.readingTime page="{post.uid}"/>`
  counts the words of a post's content elements (Chinese, Japanese and
  Korean by character).
- A `link` icon, and desiderio.js section 17: a `data-d-copy-link` button
  copies a URL and confirms it, where the clipboard is available.

### Changed

- The shared blog templates draw no divider lines: widgets, post lists,
  post footers, the author box and comments are set apart by space and
  soft panels. The recent posts widget shows each post's date.
- Category, tag, author and archive lists head their posts with an h2 in
  h2 size; the overview variants hide their heading visually, since the
  page title above names the list.
- Blog dates (comments, widgets, the new templates) follow the page
  language.

### Fixed

- A code block (`<pre>` in rich text) shows URLs as written: makelinks no
  longer turns them into links without their `https://`.
- The comment avatar is decorative for screen readers (`role="presentation"`;
  it had no alt text).

## [4.12.0] — 2026-09-27

### Added

- **A sales menu for the showcase.** The first level now reads Product,
  Features, AI, Solutions, Pricing, Resources and Download, down from twelve
  entries. Product holds the content types, the themes, the tech facts and
  the Innesto demo; AI holds the ten AI tools, GEO and AI search and the
  TYPO3 v14 strategy; Solutions holds the three target groups and the example
  stories; Resources holds the news and the Powermail Lab.
- **Features and AI are two hubs.** /features lists the 13 website tools,
  /ai the 10 AI tools. The AI pages moved from /features/<tool> to
  /ai/<tool>, and the seeder keeps a 301 redirect for each old URL in every
  language.
- **A pricing page with an order page.** Desiderio stays free with every
  release; /pricing sells yearly support plans (Studio €590, Agency €1,990
  and Partner €4,900 a year) next to Community €0: what every support plan
  promises, a comparison table, fixed-price services, the Launch Pack, the
  founding offer and the questions agencies ask.
  /pricing/order explains the order and carries the demo request form.
  Every price comes from one class, `ShowcasePricing`.
- **Product and Resources hubs.** Both open with the same sales hero as
  every first-level page and the homepage: a split hero with a photo in one
  style (`ShowcaseBlocks::salesHero()`, `ShowcaseHeroPhotos`). The photos
  are AI-generated, 16:10 at 1440 × 900, the size the hero shows.
- **A header button** (`desiderio.header.ctaSlug`): the first-level page
  with this slug shows as a button next to the search on desktop and stays a
  menu entry on phones. A slug, not a uid, so the setting holds in every copy
  of a site.
- **An AI transparency notice** (`desiderio.footer.aiNotice`): a short
  line above the footer that says which images and texts were made with AI,
  with its legal basis (EU AI Act, Art. 50), in English, German, Chinese and
  Hungarian (`footer.aiNotice.*` labels).
- The seeder moves pages the menu places below another parent, with their
  translations, instead of creating them again, and finds pages other
  seeders own (news, Powermail Lab) wherever the menu put them. A page can
  list `formerSlugs` for redirects, and a first-level page another package
  owns can get the showcase's sales hero (`adoptedHeroes()`).

### Changed

- **New plans and prices everywhere.** The homepage, the target-group pages,
  the demo news and the element demos use the new scheme. Retired: the Pro
  plan (€49 a month), the old Agency price (€149 a month, unlimited projects,
  answers within four business hours), the discount code DESIDERIO20,
  managed hosting, Creator Care, the installation service and the "from"
  prices for elements and upgrades. Services are fixed prices now: Kickstart
  workshop €1,490, Brand Theme €2,490, custom elements €890 and €1,690, an
  upgrade audit for €690 (credited to the upgrade), editor training €790.
- The homepage opens with the sales hero: "Ship TYPO3 client sites in days,
  not weeks", with the demo download and the pricing page as its buttons.

### Fixed

- The thank-you card on the Tech facts page named nr_mcp_agent and the AI
  cowriter, which the lab no longer ships; it names nr_llm and nr_vault.
- A card grid links all its cards or none. Tech facts linked one of three
  quality cards, and the target-group pages mixed linked and unlinked
  benefits; every card now leads to a real page, and a test keeps it so.

## [4.11.1] — 2026-09-27

### Fixed

- Powermail's form overview lists the pages that use a demo form. "Used on
  Page" was empty for the six demo forms: their plugins, and the element
  library's Powermail preview, carried FlexForm XML written by hand, each
  value on its field's line, and the overview looked for the layout the
  backend writes. The Powermail demo seeder and the element library now
  store the plugin as DataHandler does, through the core's FlexFormTools.
  Reseed (`desiderio:styleguide:seed`, `desiderio:library:seed`) to rewrite
  the plugins that exist; Powermail 14.0.3.7 reads either layout.

## [4.11.0] — 2026-09-27

### Added

- **/features lists everything the TYPO3 v14 lab offers.** A hub with every
  feature by category, and one sales page per feature: 23 pages, ten of them
  new (Astryx, visual editing, Word documents, image editing, AI form logic,
  the AI assistant, AI models, skill security, agent protocols and AI
  discovery). Every page has the same outline: a hero, the problem, a tour of
  live screenshots in a gallery, four benefits, the questions people ask, the
  install commands and a call to action. The menu titles are short and
  consistent ("Record views", "One-click publishing", "Single sign-on"), and
  the copy is in German, Chinese and Hungarian as well.
- **102 live screenshots from the lab.** `Build/Scripts/capture-feature-screenshots.mjs`
  takes them from the shot lists in `Build/Data/` at twice the resolution, as
  WebP in 16:10, the frame the hero, the gallery and the hub cards show. Each
  file is named after its content hash, and `--relink` points the pages at the
  newest capture of every shot.
- A showcase page can declare its SEO title (`seoTitle`); an empty one clears
  an older SEO title so the page title shows. The /features pages do: the hub
  still carried the SEO title of its old version, and the nr-llm page the one
  of the retired nr-llm manual.
- A unit test keeps /features in shape: the outline of every page, one hub card
  per page, every screenshot present, no real contact data.

### Changed

- The third step of the Powermail project request is called "Budget" (German
  too): the step indicator cut "Budget and timing" to "Budget and timi…".

### Removed

- The previous /features pages (`ShowcaseIntegrationPages`,
  `ShowcaseAgenticPages`) and their 14 PNG screenshots.

## [4.10.1] — 2026-09-27

### Fixed

- The strategy page's four starting steps are a numbered timeline: as
  How-to Steps each step got a random demo portrait, because the seeder
  fills an empty image field.
- Counters no longer group the digits of a short ungrouped number: a year
  such as "2029" in Hero Stats counted up to "2,029". Digits are grouped
  when the editor's number was grouped ("1,490") or has five digits or
  more.

## [4.10.0] — 2026-09-27

### Added

- Pricing Slider (the estimator) got a request form: the slider now steps
  through the tiers with their volumes as tick labels, one result panel
  shows the chosen tier, and "Request this estimate" opens a dialog with a
  real TYPO3 form (new `DesiderioEstimate.form.yaml`, spam protection,
  email to the site team). The form's read-only first field carries the
  selection. After a submit the dialog opens again to show errors or the
  confirmation. Form and dialog are translated into English, German,
  Chinese and Hungarian, and the dialog wraps long labels.
- Section seams have a `dots` variant: no line, three small dots in the
  chart colours. `notch` stays the default.
- Trust Badges can show an icon in a round seal instead of an image (new
  `icon_name` per badge). The icon wins when both are set.
- Nine icons in the shared registry: layout-grid, layers, component,
  list-checks, scale, accessibility, code, badge-check and git-branch.

### Changed

- The TYPO3 v14 strategy showcase page is rewritten: twelve elements
  instead of 37, each answering one question (summary, the plan's three
  layers, status, roadmap, readiness check, first steps, FAQ), with six
  new editorial images instead of the 3D robot renders.
- People demos (team, advisors, testimonials, leaderboard) use one cast of
  40 fictional people with generated studio portraits in one style, faces
  centred for round crops; names match the faces, and the advisor grid has
  six people.
- Client List shows each client as a card (logo, name, sector) in a row
  of equal columns instead of full-width rows with an empty right side.
  Logos rest in greyscale and show their colours on hover and focus.
- Press Mentions: the logo is smaller and rests in greyscale, the quote is
  body text in full ink, and the name and date are small and muted.
- Team Member: three text sizes instead of six; the bio is body size; email
  and phone are outlined actions with icons, their labels kept for screen
  readers.
- Team With Bio: the profile link is a quiet outline button.
- Team Carousel fits whole cards per view (most of one on a phone with a
  peek, two on a tablet, four on a desktop), so a snapped track never ends
  on a card cut through its name. Tab strips and step lists snap too.
- Table cells have more vertical room (`[data-slot=table-cell]` and
  `table-head`), in every table built on the shared cell.
- The recommended plan's ring is drawn half inside the card, so every plan
  card has the same outer width.
- Logo Carousel logos are lighter than the heading above them.
- Social Proof Counter demo uses fitting icons for elements, groups,
  components and audits.

### Fixed

- Eyebrows sit on the heading's axis again. A `<p>` eyebrow inherited the
  70ch reading measure of intro paragraphs, so in a centred intro it was a
  short box at the start edge; pill eyebrows (the case study card) lost
  their centring because the base layer forced `display: block`.
- No seam on the edge of a section that paints its own surface: a primary
  or dark call to action, a muted highlight, announcement and header
  banners, the utility bar, a hero on a photo.
- Media that opens a card flush with its top edge also when it is wrapped
  in a `<figure>` or `<picture>` (the team card photo had an empty strip
  above it), and the photo credit lines up with the card text.

## [4.9.0] — 2026-09-26

### Added

- Seams between sections. Two sections on the page background now meet at
  a seam: a hairline across the content column that fades out at both ends,
  with a short capsule in the middle in the preset's five chart colours (the
  primary ink in neutral presets). As a seam scrolls into view, its capsule
  grows from a dot to its full length; under reduced motion it is simply
  there. Panels and coloured frames get no seam, their surface already
  separates them. The new site setting `desiderio.layout.sectionSeam`
  chooses `notch` (default), `line` (the hairline alone) or `none`.
- Map Embed has a Split layout: the location on a panel in the theme's
  primary colour beside the map, with an eyebrow, the company name, the
  address, the coordinates and an "Open larger map" button. The
  coordinates and the button's link come from the embed URL (OpenStreetMap
  with or without a marker, or Google Maps), so the element needs no extra
  input; an editor's own button link wins. The map takes the preset's hue
  through a colour blend that keeps streets and labels readable. The new
  `dv:mapLocation` view helper reads the location from a map URL.
- Map Embed has an eyebrow in both layouts, and the Stacked layout keeps
  the previous look.

### Changed

- Map Embed moved from the Conversion group to Navigation & Wayfinding,
  next to the other elements that help visitors find their way. The
  showcase copy counts 24 navigation and 24 conversion elements.

### Fixed

- Addresses and other multi-line text show single line breaks again in Map
  Embed, Imprint, Footer Contact and Directions. The text helper already
  turns each line break into a `<br>`, and the element CSS kept the source
  line break as well, so every break was doubled: a three-line address took
  five lines.

## [4.8.2] — 2026-09-26

### Fixed

- The core Form element and the core login form render their forms. TYPO3
  hands every Extbase content-element plugin to the Generic template with
  the plugin at `tt_content.<CType>.20`, and Desiderio's Generic template,
  which replaces fluid_styled_content's, never rendered that object: both
  elements showed their heading and nothing else. Generic now renders the
  plugin (new `dv:contentPlugin` condition), the Form element sits in the
  same `.desiderio-form` wrapper as the forms inside Content Blocks, and the
  login form gets the shadcn control and button look.
- A hovered primary button keeps a readable label. The registry fades the
  fill to 80%, which lightens it under a white label: 3.4:1 in the ten house
  presets, whose primary is tuned to 4.55:1. The new `--d-primary-hover`
  token (Tailwind `primary-hover`) keeps shadcn's fade where the label has
  room and darkens the fill (lightens it in dark mode) in the house, olive
  and mist presets; the generator, the news magazine list, the legacy
  button and badge, the ext:form submit button and the search button use it.
  The theme audit gates the hovered label on every surface.

### Changed

- The element library's Form and Powermail previews show real forms, so
  the visual and contrast checks now see form fields: the Form preview
  selects the shipped contact form, the Powermail preview the demo
  appointment request. When the Powermail demo seeder replaces its forms it
  re-points every Powermail element that used one, instead of leaving it on
  a deleted form.

## [4.8.1] — 2026-09-26

### Fixed

- The accessibility statement no longer promises "We will respond within
  five working days." under the contact address. A response time is a
  promise the site owner makes, not the template; a statement that has one
  says so in its own text. The `a11y.contactResponse` label is gone from the
  en/de/zh/hu label files.

## [4.8.0] — 2026-09-26

### Changed

- One vertical rhythm for every element. The Section component pads each
  section with the new `--d-section-y` token (2.5rem, 6rem from 48rem up)
  instead of `py-10 md:py-24`, and the site's density setting now scales it
  (compact 2rem/4rem, spacious 3rem/8rem) — before, density only reached
  classic elements. Classic elements, Powermail and the other packages'
  elements (innesto) render with the same rhythm as the Content Blocks: they
  had half of it on desktop (48px instead of 96px), plus a 48px frame margin
  between two classic elements on a page.
- Classic elements honour the Appearance tab: space before/after and the
  frame surface reach the section, as they do for the Content Blocks.
- Heroes and page headers share `--d-hero-y`, which never drops below the
  section rhythm. Six heroes padded their grid on top of the section
  (144px on desktop), header-page and header-profile their inner wrapper,
  and seven heroes, the CTA banner, the alert, the header section and the
  legal disclaimer had a rhythm of their own.
- Article bodies (blog posts, news detail) keep a reading rhythm
  (1.5rem/2rem) for every element inside them; a blog post's text blocks sat
  144px apart.
- The last row of counter, stats-counter, product-reviews, changelog,
  client-list, feature-grid-4 and feature-icons no longer keeps its bottom
  padding, and the testimonial wall no longer leaves a card margin below its
  columns, so their content ends where the section's rhythm begins.
- Evidence and process sit on panels: a rounded, tinted surface inset from
  the page edge, so a long page gets landmarks instead of fifteen sections
  on one white. Stats, counters, KPI and stat cards, testimonials, reviews,
  ratings, press, awards, certifications, trust and compliance badges, logo
  clouds and grids, client lists, case-study grids, steps, timelines,
  milestones and history, and innesto's stats, case studies and marquee
  become panels by default; any section whose editor picks the "muted"
  frame becomes one too, instead of a full-bleed band. The panel is the
  section's `::before` and takes the outer part of the section rhythm, so
  layout and rhythm do not move; inside it `--background` is the panel, so
  edge fades and dot rings match. Muted text holds 4.63:1 and links 4.82:1
  on it in every preset.
- Card grids stay balanced. At desktop width a three-column grid with two
  or four cards shows them in one row, and a four-column grid with two,
  three, five or six cards picks two or three columns (pure CSS, `:has()`
  counts). At every width, a lone card in the last row moves to the middle
  at the width of its siblings: desiderio.js reads the column count the
  browser laid out and marks the grid (`data-d-lone`), because which widths
  collapse a grid belongs to each element.
- The seams between sections that 4.7.0 describes never rendered (every
  section follows its `#c<uid>` anchor), and the page reads better without
  them: the dead rule is gone.
- The primary frame is a theme of its own. Painting the section was not
  enough: every element inside kept drawing with page tokens, so a card in
  a primary frame kept its white surface while its text took the frame's
  white ink (1.03:1), and grey secondary text sat on the brand colour
  (3.56:1). The frame now re-points every token for its content: cards and
  chips shade away from the ink, secondary text, links and status text take
  the full ink, a default button or a checked box is the ink with the frame
  colour as its label, and the white-pill overrides for buttons are gone.
  The house presets tune their primary to exactly 4.55:1 against its
  foreground, which left no room for the tints elements lay under text, so
  the frame paints the brand colour 12% deeper and moves its ink further
  out: 6.7:1 at worst. It also paints the section itself, so an element
  whose own CSS painted its section (a highlight variant, a transparent
  navbar, the utility and announcement bars) shows the frame the editor
  picked instead of white text on a light surface. Secondary and accent
  frames keep the page's tokens; brand-coloured text in them takes the ink
  solved for tinted surfaces, and their heading, copy and link colours no
  longer override an element's own styling (a pill link turned dark on
  teal).
- An inactive tab's label is `text-muted-foreground` instead of the
  registry's 60% foreground, which fell to 2.4:1 in a primary frame.
- `--d-primary-text`, the brand ink for text on brand tints, is solved for a
  tint that lies on a tinted surface too: a year or step badge inside a
  panel or a secondary/accent frame measured 3.9-4.3:1 in eleven presets.
  The preset generator adds those surfaces to its solver, and the olive and
  mist presets carry solved values instead of `var(--primary)`.
- `--input` is the boundary of a form field and holds 3:1 on every surface
  (WCAG 1.4.11) in all fifteen presets: oklch(0.63) in light mode and an
  opaque oklch(0.61) in dark mode, tinted in the olive and mist presets.
  shadcn's 0.922 was 1.26:1 on white. Fills and the edges of outline
  buttons, tabs and filter chips, which their labels identify, keep the old
  colour as the new `--d-input-subtle` token (Tailwind `input-subtle`); the
  primitives generator rewrites the registry's `bg-input` and the buttons'
  and tabs' `border-input` to it. Own templates that fill with
  `bg-input/…` should do the same.
- The focus ring is darker than the field boundary in light mode (0.45) and
  lighter in dark mode (0.75), so a focused field's edge visibly changes.
  Focus on ext:form fields turns the edge to the ring colour like every
  other control; it kept the field grey and showed a 24% halo.
- `--destructive` carries text first. Dark mode uses oklch(0.73 0.165 22)
  (0.58 put error text at 4.17:1 on the page and 3.01:1 on muted), with dark
  ink as `--destructive-foreground` for the solid legacy button and badge;
  light mode moves from 0.577 to 0.565 so error text also clears a muted
  surface. The soft destructive Button and Badge primitives take
  `--d-danger-text` like the form's button, the destructive alert's
  description is no longer faded to 90%, and dark mode pulls warning and
  danger text further toward the foreground (55% and 50%).

### Fixed

- WCAG contrast of the 4.7.0 base look, found by the extended
  `audit-theme-contrast.php`: the glass header is 92% page colour (was 80%)
  and its nav links mix 40% `--foreground` into `--muted-foreground`, so they
  clear 4.5:1 with black or white content scrolling beneath; the horizon's
  glows are capped at 0.15 / 0.10 / 0.08 (was 0.30 / 0.20 / 0.16), and the
  breadcrumb, page title and opening section pull their muted and link inks
  20% toward `--foreground`, so their copy clears 4.5:1 even with all three
  glows stacked on one spot, in all fifteen presets, light and dark.
- A classic element without heading and subheading rendered an empty intro
  that pushed its content away from the top of the section.
- Powermail forms no longer redefine `--input` as a 24% foreground mix,
  which put their field borders at 2.35:1.
- Emergency contact: the description and availability are full ink, and a
  pricing slider's active tier shows its features in full ink. Grey text on
  their tinted cards fell to 4.23:1 and 4.33:1 once they sat on a tinted
  frame.
- The theme's comments cited WCAG 2.4.11 for focus-ring contrast; in WCAG
  2.2 that is Focus Not Obscured. The requirement is 1.4.11.

### Added

- `Build/VisualQa/rhythm.mjs`: measures the space above and below every
  element's content at each width and fails on outliers; runs in Browser QA.
- `audit-theme-contrast.php` measures every token pair of all fifteen
  presets in light and dark mode again inside the primary frame (as its own
  theme), on the secondary and accent frames and on panels, plus text on the
  soft destructive tint at rest and on hover: 6,720 checks. It reads the
  glass header, the nav ink, the horizon and the opening-section pulls from
  22-modern-base.css and the frames from 07-content-frames.css, so it
  measures what ships, and it fails when a stylesheet it does not model
  redeclares a colour token. It runs as its own CI job.
- `Build/VisualQa/run.mjs --tier contrast` runs axe's colour-contrast rule
  on every element; `--frames primary,secondary,accent` repaints each
  element's section in those frames and `--presets` limits the presets.

- Demo contact data reaches no one. The styleguide, the element library
  and the demo value generator gave real addresses and a real phone number:
  since 4.7.0 webconsulting's headquarters, office and register entries,
  before that real streets in Vienna, Berlin and Zurich with numbers that
  may belong to anyone. They now give a made-up company, Example Studio
  GmbH, at Musterstraße 12 in Berlin, Beispielweg 4 in Hamburg and
  Beispielallee 3 in Munich, streets that OpenStreetMap knows nowhere. The
  phone numbers come from the blocks the Bundesnetzagentur keeps free for
  film and television (+49 30 23125 xxx, +49 40 66969 xxx, +49 89 99998 xxx),
  the email addresses are on example.com (RFC 2606) and the register entry
  is zeros (HRB 000000 B, DE000000000, Max Mustermann). The map shows
  central Berlin without a marker, the directions name no real stop or
  line, and the imprint and privacy texts say that their details are
  examples.

## [4.7.1] — 2026-09-26

### Fixed

- Powermail conditions work on desiderio's forms. The form template left
  Powermail's `powermail_form` and `powermail_form_{uid}` classes off the
  `<form>` tag, and powermail_cond's script only starts on a
  `.powermail_form` — so it never asked the condition endpoint, and every
  conditional field stayed visible whatever was typed. The rules and the
  endpoint were fine; nothing called them. Powermail's own date handling
  keys on the same class and now runs too.

## [4.7.0] — 2026-09-26

### Changed

- The base look every preset inherits is redrawn, still from the preset's
  own tokens only, so every ui.shadcn.com/create export keeps working in
  light and dark (`Resources/Private/Css/desiderio/22-modern-base.css`).
  The site wears its own palette: a two-pixel band of the preset's five
  chart colours along the top of the header and a soft horizon of the same
  hues behind the opening section, both as strong as the hue's chroma
  (a neutral preset gets a plain primary-ink rule and no horizon). The
  header is sticky glass by default (`desiderio.header.style: glass`; the
  other values keep their meaning and are now implemented). Display
  headings are fluid and tightly tracked (`--d-text-4xl` to `--d-text-6xl`
  are `clamp()` values), eyebrows are set in the preset's mono face with a
  primary dot, seams between sections and the footer fade at the edges
  instead of ruling the page, cards carry a hairline ring and a one-pixel
  highlight and lift only when they link somewhere, primary buttons get a
  pressed highlight, running-text links a quiet underline. Motion: the
  opening section's parts arrive one after the other, later sections rise
  as they enter the viewport (scroll-driven CSS animation, off under
  `prefers-reduced-motion`, never in the element library previews).

### Fixed

- The 3-column feature grid renders its cards again. Since the feature item
  became a shared molecule (4.0), each card's icon, title and text sat inside
  an extra wrapper, and the card's `grid-template-areas` placed that wrapper
  as a whole into the 3rem icon column: three hair-thin text columns wrapping
  one word per line. The molecule now carries the grid (`feature-grid-3__feature`),
  the card keeps only its padding.
- The eyebrow badge of the feature matrix, the team grid and the team carousel
  sits on the midline with the centered heading instead of hugging the start
  edge (their intros are grid containers, which ignore `text-align` for the
  badge box).
- Every contact element names webconsulting's real details instead of a demo
  studio: contact, contact info, emergency contact, office hours, office
  locations, footer contact, imprint, map, directions, team member, privacy
  notice and accessibility statement, in the fixtures and the element
  library. The demo value generator fills empty contact fields with the same
  details, and the blog seeder signs with office@webconsulting.at.
- `tel:` links carry no spaces. Footer contact, imprint, office locations and
  team member built the href from the displayed number (`tel:+43 2626 20156`);
  the visible number keeps its spaces.
- The fixture filler script pads only an empty collection, as the fixture
  resolver does since 09665fe1, instead of inventing a third office.

## [4.6.0] — 2026-09-24

### Fixed

- Chart summaries read as sentences in every language. The labels of the area,
  bar, contribution, donut, heatmap, pie, radar, sparkline, stacked-bar and
  data chart elements are ICU messages, but the templates passed a list
  (`{0: …, 1: …}`), which TYPO3 v14 formats with `vsprintf()`; screen readers
  heard "{0}: area chart trending across {1, plural, …}". The labels use named
  placeholders (`{title}`, `{count}` …) and the templates pass named
  arguments. A unit test checks every `f:translate` call on a Desiderio label
  for the argument style its label needs.
- The Solr facet headings are translated. The category facet printed its
  `LLL:` reference as text, because EXT:solr prints a plain `label` as it is;
  it is a `TEXT` object with `data = LLL:…` now. The content-type facet and
  its "Pages" and "News" options use the labels too (`solr.facet.type` is
  new, in all seven languages).
- The meta descriptions of the element chapters state each group's size
  (hero 21, content 24, features 25, social proof 25): the seeder counted the
  elements after it had left out the video demos. The Data & Dashboards
  chapter names its preset "Rhea modern neutral", as the themes page does,
  instead of the identifier "B27GcrRo".
- The Powermail copy no longer counts the forms. The Powermail Lab also lists
  forms other extensions add (webcon_jev adds five), so "six Powermail pages"
  was wrong there; the intro, the overview heading, the home page card and the
  Powermail feature page describe the demo forms without a number.
- Every element that names the Vienna studio gives the address of the imprint,
  REMOVED-STREET, 1070 Vienna: contact, contact info, map (with its marker),
  office locations and the directions, whose routes describe the way to
  Lindengasse. The generated demo address for empty address fields is the
  same.

## [4.5.1] — 2026-09-24

### Fixed

- The German thank-you pages of the Powermail demo show German text. The
  seeder stored the German thank-you text and form plugins on the pages'
  translation records, where TYPO3 never looks for content; they are
  translations on the English pages now, and the German plugins redirect to
  the English thank-you page, which TYPO3 links in German.
- A reseed no longer hides the Powermail demo pages' translations into other
  languages (Chinese, Hungarian …). Only the English and German pages the
  seeder writes again are hidden while it runs.

## [4.5.0] — 2026-09-24

### Added

- The frontend reads in German, Chinese and Hungarian. Chinese label files
  (`zh.labels.xlf`, `zh.locallang.xlf`, `zh.forms.xlf`, `zh.powermail.xlf`)
  and the missing Hungarian ones are new; the German and Hungarian files are
  complete again (about 150 German and 270 Hungarian labels still showed the English
  text). This covers pagination, navigation and skip links, search, the consent
  banner, chart summaries, the Form Framework forms and the Powermail hints.
  The frontend labels of 22 elements (charts, product gallery, mega menu, GDPR
  banner and others) have German, Chinese and Hungarian files too.
- The theme-preset overview (`/themes`) is translatable. The generator
  (`Build/Scripts/build-preset-overview.php`) now writes every sentence and
  label to `Resources/Private/Language/presets.xlf` and renders it through
  `f:translate`; German, Chinese and Hungarian translations ship with it.
- The feedback form's rating options have labels in `forms.xlf`, so they
  follow the site language.
- A unit test checks that every German, Chinese and Hungarian label keeps
  the placeholders, ICU arguments and markup of its English source, and that
  the preset overview is translated completely.

### Fixed

- The RSS link in the blog feed widget had an English `title` in every
  language; it now uses the translated "Recent posts" label.

## [4.4.2] — 2026-09-23

### Fixed

- Solr result links no longer answer 404. The EverythingOn example that
  `webconsulting/solr-defaults` imports turns on site highlighting, which
  appends `sword_list[]` and `no_cache` to every result URL; TYPO3 v14 rejects
  such a query string without a cHash. The set now switches it off.
- The sitemap demo (`sitemap-grid`) and the utility bar demo (`utility-bar`)
  link the styleguide's own pages instead of placeholder paths such as
  `/pricing`, `/docs` and `/legal/imprint`, and "Book a call" on the TYPO3 v14
  strategy page opens the Powermail callback form instead of `/contact`.

### Changed

- `desiderio:styleguide:seed` resolves `{{page:<slug>}}` placeholders in
  element fixtures too, and finds pages it does not create itself (the
  Powermail demo pages) by slug below the seeded root. It seeds the Powermail
  demo pages before any content, so such links resolve on the first run.
- Tests fail for a fixture that links a plain path or a placeholder the
  seeder cannot resolve.

## [4.4.1] — 2026-09-23

### Fixed

- The Powermail Lab page shows its intro and form list in German on `/de/`.
  The seeder put the German rows on the page's translation record, where
  TYPO3 never shows content, so German visitors saw the English text. They
  now sit on the lab page itself, each linked to its English row.
- German Powermail demo texts use umlauts ("für", "Rückruf", "Priorität")
  instead of "fuer", "Rueckruf" and "Prioritaet".

### Changed

- Shorter wording for the Powermail Lab intro and form list, with
  "Powermail" capitalised.

## [4.4.0] — 2026-09-23

### Added

- `lib.pageHeadingOwnedByContent`, a TypoScript registry for content that
  renders the page's `<h1>` itself. When any entry renders something, PAGEVIEW
  sets `pageHeadingOwnedByContent` to `1` and `d:organism.pageHeader` (new
  argument `headingOwnedByContent`) leaves the page-title `<h1>` out. Desiderio
  registers the routed EXT:news detail view; extensions and site packages add
  their own keys (100 and up) by page, plugin argument or content type, and
  EXT:skillflow 1.8.1 registers its skill detail plugin. See
  "Page templates → One h1 per page" in the manual.

### Fixed

- News detail pages in a blog tree (`DesiderioBlog` archetype) printed the
  list heading and the article headline, two `<h1>`. The list heading now
  stands down like the page header.
- Corporate preset: a page without the page-title band (news or plugin detail
  view) pulled its content up over the breadcrumb. It now starts below it.
- The RTE combinations styleguide page had nine `<h1>` in its rich text next
  to the page title. The fixture now uses h2–h6.

### Changed

- The `desiderio` RTE preset no longer offers "Heading 1": the page template
  renders the page's only `<h1>`, so rich text starts at `<h2>`. Stored `<h1>`
  markup still renders; the editor turns it into a paragraph when the record is
  opened and saved.
- All page templates pass `headingOwnedByContent="{pageHeadingOwnedByContent}"`
  to the page header. Overridden page templates keep working (the argument is
  optional) but only react to news detail views until they pass it too.

## [4.3.4] — 2026-09-23

### Changed

- The page-module and Visual Editor screenshots show the rewritten pages and
  the current site names. `Build/Scripts/capture-backend-screenshots.mjs`
  re-captures them after you sign in to the backend in the window it opens.

## [4.3.3] — 2026-09-23

### Fixed

- **Links to a content element land on it.** Content Block elements rendered
  no `id="c<uid>"`, so `t3://page?uid=12#c345` links went nowhere.
  `lib.contentBlock` now prepends an empty `<a id="c<uid>"></a>`, as
  fluid_styled_content does; no template changes, and core types keep the id
  of their ClassicContent layout.

## [4.3.2] — 2026-09-23

### Fixed

- **One `h1` per page.** The blog's category, tag, author and archive lists
  and the Article Hero element rendered a second `h1` under the page title.
  They head their section with an `h2` now, at the same size.

## [4.3.1] — 2026-09-23

### Fixed

- **Collections kept generic filler instead of their items.** When an element
  had one collection and an `image` list after it in its JSON, the resolver
  read the image as the collection (both carry `title`), so 22 Astryx elements
  showed generated filler. Declared fields are never taken for a collection
  now, and a guessed match never replaces a collection's own items.
- **Listed items keep their count.** A fixture that lists two items gets two;
  only an empty collection is filled to three. Desiderio's own seed output is
  unchanged.
- Files without a title no longer show their hashed file name as hover text.

## [4.3.0] — 2026-09-23

### Changed

- **All copy rewritten: shorter, plainer, British English.** The home and
  showcase pages, the chapter intros, the corporate starter (every subpage
  now has its own text), the success stories (marked as examples), the legal
  pages, the news, blog, form and core-element demo content, and the
  `fixture.json` and `library.json` of all 244 content elements. Facts follow
  one canon: 244 elements, 62 components, 15 presets, PHPStan level 8, the
  published prices. Testimonials that praise the product are labelled as
  examples.
- **German demo content** (`library.de.json`) is the German version of the
  rewritten English for every element: same keys and items, formal "Sie",
  German number and date formats.
- **No real companies as customers, partners, investors or press.** The logo
  walls use 22 fictional brands as transparent SVG logos that turn light in
  dark mode; the 53 real-brand SVGs under `Resources/Public/Styleguide/Logos/`
  are removed.
- **Showcase screenshots are taken from the rewritten pages.**
  `Build/Scripts/capture-showcase-screenshots.mjs` captures them with presets
  and dark mode applied and gives each file a content hash, because the FAL
  seeder never re-imports a known name. The home hero shows live theme preset
  cards instead of a backend screenshot with retired copy.
- Element names use British spelling: Centred …, Organisation Chart.
- The seeded blog comment is an example that explains moderation, not a QA
  note.

### Fixed

- **Core tables lost every column after the second.** The table processor
  read `imagecols` (default 2) instead of the table's `cols`.
- **Text & Media and Text & Images placed images against core's values:** 17
  (in text, right) rendered above, 18 (in text, left) below and 25 (beside
  text, right) on the left.
- The sitemap grid's Imprint link pointed at the terms page.
- `desiderio:blog:seed-pages` refuses to run without `--root` (it seeded
  English demo posts into every blog) and never overwrites SEO fields an
  editor already filled.

## [4.2.1] — 2026-09-20

### Fixed

- Thirty-one content elements threw away the alternative text an editor typed
  on an image. They passed a literal `alt=""` to `f:image`, so the field was
  offered in the backend, translated with the rest of the page, and then never
  reached the markup. Each now passes the file reference's own `alternative`,
  which leaves the decorative case untouched — an empty alternative still
  renders `alt=""` — while an image that carries meaning says so. A unit test
  fails on any template that reintroduces the literal.

## [4.2.0] — 2026-09-19

### Fixed

- **Every `outline` button and badge rendered a transparent border.** React
  composes shadcn classes through `cn()`, whose tailwind-merge drops the base
  token as soon as a variant sets the same property. Fluid has no such merge:
  base and variant land in one class attribute and the compiled stylesheet's
  order decides — and Tailwind emits `.border-transparent` after
  `.border-border`, so the base always won. The generator now moves the base
  border colour into the variants that do not set one, and
  `GeneratedClassConflictTest` reads the built bundle and fails on any
  base/variant token pair that would repeat the mistake.
- The Solr sorting dropdown opened off-screen to the left below `sm`.
- **Painted bands lost their ink.** A band that paints itself `--primary` or
  `--foreground` (`cta-banner`, `content-highlight`, `feature-highlight`, the
  CTA banner variant) sets `color` on the band and expects its copy to inherit,
  but the content-frame rules repaint every descendant heading and paragraph to
  `--foreground` / `--muted-foreground` — near-black on a near-black band. The
  bands now own their ink. Only the section-painted variants (`bg-primary` and
  friends) had ever been handled.

### Changed

- Components carry extra attributes through one escape hatch. `d:atom.button`,
  `d:atom.badge`, `d:atom.link`, `d:atom.typography` and `d:molecule.card` take
  `attributes="{id: 'x', 'aria-label': 'y'}"` instead of dedicated `id` /
  `itemprop` arguments, which rendered `id=""` and `itemprop=""` on every
  element — 241 empty attributes on the start page alone, now none.
- `d:molecule.card` takes `tag` (`article`, `section`, `aside`, `figure`,
  `li`), the Fluid equivalent of shadcn's `asChild`, so a card can be the
  sectioning element it stands for.
- `d:atom.badge` takes `href`/`target` and renders an anchor — shadcn's
  `asChild` case for removable filters and tag links.
- A mobile-first section rhythm: `d:layout.section` steps its vertical padding
  down on small screens (default `py-10 md:py-24` instead of `py-16 md:py-24`),
  and the split hero no longer pads on top of it. The hero, both CTAs and the
  product shot now fit above the fold at 390px.
- Image enlargement is a component. `d:molecule.lightbox` replaces the raw
  trigger markup that seven content elements had copied, with its own
  `lightbox.open` / `lightbox.close` labels instead of the generic dismiss one.
- The atomic-design conformance allowlist is down to the eight chart elements
  whose SVG really is the content. Store badges and the styleguide's viewport
  switcher use registry icons (`brand-apple`, `brand-google-play`, `tablet`,
  `smartphone`), the Solr active filters are badges, the Solr sorting panel
  uses the popover tokens, last searches and the news prev/next teasers are
  cards.
- The footer wordmark and the news "more" link clear the 24px WCAG 2.2 AA
  minimum target size.

- Components stopped emitting empty attributes altogether: `d:layout.section`
  and `d:atom.link` lost arguments (`id`, `style`, `role`) that no template
  passed, and `d:molecule.card` moved `role` into `attributes`. A start page
  that carried 300+ empty `id=""`, `itemprop=""`, `style=""` and `role=""`
  attributes now carries none.
- `BlogCommentFormFactory` read the FriendlyCaptcha test-mode setting through
  its own copy of the constant, bypassing the production guard and
  `friendlyCaptchaForceReal` that `FriendlyCaptchaBypass` enforces for every
  other Desiderio form. It now goes through `FriendlyCaptchaBypass::isEnabled()`.

### Removed

- `StyleguideShowcasePages` (3402 lines) is a facade over seven focused classes
  in `Classes/Data/Showcase/`; the seeded content is byte-identical.
- The template linter grew a typed model — `LintRule` and `LintSeverity` enums
  replace nine string constants and a hand-synchronised rule table, and
  `LintOptions::$rules` is no longer nullable. `TemplateLinter` 818 → 485 lines
  after `FluidCallParser` and `PartialRootResolver` moved out.
- 13 pass-through wrappers, three copies of the collection-shape helpers, two
  duplicated catalog entry builders and four ViewHelper copies of request /
  CSP-nonce handling are gone; `StyleguideFixtureResolver` 1201 → 878 lines
  with its public surface down from 40 methods to 8. Net across `Classes/` and
  `Tests/`: about 6 200 lines deleted against 1 000 added.
- `STYLEGUIDE_PAGE_PRESETS`, `CONTENT_TYPES_PAGE_NAV_TITLE` and
  `StyleguideDemoValueGenerator::buildReadableFileTitle()` were unreachable.

## [4.1.7] — 2026-09-18

### Changed

- The Powermail set imports FriendlyCaptcha's Powermail TypoScript and
  PageTsConfig itself (guarded by `extensionLoaded`) instead of depending on a
  `studiomitte/friendlycaptcha` Site Set, which only the retired fork shipped.
  Sites that listed that set must drop the line.

## [4.1.6] — 2026-09-13

### Fixed

- Declare `typo3/cms-fluid-styled-content` as a requirement. The
  `webconsulting/desiderio` site set has depended on the
  `typo3/fluid-styled-content` set since 4.1.1, but nothing required the
  package providing it, so an installation without it saw the base set — and
  everything depending on it — become unavailable, and TYPO3 refused the site
  with `Site main depends on unavailable sets`.
- Require the upstream `t3g/blog` instead of a retired fork. The `^15.0.3`
  constraint and its VCS repository entry only ever resolved against a
  repository that no longer exists, which broke dependency resolution for
  every consumer.

## [4.1.5] — 2026-09-13

### Fixed

- The site title printed as the literal text `site.configuration.websiteTitle`
  on any site whose configuration omits `websiteTitle`. Fluid's elvis operator
  treats an operand it cannot resolve as a literal string, so the intended
  fallback to the site identifier never ran. Affected the footer, the header,
  the SEO meta and the structured data.
- The footer no longer invents legal links. Without a configured
  `desiderio.footer.legalPageIds` it appended `imprint`, `privacy` and
  `accessibility` to the site root, which answered 404 on every site without
  those pages. Sites that configure them are unchanged.

## [4.1.4] — 2026-09-13

### Fixed

- The FriendlyCaptcha test-mode guard warned on every single request to a site
  that has the setting enabled in Production, rather than once. On the
  reference lab that was 308 identical lines in one log. The guard itself is
  unchanged — test mode is still ignored in Production — but the misconfiguration
  is a standing state, so it is reported once per site per worker.

## [4.1.3] — 2026-09-13

### Fixed

- Two section-header comments that the 4.1.0 split of `components.css` cut in
  half left `components-02-controls.css` and `components-03-elements.css`
  ending inside a comment. The published `desiderio.css` therefore carried the
  remains of those headers as raw text in front of the `.badge` and `.section`
  rule blocks, which browsers discard as one invalid rule — the base `.badge`
  and `.section` declarations never applied, only their modifier classes did.
  Strict parsers rejected the file outright; a Vite build consuming it aborted
  with `Invalid empty selector`.
- `Build/Scripts/build-desiderio-css.mjs` now refuses to concatenate a partial
  that ends inside a comment, or that closes one it never opened, instead of
  writing a file whose damage only appears in the consumer.

## [4.1.2] — 2026-09-13

### Fixed

- Allow `webconsulting/visual-editor-enhancements` 1.x. The constraint still read
  `^0.8 || dev-main`, so installing the extension's first stable release conflicted with
  Desiderio.

## [4.1.1] — 2026-09-13

### Fixed

- The Desiderio site set now declares `typo3/fluid-styled-content` as a dependency.
  `lib.contentElement` is *assigned* by fluid_styled_content, which resets the object and
  discards root paths registered before it. Desiderio extends that object, so without the
  dependency TYPO3 was free to order fluid_styled_content later and silently drop the
  ClassicContent templates — which happened as soon as a site added another set pulling
  fluid_styled_content in (for example Agent Nexus), breaking every classic content element
  with an unresolvable template.

## [4.1.0] — 2026-09-12

### Added

- A Fluid 5 lint gate: `desiderio:templates:lint` parses every shipped template
  with the runtime rendering context and reports unknown ViewHelpers, unknown
  or missing arguments, undeclared namespaces, unknown components, orphaned
  partials and removed constructs. Namespaces of extensions that are not
  installed are skipped unless `--strict`.
  `Tests/Functional/Templates/ShippedTemplatesLintTest` runs it over the whole
  extension and requires zero errors.
- An atomic-design conformance test that enforces the layer graph (atoms use no
  molecules or organisms, molecules no organisms, organisms only in page
  templates), the content element contract (at least one component inside a
  section root, no partials) and the absence of raw button, card, badge,
  heading and icon markup outside the component library. Reviewed exceptions
  live in `Tests/Unit/Fixtures/atomic-allowlist.php` with a reason each.
- Seven shared molecules — `SectionIntro`, `ActionGroup`, `Figure`,
  `FeatureItem`, `Stat`, `Pagination`, `CaptchaPlaceholder` — and nine icons
  (arrow-up/down, chevron-up, trending-up/down, minus, x, play, quote).
  The component library grows from 53 to 60 typed components.
- `Tests/Functional/Components/ComponentRenderingTest` renders every component
  once with a minimal argument set, as a regression guard for Fluid 5 strict
  argument validation.
- `Build/Scripts/report-atomic-usage.php`: a read-only report of the component
  histogram per content element and the raw class signatures that recur across
  elements.
- One `npm run build` that runs every generator in order, and
  `Build/Scripts/check-generated-assets.sh`, which rebuilds and fails on a diff
  under `Resources/Public`.
- Solr search filters are checkbox groups: `Facets/Checkbox.html` plus the new
  `Molecule/FacetCheckbox` render every facet option as a real checkbox with its
  result count, a `<noscript>` link fallback and a 44px touch target. Checking a
  box navigates to the add/remove URL — `Resources/Public/Js/solr-facets.js`
  (40 lines, same-origin checked, no AJAX) only saves the extra click. A
  "Reset filters" link appears once something is filtered, the `type` facet uses
  `operator = OR`, and a `category` facet on `category_stringM` is configured.

### Fixed

- Four Powermail field partials closed `</d:molecule.field>` without opening
  it, the reset field used the non-existent `f:form.reset` ViewHelper, and the
  Create/Confirmation templates declared `f:argument` inside `f:section`, which
  Fluid 5.3 rejects. The new lint gate found all of them.
- Removed 475 unused `xmlns:` declarations (mostly backend previews) and
  switched the Solr templates to the canonical TYPO3 Fluid namespace URI.

### Changed

- Pagination markup lives in `Molecule/Pagination`; the News and Blog partials
  are thin call sites. **Deprecation note for sitepackages:** the never-registered
  partials `Resources/Private/Partials/Pagination.html`,
  `Partials/Pagination/Pagination.html` and `Partials/List/Pagination.html`
  were removed. They were dead in this package (no `partialRootPaths` pointed
  at `Resources/Private/Partials/`), but a sitepackage that copied those paths
  into its own configuration must now render `<d:molecule.pagination …/>`
  instead; `Resources/Private/Extensions/News/Partials/List/Pagination.html`
  shows the argument mapping.
- The captcha placeholder that four templates repeated verbatim is now
  `Molecule/CaptchaPlaceholder`, and the override partial set moved from
  `Resources/Private/FormCaptchaOverride/` to
  `Resources/Private/Form/CaptchaOverride/`.
- `Resources/Public/Css/components.css` had no generator; its rules are now
  four partials in the manifest of `Resources/Public/Css/desiderio.css`. The
  file is gone — projects that imported it directly should import
  `desiderio.css` (or the Vite entry point) instead.
- PHPStan runs at level 8 from a single `phpstan.neon` with no baseline; the 46
  findings the baseline hid are fixed. Rector (typo3-rector, UP_TO_TYPO3_14)
  and php-cs-fixer (typo3/coding-standards) now run over the codebase, and the
  v14 upgrade-wizard namespaces are in use.
- PHPUnit 12/13 with `typo3/testing-framework ^9.5`; the configurations moved to
  `Build/phpunit/UnitTests.xml` and `Build/phpunit/FunctionalTests.xml`.
- `ext_localconf.php` drops its defensive array juggling (173 -> 100 lines), and
  the `--allow-production` guard the seed commands repeated moved into
  `ProductionContextGuard`.
- README is 113 instead of 358 lines; its reference material moved into the
  manual (icon fonts, optional integrations, page templates, Visual Editor,
  console commands, build and Innesto pages). `SPECIFICATION.md` is folded into
  `Documentation/Developer/DesignPhilosophy.rst`.

### Removed

- The dead `styles.templates.*` site settings (the live registration is
  `lib.contentElement.*RootPaths`; index 300 is documented as the sitepackage
  override hook).
- The feature-video render and verify scripts, which produced video files that
  were never shipped. The video content elements stay.
- `Resources/Private/Partials/`, `phpstan-baseline.neon`, `phpstan.neon.dist`,
  `phpunit.xml.dist`, `Build/Scripts/check-tailwind-built.sh`,
  `Documentation/ShadcnUpgrade.md` (now `Developer/ShadcnSync.rst`) and the
  empty `Classes/DataProcessing/` and `Classes/Upgrades/` directories.


### Also in this release (previously unreleased since 4.0.6)

#### Fixed

- Updated the disposable QA installation to TYPO3 14.3.6 and aligned its
  requirements and CI matrix with the extension's existing security floor.
- Replaced deprecated icon URL generation with TYPO3's public System Resource
  API, preserving stable URLs for both native and Content Block icons.
- Fixed lazy code-language detection in Vite modules and added a browser
  regression check for loading, highlighting, and escaped output.
- Clear the QA application's TYPO3 caches after Vite builds so cached pages
  do not reference deleted asset filenames.
- Make the focused audit command enforce the existing strict audit test,
  and avoid running that audit twice in the full test suite and CI.
- Use the shared definition registry for provider seeding and nested collection
  cleanup, with database regressions covering ownership and native fixtures.

#### Changed

- Added a local DDEV configuration using PHP 8.4, Node 24, and the existing
  SQLite QA app. The test runner now includes functional tests and Composer
  validation/audit by default and supports explicit PHP 8.4/8.5 selection.
- Updated PHPUnit's functional configuration to its current schema and
  resolved the direct deprecation it exposed.
- Restricted Tailwind scanning to actual rendering inputs, including RTE
  alignment and PHP-generated icon classes. Documentation changes no longer
  alter the CSS bundle; the rebuilt bundle is about 13% smaller.
- Simplified the pre-commit CSS gate to Git path checks, removing its duplicate
  source list, covering npm build dependencies, and rejecting unstaged CSS.
- Refreshed both npm lockfiles to resolve the reported dependency advisories.
- Updated installation, migration, architecture, and contribution guidance;
  converted the two developer guides to renderable reStructuredText.

#### Removed

- Twelve completed one-time migration, extraction, and debugging scripts.
- Obsolete collection projection helpers, duplicate request normalization,
  unused templates, and the duplicate Powermail control-class generator.
- The provider-specific collection adapter, duplicate seeding branch/cache,
  unused definition override, and pass-through catalog host helper.
- Superseded audit snapshots, an obsolete rebuild plan, old documentation
  settings, and four unreferenced screenshots. Existing-content upgrade
  wizards and their verification tools remain supported.

## [4.0.6] — 2026-08-27

### Security

- Raised the TYPO3 runtime floor to 14.3.6 and refreshed the complete Composer
  dependency graph so the extension cannot install with the superseded core
  patch levels.
- Updated the frontend toolchain lockfile to remove the published `nanoid`
  denial-of-service advisory.

### Changed

- The development integration now tests against the v14-ready Blog 15.0.3
  release from the maintained fork.
- Regenerated the checked-in Fluid control primitives from the current pinned
  shadcn preset recipe, including its improved focus-visible field states.
- Raised the local functional-test memory limit to 1 GiB for TYPO3's compiled
  dependency-injection container on the current dependency set.

## [4.0.5] — 2026-08-07

### Fixed

- The shared page header now uses the native shadcn H1 typography variant:
  36 px on compact screens and 48 px on desktop. This keeps inner-page titles
  clearly hierarchical without restoring the oversized legacy masthead.

## [4.0.4] — 2026-08-07

### Changed

- Corporate content, sidebar and search pages now reuse the shared atomic
  PageHeader Organism for one consistent, compact H1 treatment. News detail
  views continue to suppress the page header in favour of the article H1.

### Fixed

- Restored the standalone element-library preview on TYPO3 14 by configuring
  its `FLUIDTEMPLATE` through the supported `file` property.
- Added the disposable TYPO3/Vite browser harness and made it exercise built
  production assets. The release passes 263 anatomy previews and 1,578
  responsive, theme and accessibility renders without findings.
- Restored the PHP 8.4/8.5 unit, functional and PHPStan quality gates.

## [4.0.3] — 2026-08-06

### Fixed

- Header, breadcrumb and footer Organisms now own their complete Fluid markup.
  Component rendering no longer delegates to page partials whose template
  paths are unavailable inside an isolated Fluid component context.

## [4.0.2] — 2026-08-06

### Fixed

- Default element-library seeds now exclude `featuredemo` as well as every
  `video` CType. Video-capable components remain available behind the explicit
  `--include-video` option.

## [4.0.1] — 2026-08-06

### Fixed

- Added the official `Configuration/ViteEntrypoints.json` declaration required
  by `vite-plugin-typo3`, so project builds discover both Desiderio entries.

## [4.0.0] — 2026-08-06

### Changed

- Replaced direct TypoScript asset lists with the official
  `praetorius/vite-asset-collector` integration and benchmark-compatible Vite
  entries. No custom manifest reader, dev-server detector or asset ViewHelper
  is part of Desiderio.
- Replaced the inherited Fluid Styled Content dependency with Desiderio's own
  `ClassicContent` TypoScript, Fluid layouts, templates and partials.
- Raised the runtime floor to PHP 8.4 and the CI matrix to PHP 8.4/8.5.
- Introduced a typed organism layer for the site header, page header,
  breadcrumb and footer while keeping independent page and content trees.
- Made video demos explicitly opt-in. Default seeds create no video content or
  media; the accessible video Content Blocks and generation tools remain.

### Removed

- Removed all generated demo video files and existing video seed payloads.

## [3.8.2] — 2026-07-26

### Fixed

- **The footer's legal nav can no longer wrap raggedly.** The 1024 px stacking
  breakpoint was tuned to this site's own strings; it held for three short
  links and a short copyright and nothing else. Measured on the built site: add
  two more legal links, or a copyright with an address in it, and "Imprint
  Privacy" sat on one line with "Accessibility" ragged underneath again — from
  1025 px up, where no breakpoint was watching. The legal row is now `nowrap`
  (and each label `white-space: nowrap`) while the bar is a row, so its
  min-content width becomes the grid track's floor and the copyright — the one
  part that loses a line gracefully — takes the squeeze instead. Wrapping is
  restored inside the stacked block, where the nav is centred and an extra line
  is the right answer rather than a defect. Verified at 1025/1100/1200/1280/1440
  with five links, a long copyright and German labels: one row, no overflow, in
  every combination.

## [3.8.1] — 2026-07-26

### Fixed

- **The corporate preset no longer cancels the footer's responsive stacking.**
  `preset-corporate.css` re-declared `.desiderio-footer__inner` with the same
  `1fr auto 1fr` grid the base theme already has; loading after
  `desiderio.css`, that duplicate silently overrode the 1024 px stacking rule,
  so sites on the corporate preset kept the ragged three-column footer at
  every narrow width. Presets style look, not structure — the duplicate is
  gone.

## [3.8.0] — 2026-07-26

### Fixed

- **The definition registry sees every host's elements, not only this one's.**
  `getDefinitions()` scanned `EXT:desiderio/ContentBlocks/ContentElements` and
  nothing else. The seeding cleanup derives its list of collection child tables
  from those definitions, so a downstream extension's child rows were never
  deleted: every reseed left the previous run's rows behind, still `deleted=0`,
  pointing at content elements that no longer existed. One lab install had
  1,501 live person rows of which 162 were reachable. The registry now scans
  every host returned by `ElementCatalog::hostExtensions()` — the same list the
  element library already uses, so registering `libraryHostExtensions` is all a
  provider needs. Elements from other extensions must declare an explicit
  `typeName:`; guessing one from a directory name would invent a wrong CType.

## [3.7.0] — 2026-07-26

### Fixed

- **Shared RecordTypes are found in downstream extensions.** `getRecordTypeFields()`
  resolved its search path relative to this package, so a Collection declaring
  `foreign_table:` in another extension resolved to an empty field list. The
  seeders then wrote child rows whose File fields were silently left at `0` —
  every portrait, logo and avatar inside a shared collection came out blank,
  with no error anywhere. Extensions now add their own directory by appending an
  absolute path to
  `$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['desiderio']['recordTypePaths']`,
  the same convention as `libraryHostExtensions`. Paths stay absolute because
  the method is pure and is called from unit tests with no TYPO3 bootstrap.
- **Generated demo values respect a field's `max:`.** A field declaring
  `max: 24` is a short column, and generated copy is written for readability
  rather than width, so an INSERT could fail with "Data too long for column"
  and abort an entire seeding run. Defaults are now cut to fit. This surfaced
  the moment the fix above made shared RecordType fields visible for the first
  time.

## [3.6.0] — 2026-07-26

### Added

- **A themes page that shows all fifteen presets at once, live.** "What
  changes if I pick a different preset" is a question a table answers badly
  and a sample answers immediately. The seeded `/themes` page carries one
  card per preset — real buttons, badges, fonts and corner radius, painted by
  that preset's own tokens — followed by a matrix of everything that is not
  colour: heading, body and code faces, radius, control density, focus-ring
  width, elevation and icon library.

  This works because `Build/Scripts/build-preset-overview.php` re-scopes every
  preset from `body[data-shadcn-preset="…"]` to
  `[data-shadcn-preset-sample="…"]` in a generated
  `Resources/Public/Css/preset-samples.css`, so a card can carry a preset and
  fifteen of them can paint themselves on one document. Nothing on the page is
  a screenshot, and nothing is written by hand: the same script generates the
  cards and the matrix from `shadcn-theme.css` and `IconRegistry`, so the page
  cannot describe a preset differently from how the preset renders.
  `Tests/Unit/PresetOverviewTest.php` fails if the committed artefacts fall
  behind the stylesheet.

  New `DesiderioThemes` backend layout (EN/DE/ES/FR/HU labels); showcase pages
  may now request their own layout via `backendLayout`.

- **Library folders keep their host scope on reseed.** `desiderio_grande`
  registering itself as a library host made every plain
  `desiderio:library:seed` of an existing folder pull in its whole 250-element
  catalog. Without `--hosts`, the seed now infers the allowed hosts from the
  records already in the folder (a fresh folder still gets every registered
  host) — a host extension installed later has to be opted in explicitly.

### Fixed

- **The page footer stacks before it wraps.** The brand / copyright / legal
  bar is a `1fr auto 1fr` grid that needs roughly 1000 px; between 768 px and
  that width the legal links wrapped into a ragged second line. The footer
  now stacks — centered, as one unit — at the shared 1024 px breakpoint.

## [3.5.2] — 2026-07-26

### Fixed

- **The categorized-content menu renders its records.** Desiderio's template
  handed the Menu partial `{menu}`, but core's processor exposes the matched
  rows as `{content}` — the override had never listed anything. The template
  now builds the same card grid from the rows, each card linking to the
  record on its page; the library demo tags the table + textmedia demos (the
  quote CType assumed before does not exist), so the demo shows a real
  two-item menu.

## [3.5.1] — 2026-07-26

### Fixed

- **The categorized-menu demos no longer 500 — and neither does the element.**
  Core's `menu_categorized_content` TypoScript inlines
  `field:selected_categories` into `IN(|)`; with no categories selected that
  is `IN()` — a SQL syntax error the moment an editor inserts the element
  without picking categories. Desiderio's set now skips the query processor
  when the field is empty (the template renders an empty menu instead). The
  library seed additionally gives each folder two demo categories, points
  both categorized-menu records at them and tags the quote + table demos, so
  the menu demo lists real records instead of nothing.

## [3.5.0] — 2026-07-26

### Added

- **The browser harnesses run in CI.** `Build/CiApp/` is a disposable TYPO3
  application — SQLite, no services; `bootstrap.sh` goes from nothing to a
  seeded element library and `php -S` serves it. The new `browser-qa`
  workflow boots it on every push and pull request, renders every seeded
  element and fails on findings: the anatomy survey plus the tier‑1 sweep
  (base preset, light + dark, 390/768/1440), with the full tier set one
  `workflow_dispatch` away and the HTML report attached as an artifact.
  Elements gated on extensions the app does not install (powermail, innesto)
  are covered by the lab sweep instead.
- **Spacing is enforced, not aspirational.** The last ~79 margin/padding/gap
  literals moved onto the `--d-spacing-*` ramp; list-marker indents and one
  optical baseline nudge became `em`, because they must scale with their
  font. The new zero-tolerance audit category `css_untokenised_spacing`
  allows `0`, `auto`, percentages, negative values and `em` — a positive
  `px`/`rem` literal on a spacing property now fails CI.
- **`css_static_multicolumn` replaces the `css_no_responsive_rule` advisory.**
  Classifying all 99 flagged elements showed every one is a single-column
  stack, an icon-gutter grid or a wrapping flex row — none needs a
  breakpoint, and the 390 px sweep proves each render. What the advisory was
  actually for is now sharp enough to gate: two or more content-sized grid
  tracks (or `column-count ≥ 2`) with no width media query fail CI;
  `auto-fit`/`auto-fill` grids reflow on their own and are exempt.
- **The anatomy survey can no longer sleep through a broken render.** A 500
  delivers a perfectly loadable error page, which used to survey as "no
  anatomy" and stay green; non-2xx previews are now `render-failed` findings
  and a non-empty finding list sets the exit code.

### Changed

- **The template dependencies are declared.** The first install without the
  lab's stack (the CI app) turned up 58 elements failing on `f:render.link`,
  which only `webconsulting/visual-editor-enhancements` provides (TYPO3 v14
  core covers `f:render.text`). `composer.json` now requires
  `friendsoftypo3/visual-editor` `^1.8` and
  `webconsulting/visual-editor-enhancements` `^0.8 || dev-main`. The latter
  is distributed via Git, not Packagist — projects installing desiderio add
  `https://github.com/dirnbauer/typo3-visual-editor-enhancements.git` as a
  VCS repository.
- The pie chart's element-library demo shows the **large** variant, matching
  the size at which the other chart demos present themselves.

### Fixed

- **Destructive text on its own wash meets WCAG AA.** The shadcn registry
  recipe pairs `text-destructive` with `bg-destructive/10`, which measures
  4.0:1 in light mode — the sweep's last seven findings, all on the Powermail
  alert box. `alertDestructive`, `flashDestructive`, `buttonDestructive` and
  the server error-summary heading now use `--d-danger-text` (the hue pulled
  30 % toward `--foreground`), applied in the primitive generator so the
  synced recipes stay reproducible. The full-catalog sweep is at **zero
  findings** for the first time.

## [3.4.0] — 2026-07-25

### Changed

- **The Layout field returns to the Appearance tab, marked as reserved.**
  3.3.0 removed it because it rendered nothing; keeping the field visible with
  an honest in-form description ("Reserved for a future version — currently
  has no visual effect", EN + DE) preserves stored values and lets a later
  version give it meaning without any migration. Frame and the space fields
  remain fully wired and audit-enforced; `layout` is exempt from
  `appearance_field_unwired` until it gains its mapping.


## [3.3.0] — 2026-07-25

### Changed

- **The Appearance tab now does what it says.** Core's `TYPO3/Appearance`
  basic put four controls (Layout, Frame, Space Before/After) into all 244
  element forms, and none of them rendered anywhere — editors changed a
  dropdown and nothing happened. It is replaced by `Desiderio/Appearance`:

  - **Frame** is the Section surface picker (page background, muted, card,
    accent, primary, secondary), feeding the Section component's existing
    surface system with correct foreground pairing. An editor's choice
    overrides a template's own background default (only `cta` sets one).
  - **Space before/after** adds outer section margin on the spacing ramp,
    keeping core's value set (`extra-small…extra-large`) so stored content
    stays portable. Classes: `frame-space-before-*` / `frame-space-after-*`.
  - **Layout is gone from the form.** Core's "Layout 1…3" has no meaning in
    this design system; stored values remain in the database untouched.

  All 227 section-rendering templates pass the fields to
  `<d:layout.section>`; the 17 utility elements (footers, floating banners,
  dividers) carry no appearance tab, because a section surface has no meaning
  there. Guarded twice: the audit's `appearance_field_unwired`
  (zero-tolerance) fails any element whose template does not consume the
  fields, and the structure test bans `TYPO3/Appearance` outright.

### Fixed

- The new basic's palette initially reused core's `frames_palette`
  identifier. tt_content palettes are GLOBAL, so core's palette (with
  `layout`) was overwritten for every type still using it — all 19
  EXT:innesto elements threw `RecordPropertyNotFoundException` on render,
  because their compiled definitions still declared `layout` while the record
  no longer carried it. The palette is now `desiderio_frames_palette`. Caught
  by the render sweep before release.


## [3.2.0] — 2026-07-25

The element library becomes a service any theme extension can plug into,
instead of a fixed list of two providers. Desiderio still ships the elements
and the seeding, previewing and search machinery; a second theme now supplies
its own elements and its sites list only those.

### Added

- **Provider registration.** An extension joins the element library catalog
  with one line in its `ext_localconf.php`:

  ```php
  $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['desiderio']['libraryHostExtensions'][] = 'my_theme';
  ```

  It then needs only the documented per-element file contract. Registration
  stays opt-in rather than being derived from the Content Blocks registry:
  that API is `@internal`, and auto-ingesting every block-shipping extension
  would fill the picker with elements that carry no demo content, keywords or
  descriptions. The resolved host list is part of the catalog cache
  fingerprint, so installing a provider invalidates the cache on its own.
- **`elementLibrary.hosts`** site setting — a comma-separated list of the hosts
  a site's picker offers (`"desiderio,innesto,core"`; `core` means the native
  TYPO3 content types). Empty keeps the previous behaviour of listing every
  installed provider. Search results, suggestions and "did you mean" are
  scoped to the same list, so a site never proposes an element it cannot style.
- **`desiderio:library:seed --hosts=…`** — seeds a site's library folder with
  the matching subset. Records of other hosts are pruned from that folder as
  usual, so each site's demo records mirror its own theme.

### Fixed

- **Wizard icons never appeared in the picker.** Content Blocks publishes an
  element's assets under the block's *vendor* segment
  (`Resources/Public/ContentBlocks/<vendor>/<element>/`), but the catalog built
  the path without it, so `is_file()` always missed and every card fell back to
  its title. Icons now resolve through the vendor segment, with the old path
  kept as a fallback.
- **A provider's `library.json` could not reference its own assets.** Every
  file reference was resolved against `EXT:desiderio/`. A full `EXT:<key>/…`
  reference is now honoured; bare paths still resolve against Desiderio, which
  is how all of our own fixtures are written.

## [3.1.0] — 2026-07-25

### Added

- **`Documentation/Developer/DesignPhilosophy.rst`** — the design system's
  conventions, written from measurement rather than taste, with every rule
  naming the check that enforces it.
- **Type scale tokens.** `--d-leading-tight/snug/normal/relaxed` (leading is a
  function of SIZE), `--d-weight-light…display` (`display` is reserved for
  numerals that carry the message — prices, metrics, counters) and
  `--d-tracking-tight/normal/wide` (0.05em is the uppercase-eyebrow
  convention). Before these existed the catalog used 16 distinct line-heights,
  and heading-scale leadings overlapped body-scale leadings almost completely.
  692 declarations across 214 elements now use the scale; the audit gates
  `css_untokenised_typography` at zero (`line-height: 0/1` stay literal — they
  are layout resets, not typography).
- **`--d-hero-y`** — one knob for hero vertical presence,
  `clamp(4rem, 6vw + 2rem, 6rem)`. All eight heroes padded at 4–5rem while
  ordinary sections breathe 6rem at desktop: the biggest moment on the page
  had the least air. The catalog's vertical rhythm is now 96/48/24/0.
- **`18-section-anatomy.css`** — shared, zero-specificity (`:where()`) layout
  conventions: reading measure capped at 70ch (section intros) / 75ch (rich
  text, `.ce-bodytext`, content slots, legal documents), and header-unit
  alignment inherited so eyebrow, heading and subheadline cannot drift apart.
  The survey found 41 elements running paragraphs to 137ch; the finding count
  is now zero. Elements rendering outside `.desiderio-section`
  (footer-newsletter, cookie-banner) are named explicitly; the announcement
  bar is deliberately exempt (a banner line is full-width by design).
- **`Build/VisualQa/anatomy.mjs`** — renders all 288 seeded elements and
  reports padding, alignment, heading-size and reading-width distributions
  plus outliers. This survey is where the conventions came from; target after
  any element batch: 0 findings.

### Changed

- Centered section intros put `margin-inline: auto` on their capped paragraph,
  next to the `text-align: center` it belongs to — a capped block box would
  otherwise hug the start edge under a centered heading.
- Document-like elements (imprint, privacy-notice, legal-disclaimer,
  accessibility-statement, changelog) cap their measure per text node, so it
  holds in the paragraph's own font.
- The visual harness ignores console noise from third-party embeds (YouTube's
  own permissions-policy complaints), which could fail a 2,976-render sweep on
  one flaky line.

### Fixed

- `special-offer` used `font-weight: 900` (heavier than anything else in the
  catalog) and a 0.1em eyebrow tracking; both now sit on the scale.

## [3.0.1] — 2026-07-25

### Fixed

- **Chart plots were stranded inside oversized boxes.** A `max-height` on an
  `aspect-ratio` box overrides the ratio, and the SVG's default
  `xMidYMid meet` then scales the drawing to the short side and centres it. On
  a Data & Dashboards page that left `chart-sparkline` drawing 403px wide
  inside a 1166px box (763px of dead space), `chart-line` 483px short and
  `chart-stacked-bar` 391px short. All three now cap with `max-width` derived
  from the viewBox aspect, so the box always equals the artwork. Dead space
  across every chart on the page is now zero.
- `chart-sparkline` drew into a bespoke 420×150 viewBox. Because SVG font sizes
  are user units that scale with the viewBox, giving it a full-height box
  rendered its axis labels at 2.5×. It now uses the same 640×300 geometry as
  `chart-area` and `chart-line`, so its plot and its type match the neighbouring
  charts exactly (802×376, 15px labels).
- `chart-stacked-bar` declared `aspect-ratio: 16 / 9` while its viewBox is
  720×390, and its axis labels used a bespoke `0.6rem` that rendered around 9px.
  Both now follow the real viewBox and the shared type token.

### Added

- `--d-chart-plot-height`, the drawn height every wide chart settles at, so a
  page stacking several of them reads as one family. Chart plots must cap with
  `max-width: calc(var(--d-chart-plot-height) * <vbW> / <vbH>)` — never
  `max-height`, which is what broke the aspect ratio in the first place.


## [3.0.0] — 2026-07-25

### Changed (BREAKING)

- **29 collection child tables are now 12 shared record types.** Collections
  whose child field definitions were byte-identical point at a Record Type in
  `ContentBlocks/RecordTypes/` via `foreign_table:` +
  `shareAcrossTables`/`shareAcrossFields` instead of owning a table each.
  Existing installations MUST run the upgrade wizard:

      vendor/bin/typo3 upgrade:run desiderioSharedCollectionTables

  The wizard only INSERTs. Source tables are left in place — rename them to
  `zzz_deleted_<table>` once you are satisfied, and drop them later. Every
  (old table, old uid) → new uid pair is recorded in
  `tx_desiderio_collection_uid_map`, which makes the move auditable, reversible
  and re-runnable.

  Scope was set by measurement, not by column names: grouping tables by SQL
  columns suggests 83 are mergeable, but `foreign_table:` makes each sharer's
  own `fields:` inert, so only collections with identical field DEFINITIONS
  qualify. 11 groups covering 54 tables diverge behaviourally — in 10 of them on
  a single `required` flag — and were deliberately left alone. See
  `Documentation/Developer/CollectionTableConsolidation.rst`.

  Templates, fixtures and `library.json` are unaffected: field identifiers and
  the `tt_content` counter columns are unchanged by construction.

      desiderio_icon_card_link  ← benefit_cards_items, feature_carousel_items, feature_grid_3_items
      desiderio_label_value     ← case_study_featured_metrics, product_specs_specs, stats_inline_stats
      desiderio_logo_item       ← logo_carousel_logo_items, logo_cloud_logo_items, logo_grid_logo_items
      desiderio_metric_item     ← analytics_overview_items, metric_dashboard_items, stat_cards_items
      desiderio_nav_item        ← nav_pagination_items, nav_tabs_tabs, navbar_tabbed_tabs
      desiderio_icon_lead       ← feature_grid_4_items, feature_icons_items
      desiderio_label_item      ← hero_pricing_feature_items, hero_product_feature_items
      desiderio_name_item       ← hero_logo_cloud_logo_items, hero_saas_logo_items
      desiderio_person_min      ← org_chart_people, team_department_members
      desiderio_qa_item         ← faq_items, pricing_faq_question_items
      desiderio_quote_item      ← testimonial_grid_testimonials, testimonial_wall_testimonials
      desiderio_title_content   ← feature_accordion_items, privacy_notice_sections

### Fixed

- **`CollectionCleanupService` could delete a sibling collection's rows.** It
  filtered children on `foreign_table_parent_uid` alone; on a shared table two
  fields of one record produce rows with the same parent uid, so reseeding one
  field would have taken the other's content with it. It now also matches
  `tablenames` and `fieldname`, and deletes by the uids it resolved rather than
  re-running the predicate, so lookup and delete cannot drift apart. Latent
  before this release; a data-loss bug the moment any table is shared.
- `ContentBlockDefinitionRegistry` resolves `foreign_table:` to the record
  type's field list. Without it every seeder saw an empty child definition and
  would have silently seeded nothing. It also no longer needs a booted TYPO3 to
  build a definition from config.
- `CollectionRecordSeeder` writes `tablenames`/`fieldname`, taking a nested
  collection's identifier from its payload key — nested collections carry no
  explicit `column`, and without the fallback their rows were written with an
  empty `fieldname` that the TCA cannot match and no cleanup can find. Writing
  an empty `fieldname` into a shared table is now a hard error.

### Added

- `Build/Scripts/derive-collection-merge-map.php` derives the consolidation map
  from the configs, and `Build/Data/collection-merge-map.json` freezes it.
- `Build/Scripts/verify-collection-merge.php` proves zero loss by comparing a
  multiset of per-row payload hashes (payload, parent, language, sorting)
  before and after, plus file-reference resolvability. Run `compare` before any
  reseed. Reference run: 722 rows, 90 file references, PASS.
- `Tests/Unit/SharedCollectionRecordTypeTest` and two audit categories
  (`shared_collection_missing_flag`, `shared_collection_inert_fields`), gated at
  zero, covering the silent failure modes of table sharing.


## [2.14.0] — 2026-07-25

### Added

- **Per-element demo content for the element library.** Every content element
  now ships a `library.json` (and a German `library.de.json`) next to its
  `fixture.json`. The two are deliberately separate: `fixture.json` is the
  styleguide's content and sells Desiderio itself, while `library.json` has to
  look like a page the editor could keep. Payloads may be partial — anything
  omitted is completed by the demo value generator as before.
- `desiderio:library:seed --locale=de` seeds a folder from the German source
  copy, with an unconditional per-element fallback to English. This picks the
  source language of a folder; records are still written as language 0.
- `desiderio:library:urls` prints the signed preview URL of every library
  record, so visual-QA tooling never has to reimplement cHash generation.
- `Build/Scripts/audit-theme-contrast.php` proves 420 WCAG token pairs across
  all 14 presets and both schemes analytically (OKLCH → sRGB, including
  `color-mix`), which makes "check every colour scheme" a one-second check
  instead of a screenshot sweep.
- `Build/VisualQa/` renders every element at 390/768/1440 in light and dark and
  asserts overflow, text clipping, empty renders, text overlap, broken images,
  video sources that are not videos, console errors and axe colour-contrast.
- Four CSS hygiene checks in the element audit, gated at zero: non-standard
  breakpoints, `prefers-color-scheme` blocks (which would ignore the `.dark`
  toggle), raw `font-family` (which would defeat the preset font swap), and
  fixed widths that overflow a 375px phone.
- 49 demo assets under `Resources/Public/Styleguide/Library/`, generated from
  the committed prompt manifest `Build/Data/library-image-prompts.json`.

### Changed

- **Element library media is chosen by semantic role, not by hashing the field
  name.** `LibraryImageAssetProvider` maps a field to video / audio / captions /
  portrait / logo / badge / QR / product-UI / illustration / hero / editorial /
  document and picks within that role. Roles with no sane substitute return
  nothing rather than a wrong-format file. The styleguide seeder is untouched.
- The demo cast is 12 people, indexed with the same modulus as the portrait
  pool, so the face always belongs to the name.
- `resolveFixtureFields()` and `buildContentInsert()` accept an optional
  definition, letting a foreign host extension (innesto) hand in the one it
  built from its own `config.yaml`. Its elements can now carry authored demo
  content instead of falling back to the generator.
- `demoSubjects()` no longer returns eight interchangeable slogans. Those were
  the reason the picker was unreadable — the same headline appeared on dozens
  of unrelated elements.

### Fixed

- White `--destructive-foreground` on `--destructive` measured **2.89:1** in
  dark mode in every preset, and `.btn--destructive` / `.badge--destructive`
  both paint label text with it.
- `--ring` measured **2.32–2.59:1** on white in the four imported shadcn
  presets, below the 3:1 WCAG 2.4.11 focus-indicator minimum.
- `feature-numbered`'s step numeral was `color-mix(--primary 25%, transparent)`,
  which composites to **1.7:1** in both schemes — the only sequence cue a
  sighted reader gets.
- A field declared `common-media-types` and labelled "Image or Video" resolved
  to video and was handed an `.mp4` that its template rendered inside an
  `<img>`. `allowed` now only settles the role when it excludes images.
- `leaderboard`'s optional `avatar_url` takes precedence over the uploaded
  portrait and was filled with a fabricated `example.com` URL, so it both 404'd
  and hid the real image.
- Generated asset credits are no longer emitted: they land in
  `sys_file_reference.description`, which templates render as a visible
  caption. Unsplash assets keep their attribution.


## [2.13.1] — 2026-07-12

### Fixed

- Content Block collections now use Content Blocks' native relation resolution
  instead of Desiderio's custom collection query. Workspace previews no longer
  render both the live and draft versions of inline collection items.

### Changed

- Content overhaul — attribution sweep across the seeded styleguide. Every
  external extension and library Desiderio builds on now gets a direct
  thank-you, and **Netresearch's AI suite is featured throughout the agentic
  story**. New credit sections on the ecosystem (`/features`),
  technical-features, TYPO3 v14 strategy, and Skills pages name and link
  Netresearch DTT GmbH's `nr_llm` (shared LLM foundation), `nr_mcp_agent`
  (backend AI assistant), `nr_vault` (encrypted secrets), and `t3_cowriter`
  (AI cowriter) — the four extensions the lab actually runs — alongside
  in2code (Powermail), Georg Ringer (News), TYPO3 GmbH (Blog), dkd Internet
  Service GmbH (Apache Solr for TYPO3), Studio Mitte (Friendly Captcha), the
  friends of TYPO3 Visual Editor and Content Blocks teams, shadcn/ui,
  Tailwind, Prism, Alpine.js, and the bundled font and icon sets. The demo
  news seeder gained matching upstream-author credits. Content only — no
  schema, count, or behaviour changes.

## [2.13.0] — 2026-07-04

### Changed

- Testimonials are stored inline again. The experimental `desiderio/testimonial-pool`
  RecordType added in 2.12.0 is removed: it was the only RecordType in the
  catalog, its table name (`desiderio_testimonial`) clashed with the base
  `testimonial` element's CType, and every other element already keeps its
  repeating content in an inline Collection. `testimonial-grid` and
  `testimonial-carousel` return to their own `testimonial_grid_testimonials`
  / `testimonial_carousel_testimonials` collections; the Relation-field
  support in the definition registry and seeders is removed. Editors see no
  change to the fields; the shared `desiderio_testimonial` pool table is no
  longer created.

## [2.12.0] — 2026-07-04

### Added

- Shared record pool for testimonials: the new `desiderio/testimonial-pool`
  RecordType (table `desiderio_testimonial`) is referenced from
  `testimonial-grid` and `testimonial-carousel` via `type: Relation` fields.
  The seeders upsert pool records by natural key and store a uid CSV on the
  parent column, so identical testimonials are stored once, reused across
  elements, and reseeding stays idempotent. Rendering uses Content Blocks'
  native relation resolution; the custom collection processor and cleanup
  service skip pool tables via their `foreign_table_parent_uid` guards.
- Two new strict audit categories in `scripts/audit-content-elements.php`:
  `commented_only_field` (a field whose only template reference sits inside
  `<f:comment>` — dead at render time) and `inline_edit_gap` (a Text/Textarea
  printed raw instead of through `f:render.text`, so the visual editor cannot
  inline-edit it). A documented `INLINE_EDIT_ALLOWLIST` covers the two
  intentional exceptions.
- Two demo form definitions ported from EXT:styleguide so the desiderio site
  ships ready-made examples for the Form module: `desiderio-simpleform`
  ("Desiderio simple form", a two-page contact form) and `desiderio-allfields`
  ("Desiderio all fields", a four-page tour of every form element). They live
  in `Resources/Private/Forms/` and are picked up by the existing
  `Configuration/Form/Desiderio/config.yaml` extension path. Identifiers are
  prefixed `desiderio-` so they don't collide with the styleguide originals
  when that extension is active.

### Changed

- **The content element catalog shrank from 255 to 244.** Eleven elements that
  were fully covered by a sibling's existing variant were removed:
  navbar-sticky, navbar-minimal, footer-centered, copyright-bar,
  hero-animated, hero-cta-only, hero-fullscreen, hero-gradient, card-pricing,
  table-content and company-stats — including their set registrations,
  `user.tsconfig` entries, library catalog texts, seed data and RTE manifest
  rows.
- 34 dead legacy Form Framework fields (`form_action`, `submit_text`,
  `placeholder`, …) were removed from 14 form elements together with the
  decoy `f:comment` references that had kept them invisible to the audit;
  the TYPO3 Form Framework owns those forms end to end.
- Every editor-visible text output is now wrapped with `f:render.text`
  (19 remaining gaps closed), so inline editing works across the catalog;
  translated fallbacks moved to explicit `f:if`/`f:else` branches.
- Design consistency pass across all elements: spacing and font-size
  literals now use the `--d-spacing-*`/`--d-text-*` scales, Tailwind utility
  classes in templates were replaced with BEM classes and token CSS, and
  media-query breakpoints were normalized to 480/640/768/1024px (exact
  complement boundaries like `max-width: 639px` are kept on purpose).
  51 below-par elements received an additional shadcn-token polish.
- Brand links and brand-colored text meet WCAG 2.2 on every surface: each
  preset ships hue-solved `--d-link` and `--d-primary-text` overrides, all
  element link styles use `var(--d-link, var(--primary))`, and
  `ThemeContrastTest` guards the combinations per preset and color scheme.
- EXT:styleguide's own example forms ("simpleform", "All fields") are now
  hidden from the Form module so editors only see the curated Desiderio forms.
  `ext_localconf.php` adds the styleguide set (`typo3/styleguide-form-set`) to
  EXT:form's `disabledSets`, which skips it in the TYPO3 v14 `FormYamlCollector`
  without deactivating the styleguide extension itself. Guarded on styleguide
  being loaded, so it is a no-op otherwise.

### Fixed

- Element-library picker previews are now served from the warmed page cache
  even when the editor is working inside a workspace. The preview iframes
  carry the backend session, so inside a workspace they rendered as a
  workspace preview — which never reads the live page cache — and re-rendered
  on every open (~1.1 s each, throttled four at a time, so a picker reload
  took ~16 s and thumbnails flickered in and out). `ElementPreviewCacheableMiddleware`
  now pins `?elPreview` requests to the live workspace (the Context workspace
  aspect and the backend user's temporary workspace) before EXT:workspaces'
  preview middleware reads the offline state, so previews hit the same cache
  `desiderio:library:warm` fills regardless of which workspace the editor is in.
- `WarmElementPreviewsCommand` no longer casts the raw `--folder` option
  (mixed) straight to string, and the `desiderio_library` cache registration's
  `$GLOBALS` writes are baselined, so PHPStan (level max) is green again.

## [2.11.0] — 2026-06-16

### Changed

- **`desiderio:library:warm` now warms every site that shows the picker, not
  just the folder-owning site.** Each site renders the element previews from
  its own base (and cHash), so a library folder shared by several sites — or a
  site whose `elementLibrary.storagePid` differs from the folder's owner — left
  the picker's iframe previews cold on the bases that were never requested.
  - `--folder=<uid>` now warms that folder for **all** sites whose
    `elementLibrary.storagePid` points at it (resolved from live site settings,
    the same source the picker uses), each from its own base.
  - `--folder` is now **optional**: with no folder, the command warms **every**
    site's configured library, grouped by folder.
  - New `--site=<identifier>` option restricts warming to one site.
  - Output now reports a per-site breakdown (base, warmed, failed).
  - `desiderio:library:seed` likewise warms every site sharing the seeded
    folder after a seed (skip with `--no-warm`).
  - `PreviewWarmer` gains `getSitesForLibraryFolder()` and
    `getConfiguredLibraries()`; `warm()` takes an optional list of sites.

## [2.10.1] — 2026-06-16

### Performance

- **Element library picker catalog is now cached.** The frontend element
  picker endpoint (`?elementLibrary=1`, served by `ElementLibraryMiddleware`)
  rebuilt its whole catalog on every open by parsing one `config.yaml` per
  Content Block (~255 files) through Symfony's pure-PHP YAML parser **and**
  reading + JSON-decoding one `fixture.json` per element — fixtures that the
  endpoint never used (they are seeder-only). That work (~115 ms per open,
  more under load) ran uncached on every picker open.
  - `ElementCatalog::getElementMetadata()` is a new lightweight catalog view
    (cType, name, host extension, title, description, group, and a
    precomputed icon URL — no parsed config, no fixture) used by the picker
    endpoint. Its result is stored in a new `desiderio_library` cache
    (`SimpleFileBackend`, group `system`).
  - The cache key fingerprints every `config.yaml`'s path and mtime, so
    adding, editing, or removing a Content Block self-invalidates the entry
    with no manual flush. “Flush all caches” also clears it.
  - Cache reads and writes are best-effort: any cache failure (not
    registered, unwritable directory, …) falls back to an uncached build, so
    a cache problem can only ever slow the picker, never break it.
  - `ElementCatalog::getElements()` (full records with parsed config and
    fixture) is unchanged and still used by the seeder commands.
  - Measured locally: cold build ~115 ms → warm cache hit ~2.5 ms (~50×) for
    274 catalog elements. See `Documentation/Developer/Index.rst`, section
    “Element library catalog cache”.

## [2.10.0] — 2026-06-15

### Added

- Code-block syntax highlighting now auto-detects the snippet language,
  understands bash/shell, and paints each token group with a subtle
  multi-hue palette that stays readable in light and dark across every
  theme preset (named colours mixed toward `--foreground`, so the element
  audit's no-raw-colour rule still holds).
- Element-library previews are cacheable inside an authenticated edit
  session: a middleware turns the admin panel off for `?elPreview`
  requests so each preview renders from — and is served by — the standard
  page cache instead of `no_cache`. Picker cards also gained short
  German/English blurbs.
- New "Features" showcase section seeded by the styleguide seeder — a
  `/features` hub plus 13 verbose per-extension subpages — together with
  backend-module and frontend screenshots.

### Changed

- All 255 content-element titles and descriptions were enriched in German
  and English; timeline and pricing fixtures corrected.
- Added a developer manual on adding a shadcn block as a content element.

### Fixed

- Visual editor: dropped the testimonial card shadow and skipped the astro
  count-up animation while editing.
- Typed the showcase page builders (`StyleguideShowcasePages::block()` and
  the `featureXxxPage()` / `featuresOverviewPage()` builders) and the
  element-preview middleware's `uc` access so PHPStan passes cleanly
  (47 errors resolved).

## [2.9.5] — 2026-06-13

_Consolidated notes for the 2.9.x line. The changelog and the `version`
fields in `ext_emconf.php` / `composer.json` were not updated between
2.6.2 and the same-day 2.9.x tags (v2.7.0–v2.9.4); this release reconciles
both and resumes per-release versioning._

### Security

- FriendlyCaptcha test mode is now refused (and logged) in the Production
  application context, so CAPTCHA validation can no longer be disabled on
  live systems via a site setting.
- `StructuredDataViewHelper` validates URLs and rejects non-http(s) schemes
  before emitting JSON-LD.
- `SearchSnippetViewHelper` caps the number of highlighted search terms to
  keep hostile multi-term queries from building oversized regex patterns.
- The styleguide browser escapes location-hash input with `CSS.escape()`
  before using it in DOM selectors.

### Changed

- The starter and styleguide seeder commands were split into reusable
  services: `SeedPageUpserter` (find-or-create/update of seeded pages,
  hiding unmanaged children), `DesiderioContentCleaner` (live-workspace-safe
  soft-deletion of seeded content including file references and collection
  rows), and `ContentElementSeeder` (tt_content insert plus file/collection
  wiring bound to a FAL folder). The commands shrank to option parsing and
  orchestration (812 → 531 and 546 → 282 lines).
- CI runs the functional test suite on the same PHP matrix (8.3/8.4/8.5)
  as the unit tests, with composer caching.
- New functional test suites cover both seeder commands end to end
  (dry-run, full seed, idempotent re-run, root-map with hidden unmanaged
  children, invalid preset) against a real database.
- Removed the Alpine.js runtime. Accordion, tabs, alert, and notification
  elements are now driven by the existing vanilla glue code in
  `desiderio.js` (per the specification: no React/Alpine/Livewire).
- Blog and countdown templates use ICU date patterns (Fluid 5.3) instead of
  deprecated strftime formats.
- Pagination and structured-data strings are translatable via
  `labels.xlf` (en/de/es/fr/it/hu) instead of being hardcoded.
- `BlogCommentFormFactory` receives its services via dependency injection
  and no longer carries a dead pre-v12 compatibility branch.
- Brevo finisher and FriendlyCaptcha ViewHelper resolve the current request
  via the form runtime/rendering context instead of `$GLOBALS['TYPO3_REQUEST']`.

### Fixed

- Content elements that paint a section band
  (`content-highlight--muted` / `--primary` / `--bordered`) no longer
  render their copy flush against the left edge inside blog/article
  (`.prose`) bodies. The inline-padding exemption that previously covered
  only `cta-banner` bands now also includes the content-highlight
  variants, so banded copy keeps symmetric insets.
- `ExtensionFalSeeder` now imports a temporary copy of bundled assets.
  Previously `Folder::addFile()` moved the source file, so the first seeder
  run deleted the original asset from the extension directory.

### Performance

- `ContentBlockCollectionProcessor` skips `sys_file_reference` lookups for
  empty file fields, removing one query per row and empty field.

## [2.6.2] — 2026-06-08

### Fixed

- Feature timeline connectors now start closer to the numbered markers and meet
  the card notch more cleanly.
- Feature tab media/copy spacing and system page panel padding have been
  tightened for more balanced rendered layouts.

## [2.6.1] — 2026-06-08

### Fixed

- Fluid component templates and the Powermail shadcn class map now keep
  Tailwind arbitrary selectors readable in source (`[&_a]`, `[&>svg]`,
  `has-[>...]`) instead of HTML-entity encoded. Tailwind scans the Fluid source
  before TYPO3 renders it, so encoded selectors could render in HTML without
  generating the matching CSS.
- The generated Tailwind bundle now includes the descendant, direct-child, and
  `:has()` arbitrary selector utilities used by the Fluid components.

### Changed

- `Build/Scripts/sync-shadcn-fluid-primitives.php` preserves Tailwind selector
  characters when regenerating Fluid primitives, preventing future shadcn syncs
  from reintroducing encoded arbitrary selector classes.

## [2.6.0] — 2026-06-06

### Added

- Shared seeding services under `Classes/Seeding/`:
  `ExtensionFalSeeder`, `CollectionRecordSeeder`, `CollectionCleanupService`,
  `ContentBlockCollectionMap`, `LiveWorkspaceQueryHelper`, and
  `SeedingPayloadKeys`.
- `StyleguideFixtureResolver`, `StarterContentBuilder`, and
  `BlogPageTreeSeeder` — extracted fixture, starter, and blog-tree logic from
  the Symfony seed commands.
- `FixtureFieldNormalizer` — shared scalar/file/checkbox/date normalization for
  styleguide and starter seeders.
- `BrevoConfigurationResolver` — centralizes Brevo finisher configuration
  precedence (finisher option → extension config → site setting → env).
- `BlogDemoPostDefinitions` — static demo Blog post payloads for
  `BlogPageTreeSeeder`.
- `ExtbasePluginRequestSanitizerMiddleware` — strips malformed Extbase plugin
  arguments from Visual Editor persistence requests.
- Thermo-nuclear maintainability review and seed-command decomposition
  record; ongoing guidance is maintained in the developer manual.

### Changed

- `SeedStyleguidePagesCommand` (~612 lines), `SeedStarterSitesCommand`
  (~812 lines), and `SeedBlogPagesCommand` (~158 lines) are orchestration
  shells that delegate to `Classes/Seeding/` services.
- `BrevoContactFinisher` delegates configuration resolution to
  `BrevoConfigurationResolver`.
- README, Installation, Developer, and Reports docs describe the seeding
  service map, all `desiderio:*` commands, and Visual Editor compatibility.

### Fixed

- Visual Editor TypeError when rendering News and other Extbase plugins with
  malformed `controller` / `action` request arguments.
- PHPStan type contracts in `ExtbasePluginRequestSanitizerMiddleware`.

## [2.5.0] — 2026-06-05

### Added

- `StyleguideDemoValueGenerator` — extracted deterministic styleguide demo
  field defaults from `SeedStyleguidePagesCommand` (~600 lines).
- `StyleguideCollectionAliasPolicy` — shared alias maps and field resolution
  for styleguide collection seeding (link slots, nested collections, cells/
  row_data fallbacks).
- `Resources/Private/Css/desiderio/` partials plus `npm run build:desiderio-css`
  to concatenate the hand-written theme CSS from source sections.
- `initLineChartRoots()` helper in `charts.js` so `.chart-area` and
  `.chart-line` CE templates reuse the same line-chart bootstrap path as the
  generic `.chart` renderer (BEM class names unchanged).

### Changed

- `SeedStyleguidePagesCommand` delegates demo values and collection alias
  resolution to the new seeding classes (~800 lines removed from the command).
- Styleguide seed unit tests invoke `StyleguideDemoValueGenerator` directly;
  `ExtensionMetadataTest` now compares `ext_emconf.php` against
  `composer.json` instead of a hard-coded version string.

## [2.4.0] — 2026-06-05

### Added

- Ten selectable **house presets** (Aurora, Marine, Forest, Ember, Bloom,
  Lagoon, Gold, Midnight, Blossom, Citrus) in `desiderio.shadcn.preset`. Each
  inherits the authentic neutral base and overrides its accent colour, radius,
  fonts, icon library, control density, focus-ring width, and surface elevation
  — so editors can switch the whole site theme from the site configuration with
  no rebuild.
  Generated by `Build/Scripts/generate-shadcn-presets.php`. Existing sites are
  unaffected until a new preset is selected.
- shadcn/ui component **shape now switches per preset at runtime**. Corner
  radius follows each preset's `--radius` scale and form-control height, text
  size, and inline padding follow new `--d-control-*` tokens (consumed via
  `d-control-h` / `d-control-text` / `d-control-px` utilities). Selecting a
  different `desiderio.shadcn.preset` in the site configuration re-themes
  component shape — flat/compact radix-lyra vs. rounded/roomier presets —
  through the `data-shadcn-preset` body attribute with no rebuild. Radio
  inputs stay circular. Focus-ring width (`--d-ring-width`) and card surface
  elevation (`--d-surface-shadow`) are tokenized too, so presets can differ in
  focus treatment and depth as well.

### Changed

- Made the theme picker discoverable in the site-settings editor. The
  `desiderio.shadcn` category is now labelled **Theme** (with a description) and
  ordered first under *Desiderio*, ahead of the *Appearance*, *Typography*,
  *Layout*, and *Brand* groups, and `desiderio.shadcn.preset` is now labelled
  **Theme preset** with a benefit-led description. Setting keys, stored values,
  and runtime behaviour are unchanged.
- The selected preset is now the single source of truth for the look. Removed
  the inert `desiderio.theme.accent` setting (the preset owns the accent),
  marked `desiderio.shadcn.style` read-only/advanced (it is the build-time
  structural base — no runtime effect; the preset drives the live style),
  relabelled the `desiderio.theme` settings category to **Appearance**
  (dark-mode only), and stopped emitting the now-unused `data-accent` body
  attribute.

### Fixed

- Gallery featured images now keep using `<f:image>` with structured Fluid
  `data` arguments, preventing `FileReference` string-conversion errors in
  Visual Editor rendering.
- Content Blocks collection fields now use per-field prefixing instead of a
  generated TCA override patch, so reused `items`-style identifiers no longer
  collapse into one shared `tt_content` column.
- Powermail form templates now render through a generated shadcn class partial
  sourced from the selected registry style, so form controls, cards, labels,
  buttons, and inline checkbox rows no longer hardcode one create style.
- shadcn style and icon settings now cover the create UI options
  (`Vega`, `Nova`, `Maia`, `Lyra`, `Mira`, `Luma`, `Sera`, `Rhea`; Lucide,
  Tabler Icons, HugeIcons, Phosphor Icons, Remix Icon) instead of only the
  original subset.

### Documentation

- Documented the Content Block media-rendering convention in README,
  contribution notes, shadcn upgrade guidance, and audit reports.
- Documented the collection table policy: per-collection tables are the safe
  generated default; table reuse is explicit modeling for identical stable
  child rows and mainly reduces schema noise, not physical database size.
- Refreshed maintained markdown references to the current 101-test local
  PHPUnit suite.
- Extracted `ContentBlockDefinitionRegistry` and `DatabaseSchemaHelper`
  so styleguide/starter seed commands and the collection processor share
  one Content Block YAML loader and database schema helper instead of
  maintaining three copies.
- Switched code-block highlighting to **Prism-only** output and removed
  the duplicate regex highlighter path from `astro.js`.
- Centralized Friendly Captcha test-mode parsing and Desiderio form
  identifier checks in shared utility classes.
- Removed the redundant `pageTitle` field from styleguide seed manifests;
  page titles now derive from `groupTitle`.

## [2.2.0] — 2026-05-03

### Added

- **WCAG 2.2 AA accessibility primitives** in the page chrome:
  - Skip-to-content link as the first focusable element of every page,
    targeting a focusable `<main id="main-content" tabindex="-1">`.
  - `prefers-reduced-motion` global rule that neutralises animations
    and transitions for users that opt out of motion (WCAG 2.3.3).
  - `.d-skip-link`, `.sr-only`, `.d-sr-only-focusable` utilities in
    `Resources/Public/Css/components.css`.
  - `aria-current="page"` on active nav and subnav links, `aria-controls`
    + `aria-pressed` on the menu / theme toggle, `aria-hidden` +
    `focusable="false"` on every decorative SVG icon, and a real
    `<nav aria-label>` around the language switcher (with `lang`
    attribute on each native-language label).
  - `role="list"` patched into 31 `<ul>` elements across News, Solr,
    Blog, and Pagination overrides where Tailwind utilities strip the
    native list role in Safari/VoiceOver.
  - Seven new `a11y.*` units in `locallang.xlf` / `de.locallang.xlf`
    (`a11y.skipToContent`, `a11y.nav.main`, `a11y.nav.footer`,
    `a11y.nav.language`, `a11y.menu.toggle`, `a11y.theme.toggle`,
    `a11y.share.label`).
- Two new structural tests assert the page-layout primitives, the
  required a11y locallang units, and the `<ul role="list">` patches
  across the override surface.
- Applied `role="list"` to `<ul>` tags whose visual style strips list
  semantics (Tailwind flex/grid/divide).

- **`webconsulting/desiderio-blog` site set** that replaces the upstream
  `t3g/blog` Bootstrap markup with shadcn-only templates: layouts
  (`Default`, `Post`, `Widget`), `BlogList` + `BlogPost` page templates,
  every post / list / widget / comment / page-layout template, and
  30+ partials in `Resources/Private/Extensions/Blog/`.
- **Fluid 5.3 strong typing** extended across the entire override
  surface: News, Solr, FluidStyledContent, the shared Pagination
  partials, and every blog partial now declare typed
  `<f:argument name="…" type="…"/>` blocks. Types pin to concrete
  domain models where applicable
  (`GeorgRinger\News\Domain\Model\News`,
  `T3G\AgencyPack\Blog\Domain\Model\{Post,Author,Category,Tag,Comment}`)
  with `iterable` / `array` / `object` / `string` for collections,
  settings bags, paginators, and identifiers.
- **ICU MessageFormat plural rules** in `locallang.xlf` /
  `de.locallang.xlf` for `news.loadMore.status`,
  `news.magazine.items`, `news.comments.count`,
  `news.tags.count`, `news.categories.count`, and
  `news.entries.count`. The `LoadMore` partial now passes
  `{visible: …, total: …}` named arguments to drive the rule.
- Backend page-layout previews for the seven `blog_*` plugin list types
  via `Configuration/Sets/DesiderioBlog/page.tsconfig`.
- `t3g/blog` added to `composer.json` `suggest` and
  `ext_emconf.php` `suggests`.

### Changed

- Base set `webconsulting/desiderio` adds `webconsulting/desiderio-blog`
  to its optional dependency list.
- TYPO3 runtime packages refreshed to the latest `14.3.x` patch line,
  including `typo3/cms-workspaces 14.3.1`.
- `SeedStyleguidePagesCommand` cleanup queries now add explicit live
  workspace predicates (`t3ver_wsid = 0`, `t3ver_oid = 0` when present)
  before deleting file references or collection rows, so staged workspace
  overlays are not removed by a live styleguide reseed.
- Documentation reflected the live-workspace seeder guard and the
  then-current 88-test PHPUnit suite.
- Test suite grew by four structural tests asserting:
  shadcn `<d:…>` usage in blog templates,
  typed `<f:argument>` declarations across News/Solr/FSC/Pagination,
  XLIFF 2.0 across every label file (Resources + ContentBlocks),
  and ICU plural rules on the news labels.

## [2.1.0] — 2026-05-03

The "v14.3 LTS only" release. The composer constraints already pinned
TYPO3 v14.3 — this cut aligns toolchain, content-element catalogue, and
documentation with the LTS commitment, then runs a six-skill cleanup loop
on the result.

### Added

- **Page templates and backend layout `DesiderioNews`** for dedicated
  news landing pages (stage + main + sidebar layout, mirroring
  `DesiderioBlog`).
- **News magazine list (`MagazineList.html`)** — featured article on top,
  load-more secondary grid below.
- **News load-more partial (`Partials/List/LoadMore.html`)** with three
  configurable settings (`useLoadMore`, `initialCount`, `loadMoreCount`)
  and a progressive-enhancement script that focuses the first newly
  revealed item for screen readers.
- **Detail/Opengraph and Detail/Shariff partials** — both were referenced
  by `Detail.html` but missing from disk.
- **`typo3/cms-workspaces ^14.3`** is now a hard dependency so workspace
  preview/staging is guaranteed to be available.
- **PHPStan level `max`** with `phpstan/extension-installer`,
  `saschaegerer/phpstan-typo3`, and `phpstan/phpstan-strict-rules`.
- **GitHub Actions CI** workflow (`.github/workflows/ci.yml`) running
  PHPStan + PHPUnit + audit across PHP 8.3 / 8.4 × TYPO3 ^14.3.
- **`Build/Scripts/runTests.sh`** local test runner mirroring CI.
- Converted the 765 it/fr/es Content Block label files to XLIFF 2.0.
- **Documentation/guides.xml + Index.rst** ReST scaffold so the docs can
  be rendered with the official TYPO3 docs container.
- Completed conformance, security, workspaces, testing, and documentation
  audits for this release.

### Changed

- **Extension state `stable`** (was `beta`); version bumped to **2.1.0**.
- `ext_emconf.php` now declares `php` and `workspaces` constraints
  alongside `content_blocks` and `vite_asset_collector`.
- `composer.json` `minimum-stability: stable` (was `dev`), `secure-http`
  enabled, `audit.abandoned: fail`.
- `map-embed.height` switched to TCA `Number` and coerced through
  `f:format.number()` before it lands in the iframe wrapper's `style`.
- `hero-gradient.gradient_from/to` switched to TCA `Color` so values are
  validated server-side.
- Solr "explain" debug raw output is gated behind
  `settings.logging.debugOutput` in both Solr partials.
- `FixtureJsonViewHelper` emits a CSP nonce attribute when the request
  carries a TYPO3 14 `ConsumableNonce` so a strict `script-src 'self'
  'nonce-…'` policy stays compatible.
- The Hugeicons CDN CSS is now pinned to `v1.0.7` with SRI integrity +
  `crossorigin` so the third-party origin can no longer push arbitrary
  CSS.
- `SeedStyleguidePagesCommand` injects `Context` + `StorageRepository`
  via constructor DI (drops one `GeneralUtility::makeInstance` service
  lookup) and refuses to run from a non-live workspace or in Production
  context unless `--allow-production` is passed.
- All 765 it/fr/es Content Block label files migrated from XLIFF 1.2 to
  TYPO3 v14 XLIFF 2.0.

### Fixed

- ViewHelpers (`RecordHasFieldViewHelper`, `StyleguideGroupsViewHelper`,
  `StyleguideFixtureSummaryViewHelper`) tightened against PHPStan max +
  strict-rules inference.

## [2.0.0] — 2026-04-21

Initial v14-targeting release. Replaces `webconsulting/desiderio 1.x`
and `webconsulting/shadcn2fluid-templates 3.x` with a clean rewrite:
255 Content Blocks, a 37-component shadcn/ui Fluid 5 library, six page
templates, and five swappable visual presets. The original rebuild plan is
complete; current upgrade guidance lives in the installation manual.

[2.6.2]: https://github.com/dirnbauer/desiderio/releases/tag/v2.6.2
[2.6.1]: https://github.com/dirnbauer/desiderio/releases/tag/v2.6.1
[2.6.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.6.0
[2.5.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.5.0
[2.4.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.4.0
[2.3.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.3.0
[2.2.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.2.0
[2.1.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.1.0
[2.0.0]: https://github.com/dirnbauer/desiderio/releases/tag/v2.0.0
[4.0.6]: https://github.com/dirnbauer/desiderio/releases/tag/v4.0.6
[4.0.5]: https://github.com/dirnbauer/desiderio/releases/tag/v4.0.5
[Unreleased]: https://github.com/dirnbauer/desiderio/compare/v4.0.6...HEAD
