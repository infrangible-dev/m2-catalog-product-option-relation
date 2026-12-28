<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Resource model of the relations.
 */
class Relation extends AbstractDb
{
    /**
     * Sets the table.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('catalog_product_option_relation', 'id');
    }
}
