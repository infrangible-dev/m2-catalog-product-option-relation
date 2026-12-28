<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Block\Adminhtml\Relation;

use Infrangible\CatalogProductOptionRelation\Traits\RelationFields;

/**
 * The form of a relation.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    use RelationFields;

    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addProductNameFieldWithProductOptions(
            $fieldSet,
            'product_id',
            (string)__('Product'),
            ['source_product_option_id', 'target_product_option_id'],
            true,
            true
        );
        $this->addRelationFields($fieldSet);
    }
}
