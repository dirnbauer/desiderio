..  include:: /Includes.rst.txt

..  _addresses:

====================
Addresses and search
====================

Desiderio has templates for `EXT:tt_address
<https://extensions.typo3.org/extension/tt_address>`__ and makes addresses,
events, glossary terms and jobs searchable with EXT:solr. Both parts are site
sets of their own; nothing is loaded without them.

..  code-block:: yaml
    :caption: config/sites/<site>/config.yaml

    dependencies:
      - webconsulting/solr-defaults
      - webconsulting/desiderio-addresses
      - webconsulting/desiderio-solr-records

Five more fields
================

When tt_address is installed, an address has a tab with five more fields. Run
:bash:`vendor/bin/typo3 extension:setup` to create the columns.

============================== ============================== ==========================================
Field                          Type                           Value
============================== ============================== ==========================================
`tx_desiderio_industry`        category, one                  a record editors add and translate
`tx_desiderio_services`        category, several              a record editors add and translate
`tx_desiderio_languages`       select, several                ISO 639-1 codes: `de,en`
`tx_desiderio_company_size`    select                         `micro`, `small`, `medium`, `large`
`tx_desiderio_opening_hours`   text                           schema.org notation, one rule per line
============================== ============================== ==========================================

Industry and services are categories because their list differs from site to
site. Languages, size and opening hours have a fixed notation, so that their
labels follow the language of the page.

To offer each field its own category tree, set the starting points in the page
TSconfig of the address folder:

..  code-block:: typoscript

    TCEFORM.tt_address {
      tx_desiderio_industry.config.treeConfig.startingPoints = 120
      tx_desiderio_services.config.treeConfig.startingPoints = 121
    }

Pages
=====

..  confval:: desiderio.addresses.searchPage
    :type: string

    Page with the plugin of EXT:solr, as a uid or a path such as
    `/addresses/search`. On this page the search finds addresses only, shows
    all of them before anyone types and has the filters of an address.

..  confval:: desiderio.addresses.detailPage
    :type: string

    Page with the plugin of tt_address. Results link to it. Choose the address
    folder in the plugin: an address outside that folder is not shown. Empty:
    addresses are not indexed.

..  confval:: desiderio.addresses.itemsPerPage
    :type: int
    :default: 20

    Addresses on one page of the directory. A number in the plugin wins.

..  confval:: desiderio.addresses.pageSizes
    :type: string
    :default: 20,50,100,500

    The numbers visitors choose from in the menu above the directory. Every
    choice is a page of its own in the cache. Empty: no menu.

A route enhancer gives an address a short URL:

..  code-block:: yaml

    routeEnhancers:
      AddressDirectory:
        type: Extbase
        namespace: tx_ttaddress_listview
        limitToPages:
          - 'page["slug"] == "/addresses/directory"'
        routes:
          - routePath: '/list-{page}'
            _controller: 'Address::list'
            _arguments: { page: currentPage }
            requirements: { page: '\d+' }
          - routePath: '/{address}'
            _controller: 'Address::show'
            _arguments: { address: address }
        defaultController: 'Address::list'
        aspects:
          page:
            type: StaticRangeMapper
            start: '1'
            end: '100'
          address:
            type: PersistedAliasMapper
            tableName: tt_address
            routeFieldName: slug

Give the pages of the list a path no other enhancer uses. EXT:news often claims
`/page-{page}` on every page; the list then shows its first page each time.

The address page has schema.org data: `Person` for a record with a first or
last name, `LocalBusiness` for one with opening hours, otherwise
`Organization`.

The plugin's map display mode shows the list. On the detail page, entries
with coordinates use the split Map Embed layout. Its OpenStreetMap frame can
be replaced by the host site. Entries without coordinates keep the external
link when an address is available.

Reindex the ``addresses`` queue after adding city and company to the indexed
``subTitle``. Solr copies this field into ``spell`` for autocomplete. The result
snippet continues to use the description.

Events, glossary and jobs
=========================

Name the page a result links to. A type without a page is not indexed.

..  confval:: desiderio.solrRecords.eventDetailPage
    :type: string

    Page with the detail plugin of EXT:sf_event_mgt.

..  confval:: desiderio.solrRecords.glossaryPage
    :type: string

    Page with the plugin of EXT:dpn_glossary.

..  confval:: desiderio.solrRecords.jobDetailPage
    :type: string

    Page with the detail plugin of EXT:jobapplications.

..  confval:: desiderio.solrRecords.excludedPages
    :type: string

    Paths of public pages that make no sense as a result, comma-separated
    without spaces: a detail page without a record, a form that needs one.
    Needs MySQL or MariaDB.

Filters
=======

The site search shows the filters of a type after the visitor picked it.
A filter needs at least two options to appear.

================  ===========================================================
Type              Filters
================  ===========================================================
Pages, news       category, tag, author, year
Addresses         industry, services, country, city, languages, size, opening hours
Events            region, topic, format, attendance, month, country, city, price
Jobs              category, employer, department, career level, country, city, working
                  time, contract, place of work
Glossary          first letter, type of term
================  ===========================================================

Region, topic, format and attendance are the categories below four parents with
these titles (default language). Other parents: set `parent` and `notBelow` in
`plugin.tx_solr.index.queue.events.fields`. Categories outside these branches
stay in the category filter.

The price of an event (free, paid, early bird) is worked out when the event is
indexed. An early-bird price that ends later stays in the filter until the
next indexing.

Every queue may fill the field `facts_stringM`; the result shows these short
facts above its text.

..  code-block:: typoscript

    plugin.tx_solr.index.queue.products.fields {
      facts_stringM = USER
      facts_stringM {
        userFunc = Webconsulting\Desiderio\Solr\IndexField->facts
        10 = TEXT
        10.field = item_number
      }
    }

What is not indexed
===================

- Pages, addresses and events with a login group, and pages directly below a
  page that passes its login group on.
- E-mail addresses and telephone numbers of an address, and the e-mail address
  of a news author.
