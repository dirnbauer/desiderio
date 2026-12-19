..  include:: /Includes.rst.txt

..  _configuration-jobs:

======================
Jobs (jobapplications)
======================

With ``itx/jobapplications`` installed, the set ``webconsulting/desiderio-jobs``
styles its job list, job page, application form, success page and contact list
with the component library. The set depends on the extension's own set
``itx/jobapplications``. The extension's sets for Bootstrap and jQuery are not
needed: the templates work without both, and the filters and the form work
without JavaScript.

..  code-block:: yaml
    :caption: config/sites/<site>/config.yaml

    dependencies:
      - webconsulting/desiderio-jobs

Run ``vendor/bin/typo3 extension:setup`` once. It adds the two fields below.

..  _configuration-jobs-employer:

Employer
========

A job has two more fields:

:guilabel:`Employer`
    Name of the employer, for a website that lists jobs of several companies.
    If it is empty, the company name from the extension's settings
    (``plugin.tx_jobapplications.settings.googleJobs.companyName``) applies.

:guilabel:`Employer's website`
    Linked on the page of the job.

In a template, ``dv:jobs.employer`` returns both:

..  code-block:: html

    <f:variable name="employer" value="{dv:jobs.employer(posting: posting, company: settings.googleJobs)}" />
    {employer.name}

..  _configuration-jobs-salary:

Salary
======

The minimum and maximum of a job are formatted in the language of the page. A
minimum alone is shown as "from", both as a range. The currency comes from the
amount if it names one ("CHF 92000"), else from
``plugin.tx_jobapplications.settings.googleJobs.currency``.

..  _configuration-jobs-structured-data:

Structured data
===============

The page of a job prints one schema.org ``JobPosting``. It contains only facts
the page shows and follows ``desiderio.seo.structuredDataEnabled``. The set
switches the extension's own output off (``enableGoogleJobs = 0``). A job
without an employer or a publication date gets no structured data.

..  _configuration-jobs-form:

Application form
================

The form asks for name, email address, telephone number, salary expectation,
start date, message and consent. Errors appear at the field and in a summary
that links to the fields, in the language of the page.

Salutation and postal address are left out. To add fields, override the partial
``Application/AdditionalFormFields``.

..  warning::

    The form has no upload field. The extension stores uploaded files in
    ``fileadmin/applications``, and a web server usually delivers files from
    ``fileadmin``. Close that folder to the web before you add uploads.

    The extension's upload address accepts files even if no form offers an
    upload. Switch it off in the site package if you do not use it:

    ..  code-block:: php
        :caption: EXT:site_package/Configuration/RequestMiddlewares.php

        return [
            'frontend' => [
                'itx/jobapplications/fileupload' => ['disabled' => true],
                'itx/jobapplications/file-revert' => ['disabled' => true],
            ],
        ];

The extension measures the length of the message in bytes. Umlauts count as two,
most Chinese characters as three.

..  _configuration-jobs-cleanup:

Deleting applications
=====================

Run one of the extension's commands regularly, for example with the scheduler:

..  code-block:: bash

    # delete applications older than 90 days
    vendor/bin/typo3 jobapplications:cleanupApplicationsCommand 90

    # or keep them without personal data
    vendor/bin/typo3 jobapplications:anonymizeApplicationsCommand 90

With ``--withStatus`` the first command deletes only applications in an end
status.

..  _configuration-jobs-options:

Optional settings
=================

..  code-block:: typoscript

    # "All positions" below a job links to this page
    plugin.tx_jobapplications.settings.listPid = 123
