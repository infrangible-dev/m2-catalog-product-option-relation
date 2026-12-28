<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Plugin\Catalog\Model\Product\Option;

use Exception;
use Infrangible\CatalogProductOptionRelation\Model\RelationCopier;
use Magento\Catalog\Api\Data\ProductInterface;

/**
 * Copies the relations when Magento copies the options of a product.
 */
class Repository
{
    /**
     * @param RelationCopier $relationCopier
     */
    public function __construct(protected RelationCopier $relationCopier)
    {
    }

    /**
     * Copies the relations after the options.
     *
     * @param \Magento\Catalog\Model\Product\Option\Repository $subject
     * @param mixed $result
     * @param ProductInterface $product
     * @param ProductInterface $duplicate
     *
     * @return mixed
     * @throws Exception
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterDuplicate(
        \Magento\Catalog\Model\Product\Option\Repository $subject,
        mixed $result,
        ProductInterface $product,
        ProductInterface $duplicate
    ): mixed {
        $this->relationCopier->copy($product, $duplicate);

        return $result;
    }
}
