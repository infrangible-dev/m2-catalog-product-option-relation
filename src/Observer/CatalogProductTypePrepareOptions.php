<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionRelation\Helper\Data;
use Infrangible\CatalogProductOptionRelation\Model\RelationConfig;
use Infrangible\CatalogProductOptionRelation\Model\SelectionValidator;
use Magento\Catalog\Api\Data\ProductCustomOptionInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Rejects combinations of option values that the relations do not allow when a product is added to a cart.
 */
class CatalogProductTypePrepareOptions implements ObserverInterface
{
    /**
     * @param Data $relationHelper
     * @param RelationConfig $relationConfig
     * @param SelectionValidator $selectionValidator
     * @param StoreManagerInterface $storeManager
     * @param Variables $variables
     */
    public function __construct(
        protected Data $relationHelper,
        protected RelationConfig $relationConfig,
        protected SelectionValidator $selectionValidator,
        protected StoreManagerInterface $storeManager,
        protected Variables $variables
    ) {
    }

    /**
     * Checks the options that Magento prepared for the cart.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function execute(Observer $observer): void
    {
        $product = $observer->getData('product');
        $transport = $observer->getData('transport');
        $values = is_object($transport) ? $transport->options ?? null : null;

        if (! $product instanceof Product || ! is_array($values) || ! $values) {
            return;
        }

        $config = $this->relationConfig->getConfig(
            $this->relationHelper->getProductRelations(
                $this->variables->intValue($product->getId()),
                $this->variables->intValue($this->storeManager->getStore($product->getStoreId())->getWebsiteId())
            )
        );

        if (! $config) {
            return;
        }

        $selection = [];
        $multipleOptionIds = [];

        foreach ($product->getOptions() ?? [] as $option) {
            $optionId = $this->variables->intValue($option->getOptionId());
            $isMultiple = in_array(
                $option->getType(),
                [
                    ProductCustomOptionInterface::OPTION_TYPE_CHECKBOX,
                    ProductCustomOptionInterface::OPTION_TYPE_MULTIPLE
                ],
                true
            );

            if ($isMultiple) {
                $multipleOptionIds[] = $optionId;
            }

            $selection[ $optionId ] = $this->getValueIds($values[ $optionId ] ?? null);
        }

        $forbidden = $this->selectionValidator->getForbiddenValue($config, $selection, $multipleOptionIds);

        if ($forbidden) {
            $option = $product->getOptionById($forbidden[ 'optionId' ]);

            throw new LocalizedException(
                __(
                    '%1: The value %2 is not available with the other selected options.',
                    $option?->getTitle(),
                    $option?->getValueById($forbidden[ 'valueId' ])?->getTitle()
                )
            );
        }
    }

    /**
     * Returns the IDs of the selected values; Magento separates several ones with commas.
     *
     * @param mixed $value
     *
     * @return array
     * @phpstan-return list<int>
     */
    private function getValueIds(mixed $value): array
    {
        $valueIds = [];

        foreach (is_scalar($value) ? explode(',', (string)$value) : [] as $valueId) {
            if (ctype_digit($valueId)) {
                $valueIds[] = $this->variables->intValue($valueId);
            }
        }

        return $valueIds;
    }
}
