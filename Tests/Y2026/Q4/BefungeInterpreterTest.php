<?php

declare(strict_types=1);

namespace Y2026\Q4;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../Kata/Y2026/Q4/BefungeInterpreter.php';
use function Kata\Y2026\Q4\interpret;

class BefungeInterpreterTest extends TestCase
{
	public function testDescriptionExample() {
		$this->assertSame("123456789", interpret(">987v>.v\nv456<  :\n>321 ^ _@"));
	}
}
