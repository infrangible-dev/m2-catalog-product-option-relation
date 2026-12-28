<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Helper;

use Infrangible\CatalogProductOptionRelation\Model\Relation;
use Infrangible\CatalogProductOptionRelation\Model\ResourceModel\Relation\CollectionFactory;

/**
 * Loads the relations of products.
 */
class Data
{
    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(protected CollectionFactory $collectionFactory)
    {
    }

    /**
     * Returns the active relations of a product in a website.
     *
     * @param int $productId
     * @param int $websiteId
     *
     * @return Relation[]
     */
    public function getProductRelations(int $productId, int $websiteId): array
    {
        $collection = $this->collectionFactory->create();

        $collection->addProductFilter($productId);
        $collection->addWebsiteFilter($websiteId);
        $collection->addActiveFilter();

        /** @var Relation[] $relations */
        $relations = $collection->getItems();

        return $relations;
    }
}
