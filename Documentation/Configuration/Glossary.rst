..  include:: /Includes.rst.txt

..  _configuration-glossary:

=======================
Glossary (dpn_glossary)
=======================

With ``featdd/dpn-glossary`` installed, the set
``webconsulting/desiderio-glossary`` styles its A to Z list, the page of a term
and the three preview elements (newest, random, selected) with the component
library. It also explains terms in running text. The set depends on the
extension's own set ``featdd/dpn-glossary``.

..  code-block:: yaml
    :caption: config/sites/<site>/config.yaml

    dependencies:
      - webconsulting/desiderio-glossary

Run ``vendor/bin/typo3 extension:setup`` once after installing the extension.

..  _configuration-glossary-settings:

Settings
========

..  list-table::
    :header-rows: 1
    :widths: 36 64

    *   - Setting
        - Purpose
    *   - ``dpn-glossary.storagePidList``
        - Uid of the folder with the terms.
    *   - ``dpn-glossary.glossaryPage``
        - Uid of the page with the plugin :guilabel:`Glossary`. Links to a term
          lead there.
    *   - ``dpn-glossary.parsingPids``
        - Uids of the pages on which terms in running text are explained,
          separated by commas. Empty means no page, ``0`` every page. This
          differs from the extension alone, where empty means every page.

The set turns off the extension's stylesheet and tooltip and changes these
defaults: one page for all letters, only the first mention of a term on a page,
and no explanations in headings, links, controls, code samples, quotations,
forms, navigation, header or footer.

..  _configuration-glossary-text:

Terms in running text
=====================

A term becomes a button that opens a short explanation with a link to its page.
It works with mouse, keyboard, touch and screen reader, and needs no
JavaScript: it uses the browser's ``popover`` attribute. The template is
:file:`Resources/Private/Extensions/DpnGlossary/Templates/Term/Link.html`.

*   The parser runs while a page is built. The page cache stores the result, so
    a cached page costs nothing extra. The more terms there are, the longer the
    build takes; list only the pages that benefit.
*   Leave ``dpn-glossary.maxReplacementPerPage`` at ``1``. The explanation's id
    is made from the term, and a second one on the same page would repeat it.
*   In the Visual Editor terms are not marked, so that the explanation is never
    saved into the text.
*   The parser reads the page as HTML and writes it again. It drops attributes
    whose names start with ``@``, ``#``, ``[`` or ``(``, such as Alpine's
    ``@click``; write ``x-on:click`` on a page with explanations.
*   In Chinese and Japanese, terms are found without spaces around them.

..  _configuration-glossary-translations:

Translations
============

*   The list is sorted by the rules of the page's language. Chinese terms stand
    under the first letter of their pinyin.
*   A translated term needs as many synonyms as the original. Inflected forms,
    for example in Hungarian, can be entered as synonyms.
*   The element :guilabel:`Glossary preview selected` needs the translated
    terms selected in its translation.
*   The random preview changes when the page cache is renewed, not with each
    visit.

..  _configuration-glossary-structured-data:

Structured data
===============

With ``desiderio.seo.structuredDataEnabled`` the list contains a schema.org
``DefinedTermSet`` and the page of a term a ``DefinedTerm``.
