<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Controller\Adminhtml\Tab;

use Infrangible\CatalogProductOptionRelation\Traits\Relation;
use Infrangible\CatalogProductOptionRelation\Traits\RelationTab;

/**
 * Shows the list of relations on the page of their product.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Tab\Index
{
    use Relation;
    use RelationTab;
}
