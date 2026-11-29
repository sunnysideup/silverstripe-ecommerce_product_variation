# Final review (SS5 -> SS6)

## Fixed
- src/Control/ProductWithVariationDecoratorController.php: `RequiredFields::class` -> `RequiredFieldsValidator::class` (class removed in SS6, import was already changed).
- src/Control/CreateEcommerceVariations.php: `Convert::array2json` -> `json_encode` (removed API).
- src/Control/CreateEcommerceVariations.php: `init()` ignored the result of `Security::permissionFailure`, so unauthorised users could still run add/rename/remove; now throws an HTTPResponse_Exception (security).
- src/Model/Buyables/ProductWithVariationDecorator.php: `extends DataExtension` -> `extends Extension` (DataExtension removed in SS6; `Extension` was already imported).
- src/Model/Buyables/ProductWithVariationDecorator.php: `Config::inst()->Update(...)` -> `Config::modify()->set(...)` (removed API).
- src/Form/CreateEcommerceVariationsField.php, ProductWithVariationDecorator.php: `class_exists(\Foo\Bar)` used undefined constants; now `::class` (fatal error on PHP 8).

## ⚠️ Upgrade work still to do
- src/Model/Buyables/ProductWithVariationDecorator.php: uses `$this->owner` throughout; verify against SS6 `Extension` (`getOwner()`), and DataExtension-style `$db`/`$has_many` config on an `Extension` still needs to work (extra fields via extension config).
- src/Control/CreateEcommerceVariations.php: `select()`/`move()` are unfinished (`die`, undefined `$obj`); `init()` reads `$_GET['_position']` instead of `position`; `cansavevariation` has undefined variables.
- src/Model/Buyables/ProductVariation.php: `$fullNameLinkField->dontEscape` is no longer supported; use an HTMLReadonlyField.
- _config/config.yml: `extra_requirements_javascript` with `framework/thirdparty/...` paths no longer exists; use LeftAndMainExtension/`Requirements` with `vendor/module: path` resources. `DataObjectSorterDOD` extension referenced as a non-namespaced class.
- _config/routes.yml: `CreateEcommerceVariations_Batch` route target does not exist.
- Templates still use `themedCSS`/`.ss` and `RenderWith(Class::class)`; check template locations.
- composer.json: `sunnysideup/ecommerce: dev-main` must provide SS6 support.
- ~100 `@@@@ START REPLACEMENT @@@@` comment markers left in src/ for manual review.

## 🚨 Security issues needing a human
- src/Control/CreateEcommerceVariations.php: JSON responses echo user-supplied `value` in messages without escaping (admin-only after fix, low risk); `$_GET` used directly.
- src/Model/Buyables/ProductWithVariationDecorator.php: several `DB::query`/`where` use interpolated IDs; values appear to be ints/numeric-checked, but should be converted to parameterised queries.
