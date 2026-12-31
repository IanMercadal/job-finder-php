<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    #[DataProvider('texts')]
    public function testCleanText(mixed $value, string $expected): void
    {
        $this->assertSame($expected, clean_text($value));
    }

    public static function texts(): array
    {
        return [
            'text' => ["Iñaki O'Neil", "Iñaki O'Neil"],
            'list' => [['a'], ''],
            'nothing' => [null, ''],
            'broken characters' => ["\xBF' OR 1=1", ''],
            'null byte' => ["a\0b", ''],
        ];
    }

    public function testEscapedTextCannotLeaveAnAttribute(): void
    {
        $this->assertSame('&quot; onclick=&#039;x&#039; &lt;b&gt;', e('" onclick=\'x\' <b>'));
    }

    public function testLikeSearchesTheSymbolsAsTheyAre(): void
    {
        $this->assertSame('%50\\%\\_\\\\%', like('50%_\\'));
    }
}
