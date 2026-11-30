<?php

declare(strict_types=1);

namespace Y2026\Q4;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../Kata/Y2026/Q4/SimplifyingMultilinearPolynomials.php';
use function Kata\Y2026\Q4\SimplifyingMultilinearPolynomials\simplify;

class SimplifyingMultilinearPolynomialsTest extends TestCase
{
    public function test_reduction_by_equivalence(): void
    {
        $this->assertSame('-c+5ab', simplify('-a+5ab+3a-c-2a'));
        $this->assertSame('cd+abcd', simplify('dc+dcba'));
        $this->assertSame('xy', simplify('2xy-yx'));
    }

    public function test_monomial_length_ordering(): void
    {
        $this->assertSame('3a+2ac-abc', simplify('-abc+3a+2ac'));
        $this->assertSame('-xz+xyz', simplify('xyz-xz'));
    }

    public function test_lexicographic_ordering(): void
    {
        $this->assertSame('a-ab+ac', simplify('a+ca-ab'));
        $this->assertSame('byz+xyz', simplify('xzy+zby'));
    }

    public function test_no_leading_plus(): void
    {
        $this->assertSame('x-y', simplify('-y+x'));
        $this->assertSame('-x+y', simplify('y-x'));
    }

    public function test_negative_combined_coefficients(): void
    {
        $this->assertSame('-2x', simplify('x-3x'));
        $this->assertSame('-4deg', simplify('2deg-6deg'));
        $this->assertSame('-5x', simplify('-2x-3x'));
        $this->assertSame('10af-6aef+12cdg+19def-4deg', simplify('10af-6aef+12cdg+19def+2deg-6deg'));
    }

    public function test_identical_monomials(): void
    {
        $this->assertSame('2x', simplify('x+x'));
        $this->assertSame('-2x', simplify('-x-x'));
        $this->assertSame('2ab', simplify('ab+ba'));
        $this->assertSame('6xy', simplify('3xy+3yx'));
    }

    public function test_cancellation_with_remaining_same_variable(): void
    {
        $this->assertSame('2a', simplify('a-a+2a'));
        $this->assertSame('-3xy', simplify('xy-yx-3xy'));
    }

    public function test_multiple_cancellations_before_other_terms(): void
    {
        $this->assertSame('5c', simplify('a-a+b-b+2c+3c'));
    }

    public function test_three_terms_combining_to_negative(): void
    {
        $this->assertSame('-2n', simplify('n-2n-n'));
    }

    public function test_three_terms_cancelling_to_zero(): void
    {
        $this->assertSame('x', simplify('9hn+9hn-18hn+x'));
    }

    public function test_complicated_polynomial(): void
    {
        $this->assertSame('-2n+2hjn+hjnt', simplify('2hjn+9hn+n-3n+9hn-18hn+hjnt'));
    }

    public function test_merging_terms_after_earlier_cancellation(): void
    {
        $this->assertSame('2c', simplify('a-a+c+c'));
        $this->assertSame('-4a', simplify('c-c+a-5a'));
    }

    public function test_cancelling_terms_at_end_after_earlier_cancellation(): void
    {
        $this->assertSame('-20bc', simplify('a-a-20bc-c+c'));
        $this->assertSame('-15ade', simplify('x-x-15ade+agh-agh'));
    }

    public function test_zero_coefficient_is_omitted(): void
    {
        $this->assertSame('-20bc', simplify('-15cb-12cb-0c+7cb'));
        $this->assertSame('-4bcg', simplify('+0dfc-4cgb'));
    }
}
