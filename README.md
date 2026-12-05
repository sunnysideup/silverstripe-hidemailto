# Silverstripe hidemailto module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-hidemailto.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-hidemailto)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-hidemailto/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-hidemailto/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-hidemailto/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-hidemailto?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/hidemailto/version)](https://packagist.org/packages/sunnysideup/hidemailto)
[![License](https://poser.pugx.org/sunnysideup/hidemailto/license)](https://packagist.org/packages/sunnysideup/hidemailto)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/hidemailto/d/monthly)](https://packagist.org/packages/sunnysideup/hidemailto)


## TL;DR

This module allows you to hide mailto statements
so that spammers are less likely to pick up emails from
your Silverstripe website.


### Developer

Nicolaas Francken [at] sunnysideup.co.nz


### Requirements

see composer.json


### Documentation

Please contact author for more details.

Any bug reports and/or feature requests will be
looked at in detail

We are also very happy to provide personalised support
for this module in exchange for a small donation.


### Installation Instructions

1. Find out how to add modules to SS and add module as per usual.

2. Review configs and add entries to app/_config/config.yml
(or similar) as necessary.
In the _config/ folder of this module
you can usually find some examples of config options (if any).


### Outstanding issues (Silverstripe 6 review)

- src/HideMailtoController.php: `allowed_domains` defaults to `*`; set it explicitly in project config (low).
- src/HideMailtoRole.php / HideMailtoController: `mailto/<MemberID>` reveals any member's email address to anyone by ID enumeration (medium, design issue).
- tests/HidemailtoTest.php: no namespace; `TestDevBuild` is not a real test and uses shell_exec on `framework/` (low).


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/hidemailto
```

### Configuration



In the `_config` folder you will find the `hidemailto.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `hidemailto.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
