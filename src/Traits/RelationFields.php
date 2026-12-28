<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Traits;

use Infrangible\BackendWidget\Block\Form;
use Infrangible\CatalogProductOptionRelation\Model\Config\Source\Type;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * The fields that both forms of a relation have.
 *
 * @mixin Form
 */
trait RelationFields
{
    /**
     * Adds the options, the values and the settings of the relation.
     *
     * @param Fieldset $fieldSet
     *
     * @return void
     */
    protected function addRelationFields(Fieldset $fieldSet): void
    {
        $this->addProductOptionFieldWithTypeValues(
            $fieldSet,
            'product_id',
            'source_product_option_id',
            (string)__('Source Product Option'),
            ['source_product_option_value_id']
        );
        $this->addProductOptionTypeValueField(
            $fieldSet,
            'source_product_option_id',
            'source_product_option_value_id',
            (string)__('Source Product Option Value')
        );
        $this->addProductOptionFieldWithTypeValues(
            $fieldSet,
            'product_id',
            'target_product_option_id',
            (string)__('Target Product Option'),
            ['target_product_option_value_id']
        );
        $this->addProductOptionTypeValueField(
            $fieldSet,
            'target_product_option_id',
            'target_product_option_value_id',
            (string)__('Target Product Option Value')
        );
        $this->addOptionsClassField($fieldSet, 'type', (string)__('Type'), Type::class, Type::ALLOW);
        $this->addWebsiteSelectField($fieldSet, 'website_id');
        $this->addYesNoWithDefaultField($fieldSet, 'active', (string)__('Active'), 1);
    }
}
