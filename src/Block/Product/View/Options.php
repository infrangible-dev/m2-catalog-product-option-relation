<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Block\Product\View;

use Exception;
use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionRelation\Helper\Data;
use Infrangible\CatalogProductOptionRelation\Model\RelationConfig;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;

/**
 * Starts the script for the relations on the product page.
 */
class Options extends Template
{
    /**
     * @param Template\Context $context
     * @param Registry $registryHelper
     * @param Json $json
     * @param Data $relationHelper
     * @param RelationConfig $relationConfig
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Registry $registryHelper,
        protected Json $json,
        protected Data $relationHelper,
        protected RelationConfig $relationConfig,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the relations of the current product as JSON, or an empty text without any.
     *
     * @return string
     */
    public function getJsonConfig(): string
    {
        $product = $this->registryHelper->registry('current_product');

        if (! $product instanceof Product) {
            return '';
        }

        try {
            $relations = $this->relationHelper->getProductRelations(
                $this->variables->intValue($product->getId()),
                $this->variables->intValue($this->_storeManager->getStore()->getWebsiteId())
            );

            $config = $this->relationConfig->getConfig($relations);

            return $config ? (string)$this->json->encode($config) : '';
        } catch (Exception $exception) {
            $this->_logger->error($exception);

            return '';
        }
    }
}
