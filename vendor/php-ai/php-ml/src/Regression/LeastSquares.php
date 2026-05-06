<?php
namespace Phpml\Regression;

class LeastSquares
{
    private array $coefficients = [];
    private float $intercept    = 0.0;

    public function train(array $samples, array $targets): void
    {
        $n    = count($samples);
        $dims = count($samples[0]);

        // Build design matrix X with bias column
        $X = [];
        foreach ($samples as $s) {
            $X[] = array_merge([1.0], array_map('floatval', $s));
        }
        $y = array_map('floatval', $targets);

        // Normal equation: beta = (X'X)^-1 X'y
        $Xt    = $this->transpose($X);
        $XtX   = $this->multiply($Xt, $X);
        $XtXi  = $this->invert($XtX);
        $Xty   = $this->multiplyMV($Xt, $y);
        $beta  = $this->multiplyMV($XtXi, $Xty);

        $this->intercept    = $beta[0];
        $this->coefficients = array_slice($beta, 1);
    }

    public function predict(array $sample): float
    {
        $result = $this->intercept;
        foreach ($this->coefficients as $i => $coef) {
            $result += $coef * (float)($sample[$i] ?? 0);
        }
        return $result;
    }

    // ── Matrix helpers ──────────────────────────────────────────────

    private function transpose(array $m): array
    {
        return array_map(null, ...$m);
    }

    private function multiply(array $A, array $B): array
    {
        $rows = count($A);
        $cols = count($B[0]);
        $inner = count($B);
        $C = [];
        for ($i = 0; $i < $rows; $i++) {
            $C[$i] = [];
            for ($j = 0; $j < $cols; $j++) {
                $sum = 0;
                for ($k = 0; $k < $inner; $k++) {
                    $sum += $A[$i][$k] * $B[$k][$j];
                }
                $C[$i][$j] = $sum;
            }
        }
        return $C;
    }

    private function multiplyMV(array $A, array $v): array
    {
        $result = [];
        foreach ($A as $row) {
            $sum = 0;
            foreach ($row as $j => $val) {
                $sum += $val * $v[$j];
            }
            $result[] = $sum;
        }
        return $result;
    }

    private function invert(array $m): array
    {
        $n   = count($m);
        $aug = [];
        for ($i = 0; $i < $n; $i++) {
            $aug[$i] = $m[$i];
            for ($j = 0; $j < $n; $j++) {
                $aug[$i][] = ($i === $j) ? 1.0 : 0.0;
            }
        }
        for ($col = 0; $col < $n; $col++) {
            // Find pivot
            $pivot = $col;
            for ($row = $col + 1; $row < $n; $row++) {
                if (abs($aug[$row][$col]) > abs($aug[$pivot][$col])) {
                    $pivot = $row;
                }
            }
            [$aug[$col], $aug[$pivot]] = [$aug[$pivot], $aug[$col]];

            $div = $aug[$col][$col];
            if (abs($div) < 1e-12) continue;
            for ($j = 0; $j < 2 * $n; $j++) {
                $aug[$col][$j] /= $div;
            }
            for ($row = 0; $row < $n; $row++) {
                if ($row === $col) continue;
                $factor = $aug[$row][$col];
                for ($j = 0; $j < 2 * $n; $j++) {
                    $aug[$row][$j] -= $factor * $aug[$col][$j];
                }
            }
        }
        $inv = [];
        for ($i = 0; $i < $n; $i++) {
            $inv[$i] = array_slice($aug[$i], $n);
        }
        return $inv;
    }
}
