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
use Infrangible\CatalogProductOptionRelation\Model\RelationValidator;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks before relations are saved.
 */
class RelationValidatorTest extends TestCase
{
    private const VALUES = [
        'product_id'                     => '5',
        'source_product_option_id'       => '1',
        'source_product_option_value_id' => '11',
        'target_product_option_id'       => '2',
        'target_product_option_value_id' => '22'
    ];

    /**
     * Complete relations can be saved.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValid(): void
    {
        $this->expectNotToPerformAssertions();

        (new RelationValidator(new Variables()))->validate($this->createRelation(self::VALUES));
    }

    /**
     * Other relations are rejected with a message.
     *
     * @dataProvider getInvalidValues
     *
     * @param array<string, string|null> $changes
     * @param string $message
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidValues')]
    public function testInvalid(array $changes, string $message): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage($message);

        (new RelationValidator(new Variables()))->validate($this->createRelation($changes + self::VALUES));
    }

    /**
     * Returns changed values and the expected messages.
     *
     * @return array<string, array{array<string, string|null>, string}>
     */
    public static function getInvalidValues(): array
    {
        return [
            'no product'      => [['product_id' => null], 'Please select the product'],
            'no source value' => [['source_product_option_value_id' => ''], 'Please select the product'],
            'no target'       => [['target_product_option_id' => null], 'Please select the product'],
            'same value'      => [['target_product_option_value_id' => '11'], 'Please select two different values.']
        ];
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
