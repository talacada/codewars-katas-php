<?php

declare(strict_types=1);

namespace Y2026\Q4;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../Kata/Y2026/Q4/BefungeInterpreter.php';
use function Kata\Y2026\Q4\interpret;

class BefungeInterpreterTest extends TestCase
{
    public function testDescriptionExample(): void
    {
        $this->assertSame("123456789", interpret(">987v>.v\nv456<  :\n>321 ^ _@"));
    }

    public function testHelloWorld(): void
    {
        $code = implode("\n", [
            '>25*"!dlrow ,olleH":v',
            '                 v:,_@',
            '                 >  ^',
        ]);

        $this->assertSame("Hello, world!\n", interpret($code));
    }

    public function testQuine(): void
    {
        $code = '01->1# +# :# 0# g# ,# :# 5# 8# *# 4# +# -# _@';

        $this->assertSame($code, interpret($code));
    }

    public function testFactorialOfFive(): void
    {
        $code = implode("\n", [
            '5>:1-:v v *_$.@',
            ' ^    _$>\:^',
        ]);

        $this->assertSame("120", interpret($code));
    }

    public function testFactorialOfEight(): void
    {
        $code = implode("\n", [
            '8>:1-:v v *_$.@',
            ' ^    _$>\:^',
        ]);

        $this->assertSame("40320", interpret($code));
    }

    public function testStringModePushesAsciiCode(): void
    {
        $this->assertSame("AB", interpret('"A","B",@'));
    }

    public function testStringModeDigitsAreCharacters(): void
    {
        $this->assertSame("5354", interpret('"65"..@'));
    }

    public function testStringModeDoesNotExecuteInstructions(): void
    {
        $this->assertSame("9411862", interpret('">v^"...@'));
    }

    public function testStringModeEndInstructionIsOnlyPushed(): void
    {
        $this->assertSame("64", interpret('"@".@'));
    }

    public function testStringModePushesSpaces(): void
    {
        $this->assertSame("32", interpret('" ".@'));
    }

    public function testStringModeReversesOrderOnOutput(): void
    {
        $this->assertSame("iH", interpret('"Hi",,@'));
    }

    public function testWrapLeftEdge(): void
    {
        $this->assertSame("7", interpret('<  @.7'));
    }

    public function testWrapRightEdge(): void
    {
        $code = implode("\n", [
            '     v',
            '5.@  >',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testWrapTopEdge(): void
    {
        $code = implode("\n", [
            '>^',
            ' @',
            ' .',
            ' 5',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testWrapBottomEdge(): void
    {
        $code = implode("\n", [
            'v5',
            ' .',
            ' @',
            '>v',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testGetInstructionReadsCharacterAtCoordinates(): void
    {
        $code = implode("\n", [
            '21g,@',
            '  A',
        ]);

        $this->assertSame("A", interpret($code));
    }

    public function testGetInstructionPushesAsciiCode(): void
    {
        $code = implode("\n", [
            '21g.@',
            '  A',
        ]);

        $this->assertSame("65", interpret($code));
    }

    public function testPutAndGetStoreAndReadValue(): void
    {
        $code = implode("\n", [
            '"A"01p01g,@',
            ' ',
        ]);

        $this->assertSame("A", interpret($code));
    }

    public function testPutModifiesProgramCode(): void
    {
        $this->assertSame("5", interpret('"5"60p .@'));
    }

    public function testRandomDirectionGoesInAllFourDirections(): void
    {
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

    public function testMovingDownThroughShorterRowKeepsColumn(): void
    {
        $code = implode("\n", [
            '>   v',
            '  ',
            '@.5 <',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testMovingDownThroughRowWithOneCharacterKeepsColumn(): void
    {
        $code = implode("\n", [
            '>   v',
            ' ',
            '@.5 <',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testMovingDownThroughEmptyRowKeepsColumn(): void
    {
        set_time_limit(2);

        $code = implode("\n", [
            '>   v',
            '',
            '@.5 <',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testMovingUpThroughShorterRowKeepsColumn(): void
    {
        set_time_limit(2);

        $code = implode("\n", [
            'v@.5<',
            '  ',
            '>   ^',
        ]);

        $this->assertSame("5", interpret($code));
    }

    public function testMovingUpThroughEmptyRowKeepsColumn(): void
    {
        set_time_limit(2);

        $code = implode("\n", [
            'v@.5<',
            '',
            '>   ^',
        ]);

        $this->assertSame("5", interpret($code));
    }
}
