# Desiderio for TYPO3

Build a landing page in TYPO3, give a campaign its own colours, and keep the
same content when the design changes. Desiderio brings a shadcn/ui-inspired
design system to TYPO3 14.3. Editors work with **244 Desiderio Content Blocks**.
Developers compose the same **76 Fluid components** in their own templates.

[Explore the live demo](https://typo3-lab.webconsulting.at/) ·
[Browse the content elements](https://typo3-lab.webconsulting.at/desiderio/content-elements/) ·
[Compare themes](https://typo3-lab.webconsulting.at/desiderio/themes/) ·
[Read the changelog](CHANGELOG.md)

## What you can build

- **Pages from the Visual Editor.** Search the Element Library by name
  or browse by category. Preview a hero, pricing table or contact form, insert
  it and edit the text, links and images on the page.
- **A distinct look for each section.** Choose from 15 presets, including
  five from [ui.shadcn.com/create](https://ui.shadcn.com/create). Override
  the preset on a single page and its children. The same content works in
  light and dark mode.
- **Consistent forms and data displays.** Use the bundled TYPO3
  Form Framework templates, show a time series as an area chart or compare
  categories in a heatmap. The controls and charts follow the active theme.
- **Your own content elements.** Define the editor fields in a Content Block
  and pass their values to Fluid components. TYPO3 renders the HTML on the
  server. JavaScript adds interactions such as menus and chart controls.
  No client-side component framework is required.

## Build lists, detail pages and search for your own extension

**Reuse the same ten Fluid components for Extbase records and Solr results.**
Your extension supplies the text, labels and URLs. Desiderio handles the
responsive layout, cards, icons, filters, empty states and pagination.

For example, the [event list](Resources/Private/Extensions/SfEventMgt/Partials/Event/ListItem.fluid.html)
and [Solr results](Resources/Private/Solr/Partials/Result/Document.html) both use
`d:molecule.recordCard`. For a new venue directory, pass the city to
`d:molecule.fact` with `kind="place"` to show the same map pin in the
directory, on the venue page and in search results.

- [Design concept](https://github.com/dirnbauer/webconsulting-typo3-lab/blob/main/docs/plans/2026-12-20-record-views-one-design.md)
  explains how the ten components fit together and when to use each one.
- [Developer guide with a Fluid example](Documentation/Developer/RecordViews.rst)
  shows how to build your first card, add a detail panel and map Solr fields
  to the same icons.

## Install in a TYPO3 project

Start with a Composer-based TYPO3 project (`^14.3.6`) running PHP `^8.4`.
Register both repositories in the **project root** so Composer can resolve
Desiderio and its Visual Editor enhancements.

```bash
composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git
composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git
composer require 'webconsulting/desiderio:^4.42.1'
vendor/bin/typo3 extension:setup
```

Composer also installs Content Blocks, Visual Editor, Workspaces, the Form
Framework and the Vite Asset Collector. See [composer.json](composer.json)
for the full dependency list.

### Enable the site package

In **Site Management → Sites**, edit your site and add the set
**Site Package: Desiderio Corporate**. It includes the base configuration, content
elements and corporate page templates. The underlying sets are hidden in
the picker.

If you manage the site in YAML, add the package to the existing
`dependencies` list in `config/sites/<site-identifier>/config.yaml`.

```yaml
dependencies:
  - webconsulting/site-package-desiderio-corporate
```

For a custom page shell, use `webconsulting/desiderio-content-elements`
instead. It includes the base set and leaves the page templates to your
site package.

### Build the site assets

Desiderio ships its generated CSS, JavaScript and icon fonts. The site's
Vite build creates the manifest that TYPO3 uses to load
[Main.entry.css](Resources/Private/Assets/Main.entry.css) and
[Components.entry.js](Resources/Private/Assets/Components.entry.js).
For a project with an npm lockfile and a Vite build script, run the following
from the project root.

```bash
npm ci
npm run build
vendor/bin/typo3 cache:flush
```

If your project has no Vite setup yet, see the example
[vite.config.js](Build/CiApp/vite.config.js) and
[package.json](Build/CiApp/package.json). You can build in CI and deploy
the generated files with your site. Changing a theme preset needs no rebuild.

## Try a theme

In **Site Management → Settings**, choose **Theme preset**. For example,
these settings give the site a teal palette and put a light/dark switch
in the header. You can also set them in the site's `settings.yaml`.

```yaml
desiderio.shadcn.preset: lagoon
desiderio.theme.darkModeToggle: true
```

To try a different colour on a campaign page, choose **Ember** in that
page's properties. Its children inherit the orange preset until they
override it. Translations follow the default-language page.

Set `desiderio.theme.editor: true` to offer **Theme editor** in the footer
and **Try theme** on each Themes card. Visitors can save named designs in
their browser or download YAML for a site administrator. **Site theme**
restores the original page. Leave `desiderio.shadcn.menuColor` and
`desiderio.shadcn.menuAccent` at `preset` to use each theme's own menu pair.

[All settings](Documentation/Configuration/Index.rst) ·
[Page templates](Documentation/Configuration/PageTemplates.rst) ·
[Icon fonts](Documentation/Configuration/IconFonts.rst)

## Set up the Element Library

On a development site, run the following in the live workspace. Replace
`1` with the UID of your site root. The command creates or updates the
library folder and prints its UID.

```bash
vendor/bin/typo3 desiderio:library:seed --parent=1
```

Set `elementLibrary.storagePid` to the **folder UID** printed by the command,
then flush caches and open **Add content** in the Visual Editor. To include
video examples, add `--include-video` when seeding.

The optional `desiderio:styleguide:seed` and `desiderio:starter:seed` commands
write demo pages and can overwrite existing fixture content. Use a disposable
site for those examples.

[Editor guide](Documentation/Editor/Index.rst) ·
[Visual Editor settings](Documentation/Configuration/VisualEditor.rst) ·
[Seeding and preview commands](Documentation/Developer/Commands.rst)

## Compose a button in Fluid

The [call-to-action block](ContentBlocks/ContentElements/cta/config.yaml)
gives editors a link field and a button label. Here is how its
[Fluid template](ContentBlocks/ContentElements/cta/templates/frontend.html)
passes the link to the button and keeps the label editable.

```html
<html xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection"
      data-namespace-typo3-fluid="true">
    <f:if condition="{data.primary_button_text} && {data.primary_button_link.url}">
        <d:atom.button typolink="{data.primary_button_link}" size="lg">
            {data -> f:render.text(field: 'primary_button_text')}
        </d:atom.button>
        {data -> f:render.link(field: 'primary_button_link')}
    </f:if>
</html>
```

Change `size` or add `variant="outline"` to reuse the
[button](Resources/Private/Components/Atom/Button/Button.fluid.html)
with a different appearance. The [component library](Resources/Private/Components)
contains 19 atoms, 47 molecules, six layouts and four organisms.

[Add a content element](Documentation/Developer/AddingContentElements.rst) ·
[Component conventions](Documentation/Developer/AtomicDesign.rst) ·
[Import shadcn components with Innesto](Documentation/Developer/Innesto.rst)

## Optional integrations

Install the extension you need and include its template set in your site
configuration. See the [integration guide](Documentation/Configuration/Extensions.rst)
for setup and form protection with Friendly Captcha.

| Extension | Composer package | Desiderio template set |
| --- | --- | --- |
| News by Georg Ringer | `georgringer/news` | `webconsulting/desiderio-news` |
| Blog | `t3g/blog` | `webconsulting/desiderio-blog` |
| Apache Solr | `apache-solr-for-typo3/solr` | `webconsulting/desiderio-solr` |
| Powermail | `in2code/powermail` | `webconsulting/desiderio-powermail` |

## Develop Desiderio

Run these commands from a checkout of this repository. The DDEV project
uses a disposable SQLite site for previews and browser tests.

```bash
ddev start
ddev exec composer install
ddev exec npm ci
ddev exec npm run build
ddev exec Build/CiApp/bootstrap.sh
ddev exec sh -c 'cd Build/CiApp && npm ci && npm run build'
ddev launch
```

Run `ddev exec Build/Scripts/runTests.sh` for the full suite or append
`-s unit` for the unit tests. For reproducible builds, use the Node version
in [.nvmrc](.nvmrc), the npm version in [package.json](package.json) and
the Python version in [.python-version](.python-version).

[Developer guide](Documentation/Developer/Index.rst) ·
[Build and tests](Documentation/Developer/Build.rst) ·
[Contributing](CONTRIBUTING.md)

## Licence

Copyright © 2026 webconsulting GmbH.
[GNU General Public License, version 2 or later](LICENSE) (`GPL-2.0-or-later`).
Third-party assets retain their own licences. See the
[third-party notices](THIRD_PARTY_NOTICES.md) for sources and licence texts.
