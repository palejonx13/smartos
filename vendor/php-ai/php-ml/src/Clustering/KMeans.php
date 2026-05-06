<?php
namespace Phpml\Clustering;

class KMeans
{
    private int $k;
    private int $maxIter;

    public function __construct(int $k = 3, int $maxIter = 300)
    {
        $this->k       = $k;
        $this->maxIter = $maxIter;
    }

    public function cluster(array $samples): array
    {
        $n = count($samples);
        if ($n === 0) return [];

        // Init centroids by picking k random samples
        $indices   = array_rand($samples, min($this->k, $n));
        if (!is_array($indices)) $indices = [$indices];
        $centroids = array_map(fn($i) => $samples[$i], $indices);

        // Pad if fewer samples than k
        while (count($centroids) < $this->k) {
            $centroids[] = $centroids[0];
        }

        $assignments = array_fill(0, $n, 0);

        for ($iter = 0; $iter < $this->maxIter; $iter++) {
            $newAssign = [];
            foreach ($samples as $i => $sample) {
                $best     = 0;
                $bestDist = PHP_FLOAT_MAX;
                foreach ($centroids as $ci => $centroid) {
                    $dist = $this->euclidean($sample, $centroid);
                    if ($dist < $bestDist) {
                        $bestDist = $dist;
                        $best     = $ci;
                    }
                }
                $newAssign[$i] = $best;
            }

            if ($newAssign === $assignments) break;
            $assignments = $newAssign;

            // Recompute centroids
            $dims = count($samples[0]);
            $sums = array_fill(0, $this->k, array_fill(0, $dims, 0));
            $cnts = array_fill(0, $this->k, 0);
            foreach ($samples as $i => $sample) {
                $ci = $assignments[$i];
                $cnts[$ci]++;
                foreach ($sample as $d => $v) {
                    $sums[$ci][$d] += $v;
                }
            }
            foreach ($centroids as $ci => $_) {
                if ($cnts[$ci] > 0) {
                    foreach ($sums[$ci] as $d => $sum) {
                        $centroids[$ci][$d] = $sum / $cnts[$ci];
                    }
                }
            }
        }

        // Build result: array of cluster => [samples]
        $clusters = array_fill(0, $this->k, []);
        foreach ($samples as $i => $sample) {
            $clusters[$assignments[$i]][] = $sample;
        }
        return $clusters;
    }

    private function euclidean(array $a, array $b): float
    {
        $sum = 0;
        foreach ($a as $i => $v) {
            $sum += ($v - ($b[$i] ?? 0)) ** 2;
        }
        return sqrt($sum);
    }
}
