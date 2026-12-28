<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model\ResourceModel\Relation;

use Infrangible\CatalogProductOptionRelation\Model\Relation;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Magento\Store\Model\Store;

/**
 * A list of relations.
 */
class Collection extends AbstractCollection
{
    /**
     * Sets the model and the resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Relation::class, \Infrangible\CatalogProductOptionRelation\Model\ResourceModel\Relation::class);
    }

    /**
     * Only returns the relations of a product.
     *
     * @param int $productId
     *
     * @return void
     */
    public function addProductFilter(int $productId): void
    {
        $this->addFieldToFilter('product_id', ['eq' => $productId]);
    }

    /**
     * Only returns the relations of a website and the ones of all websites.
     *
     * @param int $websiteId
     *
     * @return void
     */
    public function addWebsiteFilter(int $websiteId): void
    {
        $this->addFieldToFilter('website_id', ['in' => [Store::DEFAULT_STORE_ID, $websiteId]]);
    }

    /**
     * Only returns active relations.
     *
     * @return void
     */
    public function addActiveFilter(): void
    {
        $this->addFieldToFilter('active', ['eq' => 1]);
    }
}
