<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Controller\Adminhtml\Index;

use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\CatalogProductOptionRelation\Model\Relation as RelationModel;
use Infrangible\CatalogProductOptionRelation\Model\RelationValidator;
use Infrangible\CatalogProductOptionRelation\Traits\Relation;
use Infrangible\Core\Helper\Instances;
use Infrangible\Core\Helper\Registry;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Psr\Log\LoggerInterface;

/**
 * Saves a relation.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Relation;

    /**
     * @param Registry $registryHelper
     * @param Instances $instanceHelper
     * @param Context $context
     * @param LoggerInterface $logging
     * @param Session $session
     * @param RelationValidator $relationValidator
     */
    public function __construct(
        Registry $registryHelper,
        Instances $instanceHelper,
        Context $context,
        LoggerInterface $logging,
        Session $session,
        protected RelationValidator $relationValidator
    ) {
        parent::__construct($registryHelper, $instanceHelper, $context, $logging, $session);
    }

    /**
     * Checks the values; an exception is shown as message above the form.
     *
     * @param AbstractModel $object
     *
     * @return void
     * @throws LocalizedException
     */
    protected function beforeSave(AbstractModel $object): void
    {
        parent::beforeSave($object);

        if ($object instanceof RelationModel) {
            $this->relationValidator->validate($object);
        }
    }
}
