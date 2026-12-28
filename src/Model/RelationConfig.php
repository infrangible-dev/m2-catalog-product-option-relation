<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionRelation\Model\Config\Source\Type;

/**
 * Prepares the relations for the script of the product page.
 */
class RelationConfig
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Returns the types by restricted option and value, and by the option and value they depend on.
     *
     * @param Relation[] $relations
     *
     * @return array
     * @phpstan-return array<int, array<int, array<int, array<int, int>>>>
     */
    public function getConfig(array $relations): array
    {
        $config = [];

        foreach ($relations as $relation) {
            $sourceOptionId = $this->getId($relation, 'source_product_option_id');
            $sourceValueId = $this->getId($relation, 'source_product_option_value_id');
            $targetOptionId = $this->getId($relation, 'target_product_option_id');
            $targetValueId = $this->getId($relation, 'target_product_option_value_id');

            if (! $sourceOptionId || ! $sourceValueId || ! $targetOptionId || ! $targetValueId) {
                continue;
            }

            $type = $this->getId($relation, 'type');

            $config[$targetOptionId][$targetValueId][$sourceOptionId][$sourceValueId] = $type;

            // without hiding, both values exclude each other
            if ($type === Type::PROHIBIT) {
                $config[$sourceOptionId][$sourceValueId][$targetOptionId][$targetValueId] ??= $type;
            }
        }

        return $config;
    }

    /**
     * Returns a number of a relation, or 0 without one.
     *
     * @param Relation $relation
     * @param string $fieldName
     *
     * @return int
     */
    private function getId(Relation $relation, string $fieldName): int
    {
        return $this->variables->intValue($relation->getData($fieldName) ?? 0);
    }
}
