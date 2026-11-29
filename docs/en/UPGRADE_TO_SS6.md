# Upgrade to Silverstripe CMS 6

## 1. Requirements

⚠️ BREAKING CHANGE: update `composer.json` constraints.

- `silverstripe/recipe-cms`: `^4.0 || ^5.0` -> `^6.0`. SS4 and SS5 are no longer supported.
- `sunnysideup/ecommerce`: `5.x-dev` -> `dev-main`.

**🚨 CRITICAL REVIEW REQUIRED: `sunnysideup/ecommerce` is pinned to the unstable `dev-main` branch. Confirm it actually supports SS6, and pin to a tagged release once one exists.**

## 2. Extension base class

⚠️ BREAKING CHANGE: `Sunnysideup\EcommerceProductVariation\Model\Buyables\ProductWithVariationDecorator` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`.

**🚨 CRITICAL REVIEW REQUIRED: this change was made by the automated upgrader and is likely wrong or incomplete. The class defines DB fields and relations (`$db`, `$has_many`) and uses `updateCMSFields`, which need `DataExtension`. As far as we know `SilverStripe\ORM\DataExtension` still exists in SS6. Verify against the SS6 API and revert to `DataExtension` if needed.**

**🚨 CRITICAL REVIEW REQUIRED: the class still uses `$this->owner` throughout. Replace with `$this->getOwner()` if required by SS6.**

- Any project code that subclasses or references the decorator's `DataExtension` behaviour must be re-tested.

## 3. Removed / renamed framework APIs

⚠️ BREAKING CHANGE: replace the following if used in your own code or subclasses.

| Old | New |
| --- | --- |
| `SilverStripe\ORM\ArrayList` | `SilverStripe\Model\List\ArrayList` |
| `SilverStripe\Forms\RequiredFields` | `SilverStripe\Forms\RequiredFieldsValidator` |
| `Convert::array2json($x)` | `json_encode($x)` |
| `Config::inst()->Update(...)` | `Config::modify()->set(...)` |

Affected files: `ProductVariation`, `ProductAttributeType`, `ProductWithVariationDecorator`, `ProductWithVariationDecoratorController`, `CreateEcommerceVariations`, `EcommerceProductVariationTaskDeleteVariations`.

## 4. Config

⚠️ BREAKING CHANGE: `_config/database.legacy.yml` now targets `SilverStripe\Dev\Command\DbBuild` (was `SilverStripe\ORM\DatabaseAdmin`) for `classname_value_remapping`.

- If you add your own class remapping, move it to `DbBuild` as well.
- Check that `DbBuild` honours `classname_value_remapping` in your SS6 version, so legacy class names are still remapped on `dev/build`.

**🚨 CRITICAL REVIEW REQUIRED: `_config/config.yml` is unchanged and likely broken.**
- `extra_requirements_javascript` with `framework/thirdparty/...` paths no longer exists. Use a `LeftAndMainExtension` / `Requirements` with `vendor/module: path` resources.
- The `DataObjectSorterDOD` extension is referenced as a non-namespaced class.

**🚨 CRITICAL REVIEW REQUIRED: `_config/routes.yml` points the `CreateEcommerceVariations_Batch` route at a target that does not exist.**

## 5. Behaviour and security changes

⚠️ BREAKING CHANGE: `CreateEcommerceVariations::init()` now throws an `HTTPResponse_Exception` (403) when the user lacks CMS access or the shop admin permission. Previously the return value of `Security::permissionFailure()` was ignored, so unauthorised users could still run add/rename/remove actions. Custom subclasses that override `init()` must follow the same pattern.

- `CreateEcommerceVariations` JSON output is now produced by `json_encode` (output may differ slightly from `Convert::array2json`).
- `class_exists(\Foo\Bar)` calls (bare constants, fatal on PHP 8) are now `class_exists(\Foo\Bar::class)` in `CreateEcommerceVariationsField` and `ProductWithVariationDecorator`. This fixes the optional `dataobjectsorter` and `gridfieldextensions` integrations.

## 6. Templates

- Old `<% _t("KEY", "Default") %>` calls are converted to `<%t KEY 'Default' %>` in `VariationsTable.ss` and `SelectVariationFromProductGroup.ss`. Add or update the matching entries in your lang files.

**🚨 CRITICAL REVIEW REQUIRED: `templates/Includes/ProductVariationImage.ss` still uses the old `<% sprintf(_t("Product.IMAGE","%s image"),$Title.ATT) %>` syntax and carries a `TODO`. Rewrite it with `<%t Product.IMAGE '{title} image' title=$Title.ATT %>`.**

**🚨 CRITICAL REVIEW REQUIRED: templates still use `.ss` locations, `themedCSS` and `RenderWith(Class::class)`. Check that template resolution and requirement loading work in SS6.**

## 7. Unfinished code needing manual follow-up

**🚨 CRITICAL REVIEW REQUIRED: `src/Control/CreateEcommerceVariations.php`**
- `select()` and `move()` are unfinished (`die`, undefined `$obj`).
- `init()` reads `$_GET['_position']` instead of `position`.
- `cansavevariation` uses undefined variables.

**🚨 CRITICAL REVIEW REQUIRED: `src/Model/Buyables/ProductVariation.php`: `$fullNameLinkField->dontEscape` is no longer supported. Replace with an `HTMLReadonlyField`.**

**🚨 CRITICAL REVIEW REQUIRED: about 100 `@@@@ START REPLACEMENT @@@@` comment blocks were left in `src/` by the automated upgrader. Review each one, apply or reject its suggestion, and delete the marker. They also sit in the middle of `use` import blocks.**

## 8. Security review

**🚨 CRITICAL REVIEW REQUIRED: `CreateEcommerceVariations` echoes the user-supplied `value` in JSON messages without escaping and reads `$_GET` directly. This is low risk now that it is admin-only, but should be sanitised.**

**🚨 CRITICAL REVIEW REQUIRED: `ProductWithVariationDecorator` builds several `DB::query` / `where` statements with interpolated IDs. The values appear to be ints or numeric-checked, but convert them to parameterised queries.**

## 9. Other

- `.agents/` added to `.gitignore` (no action needed).
