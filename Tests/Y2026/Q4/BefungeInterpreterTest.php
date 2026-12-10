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

	public function testHelloWorld() {
		$code = implode("\n", [
			'>25*"!dlrow ,olleH":v',
			'                 v:,_@',
			'                 >  ^',
		]);

		$this->assertSame("Hello, world!\n", interpret($code));
	}

	public function testQuine() {
		$code = '01->1# +# :# 0# g# ,# :# 5# 8# *# 4# +# -# _@';

		$this->assertSame($code, interpret($code));
	}

	public function testFactorialOfFive() {
		$code = implode("\n", [
			'5>:1-:v v *_$.@',
			' ^    _$>\:^',
		]);

		$this->assertSame("120", interpret($code));
	}

	public function testFactorialOfEight() {
		$code = implode("\n", [
			'8>:1-:v v *_$.@',
			' ^    _$>\:^',
		]);

		$this->assertSame("40320", interpret($code));
	}

	public function testWrapLeftEdge() {
		// "<" at the start sends the pointer left, so it wraps to the right edge
		$this->assertSame("7", interpret('<  @.7'));
	}

	public function testWrapRightEdge() {
		$code = implode("\n", [
			'     v',
			'5.@  >',
		]);

		$this->assertSame("5", interpret($code));
	}

	public function testWrapTopEdge() {
		$code = implode("\n", [
			'>^',
			' @',
			' .',
			' 5',
		]);

		$this->assertSame("5", interpret($code));
	}

	public function testWrapBottomEdge() {
		$code = implode("\n", [
			'v5',
			' .',
			' @',
			'>v',
		]);

		$this->assertSame("5", interpret($code));
	}
}
