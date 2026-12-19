..  include:: /Includes.rst.txt

..  _configuration-downloads:

======================================
Protected downloads (secure_downloads)
======================================

Desiderio needs no set for ``leuchtfeuer/secure-downloads``: the extension
prints nothing. It replaces the address of a file, and the core element
:guilabel:`File Links` shows that address in Desiderio's file list.

Keep the files outside the document root. Then no address of the web server
leads to them, and no server rule is needed.

#.  Create a file storage with the driver :guilabel:`Secure Downloads`. Its base
    path is relative to the document root, for example
    ``../var/member-downloads/``. The directory must exist.
#.  Place a :guilabel:`File Links` element with files of that storage, or with a
    file collection. Limit its access to the group that may have them.
#.  Narrow the settings of the extension:

..  code-block:: php
    :caption: ext_localconf.php of the site package

    $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['secure_downloads'] = array_replace(
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['secure_downloads'] ?? [],
        [
            'securedDirs' => '',
            'enableGroupCheck' => '0',
            'groupCheckDirs' => '',
            'allowPublicAccess' => '0',
        ],
    );

..  list-table::
    :header-rows: 1
    :widths: 30 70

    *   - Setting
        - Reason
    *   - ``securedDirs``
        - By default the extension also signs the links to all of ``fileadmin``.
    *   - ``enableGroupCheck``
        - With the check, every member could use a link that was passed on: all
          logged-in users share the group ``-2``. Without it, a link belongs to
          one member. It also has to be off so that the extension renews the
          links of a page from the cache for the member who opens it.
    *   - ``allowPublicAccess``
        - A link made without a login gives no access.

A link works as long as its page may stay in the cache, plus one hour
(``cachetimeadd``). Set the cache lifetime in the properties of the page:
TYPO3 sites often keep pages for a long time.

A visitor who opens a protected link without a login is sent to the login page
if the site handles the error 403 with ``RedirectLoginErrorHandler``.

TYPO3 does not link to a page that the visitor may not open. Set
``config.typolinkLinkAccessRestrictedPages = NONE`` where a public page should
link to the member page: the click then leads to the login and back.
