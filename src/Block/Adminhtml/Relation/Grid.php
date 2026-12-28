<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Block\Adminhtml\Relation;

use Exception;
use Infrangible\CatalogProductOptionRelation\Model\Config\Source\Type;
use Magento\Framework\Data\Collection\AbstractDb;

/**
 * The list of relations.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * All relations are shown.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- hook
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addProductNameColumn('product_id', (string)__('Product'));
        $this->addProductOptionColumn('source_product_option_id', (string)__('Source Product Option'));
        $this->addProductOptionValueColumn(
            'source_product_option_value_id',
            (string)__('Source Product Option Value')
        );
        $this->addProductOptionColumn('target_product_option_id', (string)__('Target Product Option'));
        $this->addProductOptionValueColumn(
            'target_product_option_value_id',
            (string)__('Target Product Option Value')
        );
        $this->addOptionsClassColumn('type', (string)__('Type'), Type::class);
        $this->addWebsiteNameColumn('website_id');
        $this->addYesNoColumn('active', (string)__('Active'));
    }

    /**
     * All columns are visible.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
