<?php
namespace Phpml\Classification;

class KNearestNeighbors
{
    private int $k;
    private array $samples = [];
    private array $labels  = [];

    public function __construct(int $k = 3)
    {
        $this->k = $k;
    }

    public function train(array $samples, array $labels): void
    {
        $this->samples = $samples;
        $this->labels  = $labels;
    }

    public function predict($sample)
    {
        if (is_array($sample[0] ?? null) && is_array($sample[0])) {
            return array_map(fn($s) => $this->predictOne($s), $sample);
        }
        return $this->predictOne($sample);
    }

    private function predictOne(array $sample): string
    {
        $distances = [];
        foreach ($this->samples as $i => $trainSample) {
            $dist = 0;
            foreach ($trainSample as $j => $val) {
                $dist += ($val - ($sample[$j] ?? 0)) ** 2;
            }
            $distances[$i] = sqrt($dist);
        }
        asort($distances);
        $nearest = array_slice(array_keys($distances), 0, $this->k, true);
        $votes   = [];
        foreach ($nearest as $idx) {
            $lbl = $this->labels[$idx];
            $votes[$lbl] = ($votes[$lbl] ?? 0) + 1;
        }
        arsort($votes);
        return (string) array_key_first($votes);
    }
}
