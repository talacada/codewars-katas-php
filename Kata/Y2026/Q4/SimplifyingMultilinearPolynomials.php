<?php

declare(strict_types=1);

/*
When we attended middle school were asked to simplify mathematical expressions like "3x-yx+2xy-x" (or usually bigger), and that was easy-peasy ("2x+xy"). But tell that to your pc and we'll see!

Write a function: simplify, that takes a string in input, representing a multilinear non-constant polynomial in integers coefficients (like "3x-zx+2xy-x"), and returns another string as output where the same expression has been simplified in the following way ( -> means application of simplify):

All possible sums and subtraction of equivalent monomials ("xy==yx") has been done, e.g.:
"cb+cba" -> "bc+abc", "2xy-yx" -> "xy", "-a+5ab+3a-c-2a" -> "-c+5ab"


All monomials appears in order of increasing number of variables, e.g.:
"-abc+3a+2ac" -> "3a+2ac-abc", "xyz-xz" -> "-xz+xyz"


If two monomials have the same number of variables, they appears in lexicographic order, e.g.:
"a+ca-ab" -> "a-ab+ac", "xzy+zby" ->"byz+xyz"


There is no leading + sign if the first coefficient is positive, e.g.:
"-y+x" -> "x-y", but no restrictions for -: "y-x" ->"-x+y"

N.B. to keep it simplest, the string in input is restricted to represent only multilinear non-constant polynomials, so you won't find something like `-3+yx^2'. Multilinear means in this context: of degree 1 on each variable.

Warning: the string in input can contain arbitrary variables represented by lowercase characters in the english alphabet.

Good Work :)

https://www.codewars.com/kata/55f89832ac9a66518f000118
*/

namespace Kata\Y2026\Q4\SimplifyingMultilinearPolynomials;

function simplify(string $poly): string
{
    $simplifier = new SimplifyingMultilinearPolynomials();
    $terms = $simplifier->deserialize($poly);
    $terms = $simplifier->coupleSameVariablesTogether($terms);
    $terms = $simplifier->reorder($terms);
    return $simplifier->getSimplifiedString($terms);
}

class SimplifyingMultilinearPolynomials
{
    public function deserialize(string $poly): array
    {
        $operatorIndexes = $this->getOperatorIndexes($poly);
        $splitted = [];
        for ($i = 0; $i < count($operatorIndexes); $i++) {
            $nextIndex = $operatorIndexes[$i + 1] ?? strlen($poly);
            $splitted[] = substr($poly, $operatorIndexes[$i], $nextIndex - $operatorIndexes[$i]);
        }

        $term = $this->createTermsFromStrings($splitted);
        return $term;
    }

    private function getOperatorIndexes(string $poly): array
    {
        $indexes = [];
        for ($i = 0; $i < strlen($poly); $i++) {
            if ($poly[$i] === '-' || $poly[$i] === '+') {
                $indexes[] = $i;
            }
        }

        if (!in_array(0, $indexes)) {
            $indexes[] = 0;
        }

        sort($indexes);

        return $indexes;
    }

    private function createTermsFromStrings(array $splitted): array
    {
        $terms = [];

        foreach ($splitted as $term) {
            $termNew = new Term();
            if (str_starts_with($term, '-')) {
                $termNew->setNegative(true);
            } else {
                $termNew->setNegative(false);
            }

            $termNew->setNumber($this->getNumbersFromString($term));

            $termNew->setVariables($this->getVariablesFromString($term));

            $terms[] = $termNew;
        }

        return $terms;
    }

    private function getNumbersFromString(string $term): int
    {
        $int = '';
        foreach (str_split($term) as $char) {
            if (ctype_digit($char)) {
                $int .= $char;
            }
        }

        $int = $int != "" ? (int) $int : 1;

        return $int;
    }

    private function getVariablesFromString(string $term): array
    {
        $term = preg_replace('/[^a-z]/', '', $term);

        $term = str_split($term ?? "");
        sort($term, SORT_STRING);

        return $term;
    }

    public function coupleSameVariablesTogether(array $terms): array
    {
        $needIterations = count($terms);
        for ($index = 0; $index < $needIterations; $index++) {
            if (isset($terms[$index]) && $terms[$index] instanceof Term) {
                $sameVariables = $this->getTermWithSameVariable($terms, $terms[$index], $index);
                foreach ($sameVariables as $applyingTermIndex) {
                    if (!isset($terms[$index])) {
                        $terms[$index] = new Term();
                        $terms[$index]->setVariables($terms[$applyingTermIndex]->getVariables());
                        $terms[$index]->setNegative(false);
                        $terms[$index]->setNumber(0);
                    }

                    if ($terms[$applyingTermIndex]->getVariables() === $terms[$index]->getVariables()) {
                        $newTerm = new Term();
                        $newTerm->setVariables($terms[$index]->getVariables());
                        $number = intval(($terms[$index]->isNegative() ? "-" : "+") . $terms[$index]->getNumber()) + intval(($terms[$applyingTermIndex]->isNegative() ? "-" : "+") . $terms[$applyingTermIndex]->getNumber());
                        $negative = $number < 0;
                        $newTerm->setNumber(abs($number));
                        $newTerm->setNegative($negative);

                        if ($newTerm->getNumber() !== 0) {
                            $terms[$index] = $newTerm;
                        } else {
                            unset($terms[$index]);
                        }
                        unset($terms[$applyingTermIndex]);
                    }
                }
                if (isset($terms[$index]) && $terms[$index]->getNumber() === 0) {
                    unset($terms[$index]);
                }
            }
        }

        return array_values(array_filter($terms));
    }

    private function getTermWithSameVariable(array $terms, Term $term, int $searchingIndex): array
    {
        $same = [];
        foreach ($terms as $singleIndex => $singleTerm) {
            if ($singleTerm !== null && $singleTerm->getVariables() === $term->getVariables() && $singleIndex != $searchingIndex) {
                $same[] = $singleIndex;
            }
        }
        return $same;
    }

    public function reorder(array $terms): array
    {
        $orderedNested = [];

        foreach ($terms as $term) {
            $variableCount = $term->getVariableCount();
            $orderedNested[$variableCount][] = $term;
        }



        foreach ($orderedNested as $variableCount => $terms) {
            usort($terms, function ($a, $b) {
                return $a->getVariables() <=> $b->getVariables();
            });

            $orderedNested[$variableCount] = $terms;
        }

        ksort($orderedNested);

        return array_merge(...$orderedNested);
    }

    public function getSimplifiedString(array $terms): string
    {
        $return = '';

        foreach ($terms as $term) {
            $return .= $term->getString();
        }

        if ($return[0] === '+') {
            $return = substr($return, 1);
        }

        return $return;
    }
}

class Term
{
    private bool $negative;
    private int $number;
    private array $variables = [];

    public function getString(): string
    {
        $string = $this->isNegative() ? "-" : "+";
        $string .= $this->number > 1 ? $this->number : "";
        foreach ($this->variables as $variable) {
            $string .= $variable;
        }

        return $string;
    }

    public function isNegative(): bool
    {
        return $this->negative;
    }

    public function setNegative(bool $negative): void
    {
        $this->negative = $negative;
    }

    public function getNumber(): int
    {
        return $this->number;
    }

    public function setNumber(int $number): void
    {
        $this->number = $number;
    }

    public function getVariables(): array
    {
        return $this->variables;
    }

    public function setVariables(array $variables): void
    {
        $this->variables = $variables;
    }

    public function getVariableCount(): int
    {
        return count($this->variables);
    }


}
