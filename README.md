# Silverstripe ecommerce product variation module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-ecommerce_product_variation.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-ecommerce_product_variation)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce_product_variation/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-ecommerce_product_variation/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-ecommerce_product_variation/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-ecommerce_product_variation?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/ecommerce_product_variation/version)](https://packagist.org/packages/sunnysideup/ecommerce_product_variation)
[![License](https://poser.pugx.org/sunnysideup/ecommerce_product_variation/license)](https://packagist.org/packages/sunnysideup/ecommerce_product_variation)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/ecommerce_product_variation/d/monthly)](https://packagist.org/packages/sunnysideup/ecommerce_product_variation)


## TL;DR

Create product variations within e-commerce
(e.g. if you have a sock you can now sell a red XL sock
or a small blue sock).

### Developers

Nicolaas Francken [at] sunnysideup.co.nz


### Documentation

Please contact author for more details.

Any bug reports and/or feature requests will be
looked at

We are also very happy to provide personalised support
for this module in exchange for a small donation.


### Requirements

see composer.json


### Project Home

See http://code.google.com/p/silverstripe-ecommerce

### Demo

See http://www.silverstripe-ecommerce.com


### Installation Instructions

1. Find out how to add modules to SS and add module as per usual.

2. Review configs and add entries to app/_config/config.yml
(or similar) as necessary.
In the _config/ folder of this module
you can usually find some examples of config options (if any).



### Outstanding issues (Silverstripe 6 review)

- src/Control/CreateEcommerceVariations.php: `select()` and `move()` are unfinished (`die`, undefined `$obj`); admin-only actions - low.
- src/Model/Buyables/ProductVariation.php: `$fullNameLinkField->dontEscape` is unsupported; use an HTMLReadonlyField - low.
- src/Model/Buyables/ProductWithVariationDecorator.php: some `DB::query` calls interpolate IDs (int-sourced); convert to parameterised queries - low.
- src/: about 100 leftover `@@@@ START REPLACEMENT @@@@` comment markers from the automated upgrade - cosmetic.
- templates/Includes/ProductVariationImage.ss: old `sprintf(_t(...))` syntax; rewrite with `<%t %>` - low.
- Templates/`themedCSS`/`RenderWith(Class::class)` template resolution not verified on SS6 - low.


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/ecommerce_product_variation
```

### Configuration



In the `_config` folder you will find the `ecommerce_product_variation.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `ecommerce_product_variation.yml.example` files into your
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
