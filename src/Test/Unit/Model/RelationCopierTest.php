<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Test\Unit\Model;

use Exception;
use Infrangible\CatalogProductOptionRelation\Model\RelationCopier;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use Magento\Framework\EntityManager\EntityMetadataInterface;
use Magento\Framework\EntityManager\MetadataPool;
use PHPUnit\Framework\TestCase;

/**
 * Tests copying relations to the duplicate of a product.
 */
class RelationCopierTest extends TestCase
{
    private const RELATION = [
        'id'                             => '7',
        'product_id'                     => '5',
        'source_product_option_id'       => '1',
        'source_product_option_value_id' => '11',
        'target_product_option_id'       => '2',
        'target_product_option_value_id' => '22',
        'type'                           => '3',
        'created_at'                     => '2026-01-01 00:00:00',
        'updated_at'                     => '2026-01-01 00:00:00'
    ];

    private const VALUES = [
        ['option_id' => '1', 'option_type_id' => '11'],
        ['option_id' => '2', 'option_type_id' => '22']
    ];

    /**
     * The copy has the options and values of the duplicate.
     *
     * @return void
     * @throws Exception
     */
    public function testCopy(): void
    {
        $inserted = $this->copy([
            ['option_id' => '8', 'option_type_id' => '88'],
            ['option_id' => '9', 'option_type_id' => '99']
        ]);

        $this->assertSame(
            [
                [
                    'product_id'                     => '6',
                    'source_product_option_id'       => '8',
                    'source_product_option_value_id' => '88',
                    'target_product_option_id'       => '9',
                    'target_product_option_value_id' => '99',
                    'type'                           => '3'
                ]
            ],
            $inserted
        );
    }

    /**
     * Nothing is copied if the duplicate has other options.
     *
     * @return void
     * @throws Exception
     */
    public function testOtherOptions(): void
    {
        $this->assertSame([], $this->copy([]));
    }

    /**
     * Copies one relation, and returns the new rows.
     *
     * @param array<int, array<string, string>> $newValues
     *
     * @return array<int, mixed>
     * @throws Exception
     */
    private function copy(array $newValues): array
    {
        $inserted = [];

        $select = $this->createStub(Select::class);
        $select->method('from')->willReturnSelf();
        $select->method('join')->willReturnSelf();
        $select->method('where')->willReturnSelf();
        $select->method('order')->willReturnSelf();

        $connection = $this->createStub(AdapterInterface::class);
        $connection->method('select')->willReturn($select);
        $connection->method('fetchAll')->willReturnOnConsecutiveCalls([self::RELATION], self::VALUES, $newValues);
        $connection->method('insert')->willReturnCallback(
            static function (string $tableName, array $row) use (&$inserted): int {
                $inserted[] = $row;

                return 1;
            }
        );

        $resourceConnection = $this->createStub(ResourceConnection::class);
        $resourceConnection->method('getConnection')->willReturn($connection);
        $resourceConnection->method('getTableName')->willReturnArgument(0);

        $metadata = $this->createStub(EntityMetadataInterface::class);
        $metadata->method('getLinkField')->willReturn('entity_id');

        $metadataPool = $this->createStub(MetadataPool::class);
        $metadataPool->method('getMetadata')->willReturn($metadata);

        $product = $this->createStub(Product::class);
        $duplicate = $this->createStub(Product::class);
        $duplicate->method('getId')->willReturn('6');

        (new RelationCopier($resourceConnection, $metadataPool))->copy($product, $duplicate);

        return $inserted;
    }
}
