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

	public function testStringModePushesAsciiCode() {
		$this->assertSame("AB", interpret('"A","B",@'));
	}

	public function testStringModeDigitsAreCharacters() {
		// "6" = 54, "5" = 53; the last pushed value is printed first
		$this->assertSame("5354", interpret('"65"..@'));
	}

	public function testStringModeDoesNotExecuteInstructions() {
		// ">", "v" and "^" are just pushed as 62, 118 and 94
		$this->assertSame("9411862", interpret('">v^"...@'));
	}

	public function testStringModeEndInstructionIsOnlyPushed() {
		// "@" is pushed as 64, the program must keep running and print it
		$this->assertSame("64", interpret('"@".@'));
	}

	public function testStringModePushesSpaces() {
		$this->assertSame("32", interpret('" ".@'));
	}

	public function testStringModeReversesOrderOnOutput() {
		$this->assertSame("iH", interpret('"Hi",,@'));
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

	public function testGetInstructionReadsCharacterAtCoordinates() {
		// x = 2 (column), y = 1 (row) -> 'A'
		$code = implode("\n", [
			'21g,@',
			'  A',
		]);

		$this->assertSame("A", interpret($code));
	}

	public function testGetInstructionPushesAsciiCode() {
		// x = 2, y = 1 -> 'A' has ASCII code 65
		$code = implode("\n", [
			'21g.@',
			'  A',
		]);

		$this->assertSame("65", interpret($code));
	}

	public function testPutAndGetStoreAndReadValue() {
		// Store 'A' (65) at (0, 1) using p, then read it back with g
		$code = implode("\n", [
			'"A"01p01g,@',
			' ',
		]);

		$this->assertSame("A", interpret($code));
	}

	public function testPutModifiesProgramCode() {
		// Replace the space at (6, 0) with '5' (ASCII 53) before executing it
		$this->assertSame("5", interpret('"5"60p .@'));
	}

	public function testRandomDirectionGoesInAllFourDirections() {
		// "?" is the very first cell. Every arm prints its own digit and ends:
		// right -> 1, left (wraps to the end of the row) -> 2,
		// down -> 3, up (wraps to the bottom of the column) -> 4
		$code = implode("\n", [
			'?1.@.2',
			'3',
			'.',
			'@',
			'@',
			'.',
			'4',
		]);

		$outputs = [];
		for ($i = 0; $i < 200; $i++) {
			$outputs[] = interpret($code);
		}

		$found = array_values(array_unique($outputs));
		sort($found);
		$this->assertSame(["1", "2", "3", "4"], $found);
	}

	public function testMovingDownThroughShorterRowKeepsColumn() {
		// "v" is at column 4, but the middle row has only 2 characters.
		// The pointer must keep column 4 and come out on the third row.
		$code = implode("\n", [
			'>   v',
			'  ',
			'@.5 <',
		]);

		$this->assertSame("5", interpret($code));
	}

	public function testMovingDownThroughRowWithOneCharacterKeepsColumn() {
		$code = implode("\n", [
			'>   v',
			' ',
			'@.5 <',
		]);

		$this->assertSame("5", interpret($code));
	}

	public function testMovingDownThroughEmptyRowKeepsColumn() {
		// An empty line in the middle of the program. Currently this never ends,
		// so a time limit makes the test fail instead of hanging forever.
		set_time_limit(2);

		$code = implode("\n", [
			'>   v',
			'',
			'@.5 <',
		]);

		$this->assertSame("5", interpret($code));
	}

	public function testMovingUpThroughShorterRowKeepsColumn() {
		// The pointer goes down column 0, right along the last row, then up column 4.
		// The middle row has only 2 characters, but the pointer must keep going up
		// and then run left along the first row to "5".
		// Currently this never ends, so a time limit makes the test fail instead of hanging.
		set_time_limit(2);

		$code = implode("\n", [
			'v@.5<',
			'  ',
			'>   ^',
		]);

		$this->assertSame("5", interpret($code));
	}

	public function testMovingUpThroughEmptyRowKeepsColumn() {
		set_time_limit(2);

		$code = implode("\n", [
			'v@.5<',
			'',
			'>   ^',
		]);

		$this->assertSame("5", interpret($code));
	}
}
