<?php

declare(strict_types=1);

namespace Y2026\Q4;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../Kata/Y2026/Q4/GettingAlongWithIntegerPartitions.php';
use function Kata\Y2026\Q4\part;

class GettingAlongWithIntegerPartitionsTest extends TestCase
{
    private function revTest(string $actual, string $expected): void
    {
        $this->assertSame($expected, $actual);
    }
    public function testPartBasics(): void
    {
        $this->revTest(part(20), "Range: 1457 Average: 268.11 Median: 152.00");
        $this->revTest(part(10), "Range: 35 Average: 15.00 Median: 14.00");
        $this->revTest(part(7), "Range: 11 Average: 6.09 Median: 6.00");
        $this->revTest(part(1), "Range: 0 Average: 1.00 Median: 1.00");
        $this->revTest(part(3), "Range: 2 Average: 2.00 Median: 2.00");
        $this->revTest(part(4), "Range: 3 Average: 2.50 Median: 2.50");
        $this->revTest(part(5), "Range: 5 Average: 3.50 Median: 3.50");
        $this->revTest(part(6), "Range: 8 Average: 4.75 Median: 4.50");
    }
}
