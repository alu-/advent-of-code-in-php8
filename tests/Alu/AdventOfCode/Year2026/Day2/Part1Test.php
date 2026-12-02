<?php
declare(strict_types = 1);

namespace Tests\Alu\AdventOfCode\Year2026\Day2;

use Alu\AdventOfCode\Year2026\Day2\Part1;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Alu\AdventOfCode\TestCase;

class Part1Test extends TestCase
{
    #[DataProvider('inputProvider')]
    public function testRun($input, $output)
    {
        /** @var Part1 $solution */
        $solution = $this->getMockForPart(Part1::class);
        $solution->setInput($input);

        $this->assertSame($output, $solution->run());
    }

    public static function inputProvider(): array
    {
        return [
            ['obbvb', 16],
            ['roygbv', 11],
            ['vbgyor', 30],
            ['vvvvvv', 35],
        ];
    }
}
