..  include:: /Includes.rst.txt

..  _developer-record-views:

Lists, details and search
=========================

An extension reads a record, translates its labels and builds its URLs in a
partial. Pass the resulting text, links and markup to the components. This
keeps records and the ViewHelpers of optional extensions out of the design
system.

A list item
-----------

This example uses the namespace
``xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection"``.
The extension supplies the detail URL, the title and the city.

..  code-block:: html

    <d:layout.recordGrid>
        <f:for each="{items}" as="item">
            <d:molecule.recordCard tag="li" headingTag="h2">
                <f:fragment name="title">
                    <d:atom.link href="{item.url}" variant="title">{item.title}</d:atom.link>
                </f:fragment>
                <f:fragment name="facts">
                    <d:molecule.factList layout="row">
                        <d:molecule.fact kind="place">{item.city}</d:molecule.fact>
                    </d:molecule.factList>
                </f:fragment>
            </d:molecule.recordCard>
        </f:for>
    </d:layout.recordGrid>

The title link covers the card. Place independent controls in the
``actions`` slot. The other slots are ``media``, ``badges`` and ``text``.
Use a heading level that follows the surrounding page. The visual size
stays the same. A card with the default ``article`` tag needs an enclosing
``li`` in a grid.

The grid uses one column on phones and two from 48 rem. From 64 rem,
a grid containing media uses three columns. Avatar badges do not count as
media. Search results and registrations use ``layout="rows"`` on the grid
and ``layout="row"`` on the card. Blog Classic and Modern retain their
own article layouts.

Facts and icons
---------------

Choose a meaning from :file:`Classes/ViewHelpers/RecordFactViewHelper.php`.
Dates use ``date``, deadlines use ``deadline`` and hours use ``time``.
Use ``place`` for a location, ``organisation`` for a company, ``people``
for group size and ``language`` for spoken languages. Each kind has a
translated default label in :file:`Resources/Private/Language/search.xlf`.
Pass a more specific label such as “Apply by” when available.

*   ``fact`` draws a term and its description. An empty slot produces no
    markup. The default ``line`` variant hides the label visually.
    Use ``labelled`` for a visible label and ``boxed`` in a detail panel.
*   ``factList`` owns the description list and accepts ``stack``, ``row``,
    ``grid`` or ``aside``. The last layout uses two columns on tablets
    and one in the narrow desktop panel.
*   ``d:layout.recordDetail`` takes ``header``, ``aside`` and ``main``
    fragments. The panel precedes the body on small screens. Embedded
    addresses keep their existing presentation.

Controls
--------

Keep the extension's form bindings. Use ``d:molecule.filterRow`` for a
labelled list of choices, ``resultBar`` with ``count`` and ``controls``
fragments, and ``linkMenu`` with ``label`` and ``options`` fragments.
Use ``emptyState`` for a message, hint and optional reset link.

Extbase uses ``d:molecule.pagination``. Solr builds its own URLs and
passes them to the same ``paginationItem`` component. Both use
``di:pageWindow`` for the responsive range of page numbers.

Solr upgrade
------------

For each numbered cObject under ``facts_stringM``, set the corresponding
kind. Keep the keywords field free of these prefixes.

..  code-block:: typoscript

    facts_stringM = USER
    facts_stringM {
        userFunc = Webconsulting\Desiderio\Solr\IndexField->facts
        kinds.10 = place
        10 = TEXT
        10.field = city
    }

Reindex the changed record types to get icons. Values such as
``place|Vienna`` use the same component as the directory. Consecutive parts
of a location share a pin. Plain values and unknown prefixes stay readable
without an icon. Projects overriding :file:`Solr/Partials/Result/Document.html`
should adopt the record card and remove selectors for
``d-solr-result-card__*``. The Solr document attributes remain on the article.

Verification
------------

Run ``node Tests/JavaScript/RecordViews.browser.mjs`` in the package against
a seeded lab with built assets. Set ``RECORD_BASE`` to select the lab origin,
``RECORD_MEMBER`` and ``RECORD_PASSWORD`` to include protected views, and
``RECORD_SCREENSHOTS`` to save local screenshots. The script runs axe on the
main region and compares the grid, title, icons and pager at three widths.
