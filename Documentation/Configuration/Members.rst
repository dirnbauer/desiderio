..  include:: /Includes.rst.txt

..  _configuration-members:

=======================
Member area (femanager)
=======================

With ``in2code/femanager`` version 14 installed, the set
``webconsulting/desiderio-members`` styles registration, profile, member list
and member page with the component library. It depends on the set of femanager.

..  code-block:: yaml
    :caption: config/sites/<site>/config.yaml

    dependencies:
      - webconsulting/desiderio-members

Create the login page, the folder for the accounts and the group with
``vendor/bin/typo3 desiderio:login:seed-pages --parent=<page uid>``. Then place
the plugins :guilabel:`Registration`, :guilabel:`Edit` and :guilabel:`List` and
choose that folder as record storage page.

..  _configuration-members-changes:

What the set changes
====================

*   The forms work without JavaScript. The server checks every field. The script
    and the stylesheet of femanager are off, and so are its two endpoints for
    live validation and for the list of states: the first one tells anybody
    whether a username exists.
*   Opening a link of the confirmation mail shows a page with a button. Only the
    button confirms or deletes the account, so a mail scanner does neither.
*   After the registration the visitor sees a status page, not the empty form.
*   Links in the confirmation mail lead to the page in the language in which the
    visitor registered.
*   A password needs 8 to 100 characters with a capital letter, a number and a
    special character. femanager does not read the password policy of TYPO3.
*   The profile refuses a username that another account uses.
*   ``plugin.tx_femanager.settings.uploadFolder`` is empty. femanager accepts a
    picture even if the form has no field for it and stores it in a public
    folder. Set a folder only if members may upload pictures.
*   To delete an account, members open a separate form and enter their current
    username exactly as shown. The copy button is optional. The browser checks
    the name even with JavaScript off. The server requires a matching POST
    before femanager runs its identity and token checks.

If you override :file:`Misc/DeleteLink.fluid.html`, include the required
``deleteConfirmation`` field in the delete form. The site set enables the
check with ``plugin.tx_femanager.settings.edit.requireDeleteConfirmation``.
Use the current login name, including its original spelling and case.

..  _configuration-members-login:

Link to the login
=================

The templates link to the page in ``desiderio.login.pageId``. Without it they
use the target of the site's 403 error handler (``loginRedirectTarget``).

..  _configuration-members-partials:

Places for your own additions
=============================

Three partials are empty or short on purpose. Override them in a partial root
path with a number above 200:

..  list-table::
    :header-rows: 1
    :widths: 36 64

    *   - Partial
        - Where it appears
    *   - ``Fields/Newsletter``
        - Between the fields and the button of registration and profile, for a
          newsletter checkbox.
    *   - ``Member/AfterMessages``
        - Below the messages of the status page.
    *   - ``User/Badge``
        - Below the name in the member list and on the member page.

..  _configuration-members-limits:

Limits
======

*   The invitation plugin, the picture field, the field for the state and the
    mails to administrators keep the templates of femanager.
*   femanager allows ten registrations per hour and IP address
    (``plugin.tx_femanager.settings.ratelimiter``). Clearing all caches resets
    the count.
*   An account a member deletes stays in the database, marked as deleted.
*   Member pages need a login, so they carry no structured data.
