<?php
declare(strict_types = 1);

namespace Tests\Alu\AdventOfCode\Year2026\Day2;

use Alu\AdventOfCode\Year2026\Day2\Part2;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Alu\AdventOfCode\TestCase;

class Part2Test extends TestCase
{
    #[DataProvider('inputProvider')]
    public function testRun($input, $output)
    {
        /** @var Part2 $solution */
        $solution = $this->getMockForPart(Part2::class);
        $solution->setInput($input);

        $this->assertSame($output, $solution->run());
    }

    public static function inputProvider(): array
    {
        return [
            ['vrvbvg', 33],
            ['groovyyoyo', 55],
            ['roygbvroygbvroygbv', 103],
        ];
    }
}
