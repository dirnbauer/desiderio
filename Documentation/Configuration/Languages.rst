..  include:: /Includes.rst.txt

..  _configuration-languages:

==============
Add a language
==============

Desiderio ships its frontend texts in English, German, Chinese and Hungarian.
French, Spanish and Italian cover a part of them. A further language takes
five steps. None of them changes a template.

..  _configuration-languages-site:

1. Add the language to the site
===============================

Open :guilabel:`Site Management > Sites`, edit the site and add the language.
The locale decides which labels TYPO3 loads and how dates and numbers look.

..  code-block:: yaml
    :caption: config/sites/<site>/config.yaml

    languages:
      -
        languageId: 4
        title: French
        navigationTitle: Français
        locale: fr_FR.UTF-8
        base: /fr/
        fallbackType: fallback
        fallbacks: '0'

..  _configuration-languages-packs:

2. Load the labels of TYPO3 and the extensions
==============================================

TYPO3, News, Solr and others have official translations. Load them on every
installation, also as part of the deployment:

..  code-block:: bash

    vendor/bin/typo3 language:update fr

..  _configuration-languages-labels:

3. Translate the Desiderio labels
=================================

Copy these files from :file:`Resources/Private/Language/` to your site package,
put the language code in front (:file:`fr.locallang.xlf`) and set
``trgLang="fr"``. Every ``<source>`` gets a ``<target>``.

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   - File
        - Contains
    *   - :file:`locallang.xlf`
        - Page header, navigation, "Skip to main content", News, Blog and login
    *   - :file:`labels.xlf`
        - Content elements and Solr search
    *   - :file:`forms.xlf`
        - TYPO3 Form Framework and its e-mails
    *   - :file:`powermail.xlf`
        - Powermail

Then register each file. An update of Desiderio does not overwrite it there.

..  code-block:: php
    :caption: EXT:my_sitepackage/ext_localconf.php

    foreach (['locallang', 'labels', 'forms', 'powermail'] as $name) {
        $GLOBALS['TYPO3_CONF_VARS']['LANG']['resourceOverrides']['fr']['EXT:desiderio/Resources/Private/Language/' . $name . '.xlf'][]
            = 'EXT:my_sitepackage/Resources/Private/Language/fr.' . $name . '.xlf';
    }

A complete translation is also welcome as a pull request to Desiderio.

..  _configuration-languages-plural:

4. Write singular and plural correctly
======================================

Labels with a number use the ICU message format that TYPO3 supports since
version 14.2. Languages differ in how many forms they need:

..  code-block:: text

    English   {count, plural, one {# article} other {# articles}}
    German    {count, plural, one {# Artikel} other {# Artikel}}
    Chinese   {count, plural, other {# 篇文章}}
    Polish    {count, plural, one {# artykuł} few {# artykuły} many {# artykułów} other {# artykułu}}

*   Keep the name in braces (``count``) as it is, translate only the words.
*   ``other`` is always required.
*   ``#`` prints the number. ``=0 {No articles}`` covers zero.
*   The forms of every language are listed in the
    `Unicode plural rules <https://www.unicode.org/cldr/charts/latest/supplemental/language_plural_rules.html>`__.

In your own templates, pass the number by name:

..  code-block:: html

    <f:translate key="news.entries.count" extensionName="desiderio" arguments="{count: total}" />

Never build a sentence from parts such as ``{count} <f:translate …/>``. The
word order differs between languages.

..  _configuration-languages-check:

5. Translate the content and check the result
=============================================

Create the page translations in :guilabel:`Content > Layout`, then:

..  code-block:: bash

    vendor/bin/typo3 cache:flush

Open a page in the new language and check the parts nobody sees at first
sight: press :kbd:`Tab` once for "Skip to main content", open the search and
the menu on a phone, submit an empty form and search for a word without
results. English words in these places are labels that are still missing.

..  note::

    Desiderio has not been tested with languages that are written from right
    to left.

If you add the language to Desiderio itself, add its code to ``LANGUAGES`` in
:file:`Tests/Unit/FrontendLabelTranslationTest.php`. The test then finds
missing labels and changed placeholders.
