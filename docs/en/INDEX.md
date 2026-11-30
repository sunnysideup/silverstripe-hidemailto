Hide Mailto================================================================================

This module allows you to hide mailto statements
so that spammers are less likely to pick up emails from
your Silverstripe website.


Developer
-----------------------------------------------
Nicolaas Francken [at] sunnysideup.co.nz


Requirements
-----------------------------------------------
see composer.json


Documentation
-----------------------------------------------
Please contact author for more details.

Any bug reports and/or feature requests will be
looked at in detail

We are also very happy to provide personalised support
for this module in exchange for a small donation.


Installation Instructions
-----------------------------------------------

1. Find out how to add modules to SS and add module as per usual.

2. Review configs and add entries to app/_config/config.yml
(or similar) as necessary.
In the _config/ folder of this module
you can usually find some examples of config options (if any).



## Outstanding issues (Silverstripe 6 review)

- src/HideMailtoController.php: `allowed_domains` defaults to `*`; set it explicitly in project config (low).
- src/HideMailtoRole.php / HideMailtoController: `mailto/<MemberID>` reveals any member's email address to anyone by ID enumeration (medium, design issue).
- tests/HidemailtoTest.php: no namespace; `TestDevBuild` is not a real test and uses shell_exec on `framework/` (low).
