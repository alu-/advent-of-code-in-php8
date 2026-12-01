<?php
declare(strict_types = 1);

namespace Alu\AdventOfCode\Year2026\Day1;

use Alu\AdventOfCode\Helpers\Solution;

class Part2 extends Solution
{
    public function run(): int
    {
        $values = array_map('intval', $this->getInputLines(true));
        $counts = array_count_values($values);
        asort($counts);
        $leastOccurring = array_slice($counts, 0, 3, true);

        return array_product(array_keys($leastOccurring));
    }
}
