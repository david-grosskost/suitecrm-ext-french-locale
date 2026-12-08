<?php

declare(strict_types=1);

namespace SuiteCrmExt\FrenchLocale\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class LanguageFileTest extends TestCase
{
    private const FILE = __DIR__ . '/../legacy/Extension/application/Ext/Language/fr_FR.french-locale.php';

    public function testMergesEveryListItSetsInsteadOfReplacingIt(): void
    {
        [$lists, $exempt] = self::load();

        $missing = array_values(array_diff(array_keys(array_filter($lists, 'is_array')), $exempt));

        self::assertSame([], $missing, 'ces listes perdraient les choix non traduits ici');
    }

    public function testKeepsTheExemptionsSetBefore(): void
    {
        [, $exempt] = self::load(['from_another_file']);

        self::assertContains('from_another_file', $exempt);
    }

    public function testLoadsWithoutTheExemptions(): void
    {
        // return_application_language() includes the file without $exemptDropdowns.
        $app_list_strings = [];
        $app_strings = [];
        include self::FILE;

        self::assertNotEmpty($app_strings);
    }

    /**
     * Includes the file as SuiteCRM does (_mergeCustomAppListStrings).
     *
     * @param list<string> $exemptDropdowns
     *
     * @return array{0: array<mixed>, 1: list<string>}
     */
    private static function load(array $exemptDropdowns = []): array
    {
        $app_list_strings = [];
        $app_strings = [];
        include self::FILE;

        return [$app_list_strings, $exemptDropdowns];
    }
}
