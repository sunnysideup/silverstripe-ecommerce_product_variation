E-commerce Product Variations
================================================================================

Create product variations within e-commerce
(e.g. if you have a sock you can now sell a red XL sock
or a small blue sock).

Developers
-----------------------------------------------
Nicolaas Francken [at] sunnysideup.co.nz


Documentation
-----------------------------------------------
Please contact author for more details.

Any bug reports and/or feature requests will be
looked at

We are also very happy to provide personalised support
for this module in exchange for a small donation.


Requirements
-----------------------------------------------
see composer.json


Project Home
-----------------------------------------------
See http://code.google.com/p/silverstripe-ecommerce

Demo
-----------------------------------------------
See http://www.silverstripe-ecommerce.com


Installation Instructions
-----------------------------------------------

1. Find out how to add modules to SS and add module as per usual.

2. Review configs and add entries to app/_config/config.yml
(or similar) as necessary.
In the _config/ folder of this module
you can usually find some examples of config options (if any).



## Outstanding issues (Silverstripe 6 review)

- src/Control/CreateEcommerceVariations.php: `select()` and `move()` are unfinished (`die`, undefined `$obj`); admin-only actions - low.
- src/Model/Buyables/ProductVariation.php: `$fullNameLinkField->dontEscape` is unsupported; use an HTMLReadonlyField - low.
- src/Model/Buyables/ProductWithVariationDecorator.php: some `DB::query` calls interpolate IDs (int-sourced); convert to parameterised queries - low.
- src/: about 100 leftover `@@@@ START REPLACEMENT @@@@` comment markers from the automated upgrade - cosmetic.
- templates/Includes/ProductVariationImage.ss: old `sprintf(_t(...))` syntax; rewrite with `<%t %>` - low.
- Templates/`themedCSS`/`RenderWith(Class::class)` template resolution not verified on SS6 - low.
