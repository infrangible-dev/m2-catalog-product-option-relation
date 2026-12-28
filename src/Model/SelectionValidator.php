<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model;

use Infrangible\CatalogProductOptionRelation\Model\Config\Source\Type;

/**
 * Checks selected option values with the same rules as the script of the product page.
 */
class SelectionValidator
{
    /**
     * Returns the first selected value that the relations do not allow, or null if all of them are allowed.
     *
     * @param array $config the relations as returned by RelationConfig
     * @param array $selection the IDs of the selected values by option
     * @param array $multipleOptionIds the IDs of the options with several values
     *
     * @return array|null
     * @phpstan-param array<int, array<int, array<int, array<int, int>>>> $config
     * @phpstan-param array<int, list<int>> $selection
     * @phpstan-param list<int> $multipleOptionIds
     * @phpstan-return array{optionId: int, valueId: int}|null
     */
    public function getForbiddenValue(array $config, array $selection, array $multipleOptionIds): ?array
    {
        foreach ($selection as $optionId => $valueIds) {
            foreach ($valueIds as $valueId) {
                foreach ($config[ $optionId ][ $valueId ] ?? [] as $sourceOptionId => $types) {
                    $isMultiple = in_array($sourceOptionId, $multipleOptionIds, true);

                    if ($this->isViolated($types, $selection[ $sourceOptionId ] ?? [], $isMultiple)) {
                        return ['optionId' => $optionId, 'valueId' => $valueId];
                    }
                }
            }
        }

        return null;
    }

    /**
     * Checks the relations of a value to the values of one other option.
     *
     * @param array $types the types of the relations by value
     * @param array $selected the IDs of the selected values
     * @param bool $isMultiple
     *
     * @return bool
     * @phpstan-param array<int, int> $types
     * @phpstan-param list<int> $selected
     */
    private function isViolated(array $types, array $selected, bool $isMultiple): bool
    {
        $allowed = 0;
        $missing = 0;

        foreach ($types as $valueId => $type) {
            $isSelected = in_array($valueId, $selected, true);

            if ($isSelected && ($type === Type::PROHIBIT || $type === Type::PROHIBIT_HIDE)) {
                return true;
            }

            if ($type === Type::ALLOW || $type === Type::ALLOW_HIDE) {
                $allowed++;
                $missing += $isSelected ? 0 : 1;
            }
        }

        // only one value of a single choice can be selected, so each of them is enough
        return $isMultiple ? $missing > 0 : $allowed > 0 && $missing === $allowed;
    }
}
