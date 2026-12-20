..  include:: /Includes.rst.txt

..  _configuration-visual-editor:

==============
Visual Editor
==============

Desiderio is built for inline frontend editing with
``friendsoftypo3/visual-editor`` and the Visual Editor enhancements package.

..  _configuration-visual-editor-records:

Editing extension records
=========================

Open the list in **Web > Edit**. Click a title to edit it in place. To open
the detail view in the editor, hold **Ctrl** (on macOS, **Command**) while
clicking the title, or use the middle mouse button. Save to update the
underlying record wherever it appears.

The templates use Visual Editor 1.12's ``f:render.text`` with the Extbase
object and the database column name. Editors need write access to the record
in its storage folder, its language and the relevant fields. The member
directory also requires a frontend login.

* Events and jobs expose titles and their main text sections, including
  rich text. Cards also expose the event teaser or job division.
* Addresses expose individual name fields, company, position and location.
  The member directory exposes profile text such as name, company and city.
* Glossary terms expose the name and short explanation. The detail page
  also edits synonyms and the individual definitions.
* News exposes the headline and author. Edit the full teaser and article
  body on the detail page. Cropped excerpts are display only.
* Blog titles and summaries belong to the post page. The body uses the
  page's content elements.

Use the backend record form for dates, relations and other fields without
an inline editor. Search results from Solr are index entries. Open the
source record to edit them.

..  _configuration-visual-editor-middleware:

Plugin request sanitizing
=========================

Desiderio registers ``ExtbasePluginRequestSanitizerMiddleware`` to remove
non-string or empty Extbase ``controller`` and ``action`` values from frontend
query and POST arguments. Visual Editor persistence requests can otherwise
leave those arguments malformed, which makes News and other Extbase plugins
throw while the edited page renders.

..  _configuration-visual-editor-images:

Images in edit mode
===================

Content Block image fields pass each FAL ``FileReference`` directly to
``<f:image image="{fileReference}">``. In edit mode, Visual Editor decorates
that output with the ``data-veedit`` metadata its image overlay needs. Custom
``data-*`` attributes are a separate concern and belong in Fluid's structured
``data="{...}"`` argument.

..  _configuration-visual-editor-picker:

The element picker
==================

The "Add content" panel receives its catalog from the ``?elementLibrary=1``
endpoint: the 244 Desiderio Content Blocks, the supported native TYPO3 content
types whose provider extensions are loaded, and the blocks contributed by
Innesto when that extension is installed.

The catalog metadata derived from the on-disk definitions is cached as
``desiderio_library`` (``SimpleFileBackend`` by default), so opening the picker
does not re-parse 244 ``config.yaml`` files each time. The cache key
fingerprints definition paths and modification times, so adding, editing or
removing an element self-invalidates it; "flush all caches" also clears it.

Previews are rendered frontend documents in ``<iframe>`` elements, not
generated thumbnails. Each iframe URL renders one seeded ``tt_content`` record
through a dedicated ``PAGE`` type, stored in the standard page cache with a
separate entry per site base. Pre-render them with
``vendor/bin/typo3 desiderio:library:warm``.

The picker's search box is typo-tolerant and runs server-side
(``?elementLibrarySearch=<term>``): a cached, weighted token index over each
element's title, keywords, synonyms, group and description with
``levenshtein()``-based fuzzy matching, autocomplete and "did you mean"
suggestions — pure PHP, no external search service.

Each site decides what its picker offers, through its site settings
(category "Element Library"):

..  list-table::
    :header-rows: 1
    :widths: 32 68

    *   - Setting
        - Effect
    *   - ``elementLibrary.storagePid``
        - The library folder seeded by ``desiderio:library:seed``.
    *   - ``elementLibrary.previewTypeNum``
        - The page type that renders single-element previews.
    *   - ``elementLibrary.hosts``
        - Only the elements of these provider extensions
          (``desiderio,innesto,core``); empty lists every provider.
    *   - ``elementLibrary.onlySeeded``
        - Only the elements with a demo record in the library folder; search
          is limited to the same elements. Off by default.
    *   - ``elementLibrary.labels``
        - An XLIFF file with the site's own titles, descriptions, card
          blurbs, keywords and groups, keyed ``<cType>.title`` and so on.
          Empty uses the providers' texts.

Implementation details: :ref:`developer-element-library`,
:ref:`element-library-site-scope`, :ref:`developer-element-library-search`.
