..  include:: /Includes.rst.txt

..  _configuration-rte:

=================
Rich text editors
=================

Desiderio's rich text looks the same while it is edited as on the page, in the
Visual Editor and in the backend form, and a save stores what the editor
edited and nothing else.

..  _configuration-rte-presets:

Presets
=======

``desiderio`` (:file:`Configuration/RTE/Desiderio.yaml`)
    Every rich-text field of Desiderio's content blocks. Headings 2 to 6, the
    Style classes, text-part language, abbreviations, tables. Its content
    stylesheet :file:`Resources/Public/Css/rte-contents-desiderio.css` shows
    the rich-text look most content blocks share: the build
    (:file:`Build/Scripts/build-desiderio-css.mjs`) takes the value most
    content blocks use for each property from their own
    :file:`assets/frontend.css`.

Classic content
    For a ``default`` preset of core content, news and blog, Desiderio ships
    :file:`Resources/Public/Css/rte-contents-classic.css`, the classic content
    typography (:file:`10-classic-content.css`). Add it as ``contentsCss`` and
    load the stored-markup plugin, as the Desiderio lab does:

    ..  code-block:: yaml

        editor:
          config:
            contentsCss:
              - 'EXT:desiderio/Resources/Public/Css/rte-contents-classic.css'
            importModules:
              - { module: '@ckeditor/ckeditor5-basic-styles', exports: ['Code'] }
              - { module: '@webconsulting/desiderio/Rte/stored-markup-plugin.js', exports: ['ItalicAsEm', 'NoListItemIds'] }

Both stylesheets follow the backend's light and dark scheme. They load after
TYPO3's own :file:`contents.css` and take back what it and the backend's
Bootstrap styles set.

..  _configuration-rte-stored-markup:

What a save stores
==================

The stored-markup plugin
(:file:`Resources/Public/JavaScript/Rte/stored-markup-plugin.js`, loaded by
the ``desiderio`` preset) keeps two things CKEditor would otherwise change on
every save:

*   Italics are stored as :html:`<em>`; CKEditor's own converter writes
    :html:`<i>`. :html:`<em>` and :html:`<i>` are both read as italics.
*   List items get no ``data-list-item-id``. CKEditor marks list items with it
    while editing and leaves it out of the stored HTML only when asked to.
    For records saved before, run once:

    ..  code-block:: bash

        vendor/bin/typo3 desiderio:rte:strip-list-item-ids          # report
        vendor/bin/typo3 desiderio:rte:strip-list-item-ids --apply  # write

    It searches every rich-text field, writes through DataHandler and changes
    a value only where removing the attribute is the only change.

CKEditor still rewrites four things on the first save of a record. They do
not change what a reader sees and are accepted:

*   two adjacent lists of the same type become one list;
*   inline elements nested in each other may change their order
    (:html:`<strong><em>` as :html:`<em><strong>`, :html:`<cite><a>` as
    :html:`<a><cite>`);
*   a text-part language span gets ``dir="ltr"`` (or ``rtl``);
*   a list item that holds one paragraph loses the :html:`<p>`
    (:html:`<li><p>text</p></li>` becomes :html:`<li>text</li>`).

Text stored before the plugin can also change once: an :html:`<i>` becomes
:html:`<em>`, and a table without CKEditor's ``figure.table`` wrapper gets
one.

..  _configuration-rte-visual-editor:

In the Visual Editor
====================

The Visual Editor puts rich text into a CKEditor inside the page, so rules
written for the wrapper's children (``.d-richtext > p``) do not reach it. The
build copies every rule scoped to a rich-text wrapper for CKEditor's editing
DOM: into :file:`desiderio.css`, and into a generated section at the end of
each content block's :file:`assets/frontend.css` (between
``<richtext-editing>`` markers; do not edit it, run
:bash:`node Build/Scripts/build-desiderio-css.mjs`).
:file:`Resources/Private/Css/desiderio/25-richtext-editing.css` takes back
CKEditor's own content styles. ``npm run test:richtext`` fails when a copy is
missing or a generated file is stale.

..  _configuration-rte-defaults:

Shared defaults
===============

:file:`Resources/Private/Css/desiderio/28-richtext-defaults.css` gives every
content block's rich text headings and tables, at zero specificity, so an
element's own rules always win: headings in the look the elements that style
headings agree on, and the classic table (frame, row lines, header row,
caption) one step smaller, scrolling inside the element when it is wider.
