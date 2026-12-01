<?php
declare(strict_types = 1);

namespace Tests\Alu\AdventOfCode\Year2026\Day1;

use Alu\AdventOfCode\Year2026\Day1\Part2;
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
            [<<<'EOD'
57
57
55
57
76
78
57
45
43
78
43
76
43
78
57
45
57
76
43
43
76

EOD, 193050],
        ];
    }
}
