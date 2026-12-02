<?php
declare(strict_types = 1);

namespace Alu\AdventOfCode\Year2026\Day2;

use Alu\AdventOfCode\Helpers\Solution;
use ArrayIterator;
use InfiniteIterator;

class Part1 extends Solution
{
    public function run(): int
    {
        $program = $this->getInput(true)
                |> str_split(...)
                |> (fn($x) => array_map(fn(string $char) => Color::from($char), $x));
        $waypoints = new InfiniteIterator(new ArrayIterator(Color::cases()));
        $waypoints->rewind();

        $distance = 0;
        foreach ($program as $instruction) {
            $waypoints->next();
            $distance += 1;
            while ($waypoints->current() !== $instruction) {
                $waypoints->next();
                $distance += 1;
            }
        }

        return $distance;
    }
}
