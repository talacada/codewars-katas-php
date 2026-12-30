<?php

declare(strict_types=1);

namespace Y2026\Q4;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../Kata/Y2026/Q4/FactorialTail.php';
use function Kata\Y2026\Q4\zeroes;

class FactorialTailTest extends TestCase
{
	public function testThatSomethingShouldHappen() {
		$this->assertSame(2, zeroes(10, 10));
		$this->assertSame(3, zeroes(16, 16));
	}
}
