<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model;

use Exception;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\EntityManager\MetadataPool;

/**
 * Copies the relations of a product to its duplicate, whose options and values have new IDs.
 */
class RelationCopier
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param MetadataPool $metadataPool
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected MetadataPool $metadataPool
    ) {
    }

    /**
     * Copies all relations whose options and values were copied as well.
     *
     * @param ProductInterface $product
     * @param ProductInterface $duplicate
     *
     * @return void
     * @throws Exception
     */
    public function copy(ProductInterface $product, ProductInterface $duplicate): void
    {
        $connection = $this->resourceConnection->getConnection();
        $tableName = $this->resourceConnection->getTableName('catalog_product_option_relation');

        $relations = $connection->fetchAll(
            $connection->select()->from($tableName)->where('product_id = ?', $product->getId())
        );

        if (! $relations) {
            return;
        }

        $optionIds = $this->mapIds($this->getValueIds($product), $this->getValueIds($duplicate));

        foreach ($relations as $relation) {
            unset($relation['id'], $relation['created_at'], $relation['updated_at']);

            $relation['product_id'] = $duplicate->getId();

            foreach (['source', 'target'] as $side) {
                $valueId = (string)$relation[$side . '_product_option_value_id'];

                if (! isset($optionIds[$valueId])) {
                    continue 2;
                }

                [
                    $relation[$side . '_product_option_id'],
                    $relation[$side . '_product_option_value_id']
                ] = $optionIds[$valueId];
            }

            $connection->insert($tableName, $relation);
        }
    }

    /**
     * Returns the IDs of the options and their values in the order in which Magento copies them.
     *
     * @param ProductInterface $product
     *
     * @return array
     * @phpstan-return array<int, array{string, string}>
     * @throws Exception
     */
    private function getValueIds(ProductInterface $product): array
    {
        $connection = $this->resourceConnection->getConnection();
        $linkField = $this->metadataPool->getMetadata(ProductInterface::class)->getLinkField();
        $linkId = $product instanceof Product ? $product->getData($linkField) : null;

        $select = $connection->select()
            ->from(['o' => $this->resourceConnection->getTableName('catalog_product_option')], ['option_id'])
            ->join(
                ['v' => $this->resourceConnection->getTableName('catalog_product_option_type_value')],
                'v.option_id = o.option_id',
                ['option_type_id']
            )
            ->where('o.product_id = ?', is_scalar($linkId) ? (int)$linkId : $product->getId())
            ->order(['o.option_id', 'v.option_type_id']);

        return array_map(
            static fn(array $row): array => [(string)$row['option_id'], (string)$row['option_type_id']],
            $connection->fetchAll($select)
        );
    }

    /**
     * Returns the new option and value by the ID of the old value, or nothing if the options are not the same.
     *
     * @param array $valueIds
     * @param array $newValueIds
     *
     * @phpstan-param array<int, array{string, string}> $valueIds
     * @phpstan-param array<int, array{string, string}> $newValueIds
     *
     * @return array
     * @phpstan-return array<int|string, array{string, string}>
     */
    private function mapIds(array $valueIds, array $newValueIds): array
    {
        return count($valueIds) === count($newValueIds) ?
            array_combine(array_column($valueIds, 1), $newValueIds) : [];
    }
}
