<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Block\Adminhtml\Relation\Tab;

use Infrangible\BackendWidget\Block\Form\Tab;
use Infrangible\CatalogProductOptionRelation\Traits\RelationFields;

/**
 * The form of a relation on the page of its product.
 */
class Form extends Tab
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

        $this->addRelationFields($fieldSet);
    }
}
