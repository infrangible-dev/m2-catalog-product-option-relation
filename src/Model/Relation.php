<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model;

use Magento\Catalog\Model\Product;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

/**
 * A relation between two values of the options of a product.
 */
class Relation extends AbstractModel implements IdentityInterface
{
    /**
     * Sets the resource model.
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Relation::class);
    }

    /**
     * Returns the cache tags of the product pages that have to be updated after changes.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        $identities = [];

        foreach ([$this->getData('product_id'), $this->getOrigData('product_id')] as $productId) {
            if (is_scalar($productId) && $productId) {
                $identities[] = sprintf('%s_%s', Product::CACHE_TAG, $productId);
            }
        }

        return array_values(array_unique($identities));
    }
}
