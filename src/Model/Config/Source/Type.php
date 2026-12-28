<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Phrase;

/**
 * The types of relations.
 */
class Type implements OptionSourceInterface
{
    public const ALLOW = 1;
    public const PROHIBIT = 2;
    public const ALLOW_HIDE = 3;
    public const PROHIBIT_HIDE = 4;

    /**
     * Returns the types for form fields.
     *
     * @return array
     * @phpstan-return array<int, array{value: int, label: Phrase}>
     */
    public function toOptionArray(): array
    {
        $options = [];

        foreach ($this->toOptions() as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Returns the labels of the types.
     *
     * @return array
     * @phpstan-return array<int, Phrase>
     */
    public function toOptions(): array
    {
        return [
            self::ALLOW         => __('Allow'),
            self::ALLOW_HIDE    => __('Allow & Hide'),
            self::PROHIBIT      => __('Prohibit'),
            self::PROHIBIT_HIDE => __('Prohibit & Hide')
        ];
    }
}
