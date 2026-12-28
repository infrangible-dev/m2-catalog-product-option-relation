<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionRelation\Model\Relation;
use Infrangible\CatalogProductOptionRelation\Model\RelationConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the relations for the script.
 */
class RelationConfigTest extends TestCase
{
    /**
     * The target value depends on the source value; with "Prohibit", both depend on each other.
     *
     * @dataProvider getTypes
     *
     * @param string $type
     * @param array<int, array<int, array<int, array<int, int>>>> $expected
     *
     * @return void
     */
    #[DataProvider('getTypes')]
    public function testConfig(string $type, array $expected): void
    {
        $relation = $this->createRelation([
            'source_product_option_id'       => '1',
            'source_product_option_value_id' => '11',
            'target_product_option_id'       => '2',
            'target_product_option_value_id' => '22',
            'type'                           => $type
        ]);

        $this->assertSame($expected, (new RelationConfig(new Variables()))->getConfig([$relation]));
    }

    /**
     * Returns the types and the expected relations.
     *
     * @return array<string, array{string, array<int, array<int, array<int, array<int, int>>>>}>
     */
    public static function getTypes(): array
    {
        return [
            'allow'             => ['1', [2 => [22 => [1 => [11 => 1]]]]],
            'prohibit'          => ['2', [2 => [22 => [1 => [11 => 2]]], 1 => [11 => [2 => [22 => 2]]]]],
            'allow and hide'    => ['3', [2 => [22 => [1 => [11 => 3]]]]],
            'prohibit and hide' => ['4', [2 => [22 => [1 => [11 => 4]]]]]
        ];
    }

    /**
     * Incomplete relations of version 1 are ignored.
     *
     * @return void
     */
    public function testIncomplete(): void
    {
        $relation = $this->createRelation(['source_product_option_id' => '1', 'type' => '1']);

        $this->assertSame([], (new RelationConfig(new Variables()))->getConfig([$relation]));
    }

    /**
     * Creates a relation.
     *
     * @param array<string, string|null> $values
     *
     * @return Relation
     */
    private function createRelation(array $values): Relation
    {
        $relation = $this->createStub(Relation::class);
        $relation->method('getData')->willReturnCallback(
            static fn(string $fieldName): ?string => $values[$fieldName] ?? null
        );

        return $relation;
    }
}
