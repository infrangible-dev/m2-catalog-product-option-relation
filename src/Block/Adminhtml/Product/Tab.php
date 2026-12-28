<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Block\Adminhtml\Product;

/**
 * The section with the relations on the page of a product.
 */
class Tab extends \Infrangible\BackendWidget\Block\Adminhtml\Product\Tab
{
    /**
     * Returns the URL of the list.
     *
     * @return string
     */
    public function getTabUrl(): string
    {
        return $this->getUrl('product_option_relation/tab', ['_current' => true]);
    }
}
