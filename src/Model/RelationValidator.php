<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model;

use FeWeDev\Base\Variables;
use Magento\Framework\Exception\LocalizedException;

/**
 * Checks relations before they are saved.
 */
class RelationValidator
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Both values have to be selected, and a value cannot depend on itself.
     *
     * @param Relation $relation
     *
     * @return void
     * @throws LocalizedException
     */
    public function validate(Relation $relation): void
    {
        $fieldNames = [
            'product_id',
            'source_product_option_id',
            'source_product_option_value_id',
            'target_product_option_id',
            'target_product_option_value_id'
        ];

        foreach ($fieldNames as $fieldName) {
            if ($this->variables->isEmpty($relation->getData($fieldName))) {
                throw new LocalizedException(__('Please select the product and an option with a value on both sides.'));
            }
        }

        $sourceValueId = $this->variables->intValue($relation->getData('source_product_option_value_id'));
        $targetValueId = $this->variables->intValue($relation->getData('target_product_option_value_id'));

        if ($sourceValueId === $targetValueId) {
            throw new LocalizedException(__('Please select two different values.'));
        }
    }
}
