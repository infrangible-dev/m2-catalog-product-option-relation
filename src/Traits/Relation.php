<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Traits;

/**
 * Settings of the list and the form of the relations for their controllers.
 */
trait Relation
{
    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_CatalogProductOptionRelation';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'infrangible_catalogproductoptionrelation';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'infrangible_catalogproductoptionrelation_manage';
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'Relation';
    }

    /**
     * Returns the field with the ID.
     *
     * @return string
     */
    protected function getObjectField(): string
    {
        return 'id';
    }

    /**
     * Returns the title of the pages.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return (string)__('Product Option Relation');
    }

    /**
     * Relations can be added.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return true;
    }

    /**
     * Relations can be edited.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return true;
    }

    /**
     * There is no page that only shows a relation.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Relations can be deleted.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return true;
    }

    /**
     * Several relations can be deleted at once.
     *
     * @return bool
     */
    protected function allowMassDelete(): bool
    {
        return true;
    }

    /**
     * Returns the message for unknown IDs.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return (string)__('Unable to find the relation with id: %d!');
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return (string)__('The relation has been created.');
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return (string)__('The relation has been saved.');
    }

    /**
     * Returns the message after deleting.
     *
     * @return string
     */
    protected function getObjectDeletedMessage(): string
    {
        return (string)__('The relation has been deleted.');
    }

    /**
     * Returns the message after deleting several relations.
     *
     * @return string
     */
    protected function getObjectsDeletedMessage(): string
    {
        return (string)__('The relations have been deleted.');
    }
}
