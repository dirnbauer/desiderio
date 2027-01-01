..  include:: /Includes.rst.txt

..  _configuration-events:

======================
Events (sf_event_mgt)
======================

With ``derhansen/sf_event_mgt`` version 9 installed, the set
``webconsulting/desiderio-events`` styles the list, the event, the month
calendar, the search, the registration and its answers, the registrations of a
logged-in member and the mails. It depends on the set of the extension.

..  code-block:: yaml
    :caption: config/sites/<site>/config.yaml

    dependencies:
      - webconsulting/desiderio-events

With ``derhansen/sf-event-mgt-contentelements`` editors can also put content
elements into an event. The set defines their rendering, because that extension
ships no site set.

..  _configuration-events-settings:

Settings
========

..  list-table::
    :header-rows: 1
    :widths: 42 58

    *   - Setting
        - Meaning
    *   - ``desiderio.events.listHeadingLevel``
        - Heading level of the event titles in lists, 2 to 4. Default: 2.
    *   - ``desiderio.events.searchItemsPerPage``
        - Events on one page of the search results. Default: 9. 0 shows all on
          one page.
    *   - ``desiderio.events.registrationFields``
        - Fields of the registration form in their order. First name, last name,
          e-mail and every required field always show.
    *   - ``desiderio.events.categories.cancelled``
        - Slug of the category for cancelled events. Default: ``cancelled``.
    *   - ``desiderio.events.categories.hybrid``
        - Slug of the category for events on site and online. Default:
          ``hybrid``.
    *   - ``desiderio.events.categories.online``
        - Slug of the category for online events. Default: ``online``.

..  _configuration-events-categories:

Filters and categories
======================

The list offers one row of filters per parent category. Its child categories are
the choices. One choice per row; choices of several rows narrow the list
together. The filters are links and work without JavaScript.

The event record has no field for "cancelled", "hybrid" and "online". The three
categories above carry this. They set the badge of the event and the status and
attendance mode in the structured data.

..  _configuration-events-search:

Search
======

The search of the plugin runs on the database and needs no search server. It
looks in title, teaser, description, programme, venue and city.

With EXT:solr and the set ``webconsulting/desiderio-solr-records`` the field also
suggests up to five events while a visitor types. A suggestion opens the event. Reindex the
events once after the set is added. Without Solr the form works as before.

..  _configuration-events-mails:

Mails
=====

The extension sends mails only when
``sf_event_mgt.notification.senderEmail`` is set. Subject and text come in the
language of the registration: English, German, Chinese or Hungarian.

Links for confirming and cancelling open a page with a button. A mail scanner
that follows the link changes nothing.

..  _configuration-events-structured-data:

Structured data
===============

An event carries schema.org ``Event`` data with place, organiser, speakers,
images and one offer per valid price. Google recommends three fields that come
from the records: the image of the event, its price and the link of the
organiser. A cancelled event has no offers. The extension stores local time without a time zone,
so the dates have no offset. Turn the output off with
``desiderio.seo.structuredDataEnabled``.

An early-bird price disappears after its last day. The page stays in the cache
no longer than that.

..  _configuration-events-limits:

Limits
======

*   Online payment is not styled. The payment templates of the extension stay as
    they are.
*   The links "Add to Google, Outlook or Yahoo calendar" are left out. The
    calendar file (.ics) works with all of them.
*   Delete old registrations with
    ``vendor/bin/typo3 sf_event_mgt:cleanup:gdpr 30`` as a scheduled task. The
    number is the days after the end of the event.
