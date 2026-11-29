<?php

namespace Sunnysideup\EcommerceProductVariation\Control;

use SilverStripe\Control\Director;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Convert;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\NumericField;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\Forms\RequiredFields
  * NEW: SilverStripe\Forms\RequiredFieldsValidator ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\Forms\RequiredFields - renamed to RequiredFieldsValidator. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Forms\RequiredFieldsValidator;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\ArrayList
  * NEW: SilverStripe\Model\List\ArrayList ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\ArrayList - renamed to ArrayList. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\List\ArrayList;
use SilverStripe\View\Requirements;
use Sunnysideup\Ecommerce\Api\ShoppingCart;
use Sunnysideup\EcommerceProductVariation\Model\Buyables\ProductVariation;
use Sunnysideup\EcommerceProductVariation\Model\TypesAndValues\ProductAttributeType;
use Sunnysideup\EcommerceProductVariation\Model\TypesAndValues\ProductAttributeValue;

/**
 * ### @@@@ START REPLACEMENT @@@@ ###
 * WHY: automated upgrade
 * OLD:  extends Extension (ignore case)
 * NEW:  extends Extension (COMPLEX)
 * EXP: Check for use of $this->anyVar and replace with $this->anyVar[$this->owner->ID] or consider turning the class into a trait
 * ### @@@@ STOP REPLACEMENT @@@@ ###
 */
class ProductWithVariationDecoratorController extends Extension
{
    /**
     * array of IDs of variations that should be shown
     * if count(array) == 0 then all of them will be shown.
     *
     * @var array
     */
    protected $variationFilter = [];

    /**
     * standard SS Var.
     */
    private static $allowed_actions = [
        'selectvariation',
        'VariationForm',
        'filterforvariations',
    ];

    /**
     * tells us if Javascript should be used in validating
     * the product variation form.
     *
     * @var bool
     */
    private static $use_js_validation = true;

    /**
     * return the variations and apply filter if one has been set.
     *
     * @return DataList
     */
    public function Variations()
    {
        $variations = $this->getOwner()->dataRecord->Variations();
        if ($this->variationFilter && count($this->variationFilter)) {
            $variations = $variations->filter(['ID' => $this->variationFilter]);
        }

        return $variations;
    }

    /**
     * returns a form of the product if it can be purchased.
     *
     * @return Form | NULL
     */
    public function VariationForm()
    {
        if ($this->getOwner()->canPurchase(null, true)) {
            if ($this->getOwner()->HasVariations()) {
                $farray = [];
                $requiredfields = [];
                $attributes = $this->getOwner()->VariationAttributes();
                if ($attributes) {
                    foreach ($attributes as $attribute) {
                        $options = $this->possibleValuesForAttributeType($attribute);
                        if ($options && $options->count()) {
                            $farray[] = $attribute->getDropDownField(_t('ProductWithVariationDecorator.CHOOSE', 'choose') . " {$attribute->Label} " . _t('ProductWithVariationDecorator.DOTDOTDOT', '...'), $options); //new DropdownField("Attribute_".$attribute->ID,$attribute->Name,);
                            $requiredfields[] = "ProductAttributes[{$attribute->ID}]";
                        }
                    }
                }
                $fields = FieldList::create($farray);
            } else {
                $fields = FieldList::create();
            }

            /**
             * ### @@@@ START REPLACEMENT @@@@ ###
             * WHY: automated upgrade
             * OLD: new NumericField (case sensitive)
             * NEW: NumericField::create (COMPLEX)
             * EXP: check the number of decimals required and add as ->setScale(2)
             * ### @@@@ STOP REPLACEMENT @@@@ ###
             */

            /**
             * ### @@@@ START REPLACEMENT @@@@ ###
             * WHY: automated upgrade
             * OLD: NumericField::create (case sensitive)
             * NEW: NumericField::create (COMPLEX)
             * EXP: check the number of decimals required and add as ->setScale(2)
             * ### @@@@ STOP REPLACEMENT @@@@ ###
             */
            $fields->push(NumericField::create('Quantity', 'Quantity', 1)); //TODO: perhaps use a dropdown instead (elimiates need to use keyboard)

            $actions = FieldList::create(
                FormAction::create('addVariation', _t('ProductWithVariationDecorator.ADDLINK', 'Add to cart'))
            );
            $requiredfields[] = 'Quantity';
            $requiredFieldsClass = RequiredFieldsValidator::class;
            $validator = $requiredFieldsClass::create($requiredfields);
            $form = Form::create(
                $this->getOwner(),
                'VariationForm',
                $fields,
                $actions,
                $validator
            );
            Requirements::themedCSS('sunnysideup/ecommerce_product_variation: variationsform', 'ecommerce_product_variation');
            //variation options json generation
            if (Config::inst()->get(ProductWithVariationDecoratorController::class, 'use_js_validation')
                && $this->getOwner()->HasVariations()
            ) {
                Requirements::javascript('sunnysideup/ecommerce_product_variation: ecommerce_product_variation/javascript/SelectEcommerceProductVariations.js');
                $jsObjectName = $form->FormName() . 'Object';
                Requirements::customScript(
                    '
                    var SelectEcommerceProductVariationsOptions = {};
                    SelectEcommerceProductVariationsOptions[\'' . $form->FormName() . "'] = " . $this->getOwner()->VariationsForSaleJSON() . ';'
                );
            }

            return $form;
        }
    }

    public function addVariation($data, $form)
    {
        if ($this->getOwner()->HasVariations() && isset($data['ProductAttributes'])) {
            $data['ProductAttributes'] = Convert::raw2sql($data['ProductAttributes']);
            $variation = $this->getOwner()->getVariationByAttributes($data['ProductAttributes']);
            if ($variation) {
                if ($variation->canPurchase()) {
                    $quantity = round($data['Quantity'], $variation->QuantityDecimals());
                    if (! $quantity) {
                        $quantity = 1;
                    }
                    ShoppingCart::singleton()->addBuyable($variation, $quantity);
                    if ($variation->IsInCart()) {
                        $msg = _t('ProductWithVariationDecorator.SUCCESSFULLYADDED', 'Added to cart.');
                        $status = 'good';
                    } else {
                        $msg = _t('ProductWithVariationDecorator.NOTSUCCESSFULLYADDED', 'Not added to cart.');
                        $status = 'bad';
                    }
                } else {
                    $msg = _t('ProductWithVariationDecorator.VARIATIONNOTAVAILABLE', 'That option is not available.');
                    $status = 'bad';
                }
            } else {
                $msg = _t('ProductWithVariationDecorator.VARIATIONNOTAVAILABLE', 'That option is not available.');
                $status = 'bad';
            }
        } elseif (! $this->getOwner()->HasVariations()) {
            $quantity = round($data['Quantity'], $this->getOwner()->QuantityDecimals());
            if (! $quantity) {
                $quantity = 1;
            }
            ShoppingCart::singleton()->addBuyable($this->getOwner()->dataRecord, $quantity);
            if ($this->getOwner()->IsInCart()) {
                $msg = _t('ProductWithVariationDecorator.SUCCESSFULLYADDED', 'Added to cart.');
                $status = 'good';
            } else {
                $msg = _t('ProductWithVariationDecorator.NOTSUCCESSFULLYADDED', 'Not added to cart.');
                $status = 'bad';
            }
        } else {
            $msg = _t('ProductWithVariationDecorator.VARIATIONNOTFOUND', 'The item(s) you are looking for are not available.');
            $status = 'bad';
        }
        if (Director::is_ajax()) {
            return ShoppingCart::singleton()->setMessageAndReturn($msg, $status);
        }
        ShoppingCart::singleton()->setMessageAndReturn($msg, $status, $form);
        $this->getOwner()->redirectBack();
    }

    /**
     * returns a list of VariationAttributes (e.g. colour, size)
     * and the possible Atrribute Values for each type (e.g. RED, ORANGE, XL).
     *
     * @return ArrayList
     */
    public function AttributeValuesPerAttributeType()
    {
        $types = $this->getOwner()->VariationAttributes();
        $arrayListOuter = ArrayList::create();
        if ($types->count()) {
            foreach ($types as $type) {
                $values = $this->possibleValuesForAttributeType($type);
                $arrayListInner = ArrayList::create();
                foreach ($values as $value) {
                    $arrayListInner->push($value);
                }
                $type->AttributeValues = $arrayListInner;
                $arrayListOuter->push($type);
            }
        }

        return $arrayListOuter;
    }

    /**
     * @param int | ProductAttributeType           $type
     *
     * @return DataList of ProductAttributeValues
     */
    public function possibleValuesForAttributeType($type)
    {
        if ($type instanceof ProductAttributeType) {
            $typeID = $type->ID;
        } elseif ($type = ProductAttributeType::get()->byID(intval($type))) {
            $typeID = $type->ID;
        } else {
            return;
        }
        $vals = ProductAttributeValue::get()
            ->where(
                "\"TypeID\" = {$typeID} AND \"ProductVariation\".\"ProductID\" = " . $this->getOwner()->ID . '  AND "ProductVariation"."AllowPurchase" = 1'
            )
            ->sort(
                [
                    'ProductAttributeValue.Sort' => 'ASC',
                ]
            )
            ->innerJoin(
                'ProductVariation_AttributeValues',
                '"ProductAttributeValue"."ID" = "ProductVariation_AttributeValues"."ProductAttributeValueID"'
            )
            ->innerJoin(
                ProductVariation::class,
                '"ProductVariation_AttributeValues"."ProductVariationID" = "ProductVariation"."ID"'
            );
        if ($this->variationFilter) {
            $vals = $vals->filter(['ProductVariation.ID' => $this->variationFilter]);
        }

        return $vals;
    }

    /**
     * action!
     * this action is for selecting product variations.
     *
     * @param HTTPRequest $request
     */
    public function selectvariation($request)
    {
        if (Director::is_ajax() || 1 === 1) {

            /**
             * ### @@@@ START REPLACEMENT @@@@ ###
             * WHY: automated upgrade
             * OLD: ->RenderWith( (ignore case)
             * NEW: ->RenderWith( (COMPLEX)
             * EXP: Check that the template location is still valid!
             * ### @@@@ STOP REPLACEMENT @@@@ ###
             */
            return $this->getOwner()->RenderWith('SelectVariationFromProductGroup');
        }
        $this->getOwner()->redirect($this->getOwner()->Link());

        return [];
    }

    /**
     * You can specificy one or MORE.
     *
     * @param HTTPRequest $request
     */
    public function filterforvariations($request)
    {
        $array = explode(',', $request->param('ID'));
        if (is_array($array) && count($array)) {
            $this->variationFilter = array_map(intval(...), $array);
        }

        return [];
    }

    /**
     * @return bool
     */
    public function HasFilterForVariations()
    {
        return $this->variationFilter && count($this->variationFilter);
    }
}
