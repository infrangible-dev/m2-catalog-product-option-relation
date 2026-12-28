<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionRelation\Helper\Data;
use Infrangible\CatalogProductOptionRelation\Model\RelationConfig;
use Infrangible\CatalogProductOptionRelation\Model\SelectionValidator;
use Infrangible\CatalogProductOptionRelation\Observer\CatalogProductTypePrepareOptions;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\Event\Observer;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;

/**
 * Tests the check in the cart: value 22 of option 2 needs the values 11 and 12 of the checkboxes of option 1.
 */
class CatalogProductTypePrepareOptionsTest extends TestCase
{
    /**
     * Several values are separated with commas, and options without a value are missing.
     *
     * @dataProvider getValues
     *
     * @param array<int, string> $values
     * @param bool $isAllowed
     *
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    #[DataProvider('getValues')]
    public function testCart(array $values, bool $isAllowed): void
    {
        $relationConfig = $this->createStub(RelationConfig::class);
        $relationConfig->method('getConfig')->willReturn([2 => [22 => [1 => [11 => 1, 12 => 1]]]]);

        $store = $this->createStub(Store::class);
        $store->method('getWebsiteId')->willReturn('1');
        $storeManager = $this->createStub(StoreManagerInterface::class);
        $storeManager->method('getStore')->willReturn($store);

        $product = $this->createStub(Product::class);
        $product->method('getId')->willReturn('1');
        $product->method('getOptions')->willReturn(
            [$this->createOption('1', 'checkbox'), $this->createOption('2', 'drop_down')]
        );

        $transport = new stdClass();
        $transport->options = $values;

        $observer = new CatalogProductTypePrepareOptions(
            $this->createStub(Data::class),
            $relationConfig,
            new SelectionValidator(),
            $storeManager,
            new Variables()
        );

        if ($isAllowed) {
            $this->expectNotToPerformAssertions();
        } else {
            $this->expectException(LocalizedException::class);
        }

        $observer->execute(new Observer(['product' => $product, 'transport' => $transport]));
    }

    /**
     * Returns the values that Magento prepared for the cart, and whether they are allowed.
     *
     * @return array<string, array{array<int, string>, bool}>
     */
    public static function getValues(): array
    {
        return [
            'both values'     => [[1 => '11,12', 2 => '22'], true],
            'one value'       => [[1 => '11', 2 => '22'], false],
            'missing option'  => [[2 => '22'], false],
            'other value'     => [[1 => '11', 2 => '21'], true],
            'without options' => [[], true]
        ];
    }

    /**
     * Creates an option.
     *
     * @param string $optionId
     * @param string $type
     *
     * @return Option
     */
    private function createOption(string $optionId, string $type): Option
    {
        $option = $this->createStub(Option::class);
        $option->method('getOptionId')->willReturn($optionId);
        $option->method('getType')->willReturn($type);

        return $option;
    }
}
