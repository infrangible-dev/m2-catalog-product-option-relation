<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionRelation\Test\Unit\Model;

use Infrangible\CatalogProductOptionRelation\Model\SelectionValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the check of selected values: value 22 of option 2 depends on the values 11 and 12 of option 1.
 */
class SelectionValidatorTest extends TestCase
{
    /**
     * The result is the same as on the product page.
     *
     * @dataProvider getSelections
     *
     * @param array<int, int> $types
     * @param list<int> $source
     * @param bool $isMultiple
     * @param bool $isAllowed
     *
     * @return void
     */
    #[DataProvider('getSelections')]
    public function testSelection(array $types, array $source, bool $isMultiple, bool $isAllowed): void
    {
        $validator = new SelectionValidator();
        $config = [2 => [22 => [1 => $types]]];
        $multipleOptionIds = $isMultiple ? [1] : [];

        $this->assertSame(
            $isAllowed ? null : ['optionId' => 2, 'valueId' => 22],
            $validator->getForbiddenValue($config, [1 => $source, 2 => [21, 22]], $multipleOptionIds)
        );
        $this->assertNull($validator->getForbiddenValue($config, [1 => $source, 2 => [21]], $multipleOptionIds));
    }

    /**
     * Returns the types of the relations, the selected values, whether several ones are possible and the result.
     *
     * @return array<string, array{array<int, int>, list<int>, bool, bool}>
     */
    public static function getSelections(): array
    {
        return [
            'allow, selected'               => [[11 => 1], [11], false, true],
            'allow, other value'            => [[11 => 1], [13], false, false],
            'allow, nothing selected'       => [[11 => 1], [], false, false],
            'allow and hide, selected'      => [[11 => 3], [11], false, true],
            'allow and hide, other value'   => [[11 => 3], [13], false, false],
            'one of two, single choice'     => [[11 => 1, 12 => 1], [12], false, true],
            'one of two, multiple choice'   => [[11 => 1, 12 => 1], [12], true, false],
            'both, multiple choice'         => [[11 => 1, 12 => 3], [11, 12], true, true],
            'prohibit, selected'            => [[11 => 2], [11], false, false],
            'prohibit, other value'         => [[11 => 2], [13], false, true],
            'prohibit, nothing selected'    => [[11 => 2], [], true, true],
            'prohibit and hide, selected'   => [[11 => 4], [11, 13], true, false],
            'allowed and prohibited values' => [[11 => 1, 12 => 2], [11, 12], true, false]
        ];
    }

    /**
     * If a value depends on several options, all of them have to match.
     *
     * @return void
     */
    public function testSeveralOptions(): void
    {
        $validator = new SelectionValidator();
        $config = [3 => [33 => [1 => [11 => 1], 2 => [22 => 1]]]];

        $this->assertNotNull($validator->getForbiddenValue($config, [1 => [11], 2 => [21], 3 => [33]], []));
        $this->assertNull($validator->getForbiddenValue($config, [1 => [11], 2 => [22], 3 => [33]], []));
    }
}
