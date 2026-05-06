<?php
require_once __DIR__ . '/vendor/autoload.php';

use Phpml\Classification\KNearestNeighbors;
use Phpml\Clustering\KMeans;
use Phpml\Regression\LeastSquares;

class MLModel {

    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function preprocessData() {
        $stmt = $this->db->query("
            SELECT
                c.id,
                c.name,
                COUNT(o.id) AS total_orders,
                COALESCE(SUM(o.quantity), 0) AS total_qty
            FROM customers c
            LEFT JOIN orders o ON o.customer_id = c.id
            GROUP BY c.id, c.name
        ");
        return $stmt->fetchAll();
    }

    public function trainModel() {
        return [
            'classification' => $this->classifyCustomers(),
            'clustering'     => $this->clusterCustomers(),
            'reorder'        => $this->predictReorder(),
        ];
    }

    public function classifyCustomers() {
        $data = $this->preprocessData();

        $trainX = [
            [0,0],[1,1],[1,2],
            [2,4],[3,6],[4,9],
            [5,12],[8,18],[12,30],[15,40]
        ];
        $trainY = [
            'New Customer','New Customer','New Customer',
            'Occasional Buyer','Occasional Buyer','Occasional Buyer',
            'Frequent Buyer','Frequent Buyer','Frequent Buyer','Frequent Buyer'
        ];

        $classifier = new KNearestNeighbors(3);
        $classifier->train($trainX, $trainY);

        $results = [];
        foreach ($data as $row) {
            $sample = [(int)$row['total_orders'], (int)$row['total_qty']];
            $label  = $classifier->predict($sample);
            $results[] = [
                'name'         => $row['name'],
                'total_orders' => (int)$row['total_orders'],
                'total_qty'    => (int)$row['total_qty'],
                'segment'      => $label,
            ];
        }
        return $results;
    }

    public function clusterCustomers() {
        $data = $this->preprocessData();

        if (count($data) < 3) {
            return array_map(function($r) {
                return array_merge($r, ['cluster' => 'Insufficient Data']);
            }, $data);
        }

        $samples = array_map(function($r) {
            return [(float)$r['total_orders'], (float)$r['total_qty']];
        }, $data);

        $kmeans      = new KMeans(3);
        $assignments = $kmeans->cluster($samples);

        $clusterMap = [];
        foreach ($assignments as $clusterIndex => $clusterSamples) {
            foreach ($clusterSamples as $sample) {
                $key = implode('_', $sample);
                $clusterMap[$key] = $clusterIndex;
            }
        }

        $means = [];
        foreach ($assignments as $clusterIndex => $clusterSamples) {
            $vals = array_column($clusterSamples, 0);
            $means[$clusterIndex] = count($vals) ? array_sum($vals) / count($vals) : 0;
        }
        asort($means);
        $rankMap  = array_flip(array_keys($means));
        $labelMap = [0 => 'Low Buyer', 1 => 'Medium Buyer', 2 => 'High Buyer'];

        $results = [];
        foreach ($data as $row) {
            $key    = (float)$row['total_orders'] . '_' . (float)$row['total_qty'];
            $cIndex = $clusterMap[$key] ?? 0;
            $results[] = [
                'name'         => $row['name'],
                'total_orders' => (int)$row['total_orders'],
                'total_qty'    => (int)$row['total_qty'],
                'cluster'      => $labelMap[$rankMap[$cIndex]],
            ];
        }
        return $results;
    }

    public function predictReorder() {
        $data = $this->preprocessData();

        $trainX = [[0,0],[1,1],[1,2],[2,3],[3,5],[4,7],[5,10],[7,15],[10,20],[15,35]];
        $trainY = [0, 1, 1, 2, 4, 5, 7, 9, 10, 10];

        $regression = new LeastSquares();
        $regression->train($trainX, $trainY);

        $results = [];
        foreach ($data as $row) {
            $raw   = $regression->predict([(int)$row['total_orders'], (int)$row['total_qty']]);
            $score = round(min(10, max(0, $raw)), 1);
            $results[] = [
                'name'         => $row['name'],
                'total_orders' => (int)$row['total_orders'],
                'score'        => $score,
                'likely'       => $score >= 5 ? 'Yes' : 'No',
            ];
        }
        usort($results, function($a, $b) { return $b['score'] <=> $a['score']; });
        return $results;
    }

    public function recommendProducts() {
        $stmt = $this->db->query("
            SELECT product, SUM(quantity) AS total_sold
            FROM orders GROUP BY product ORDER BY total_sold DESC LIMIT 5
        ");
        $topProducts = $stmt->fetchAll();

        $stmt = $this->db->query("
            SELECT c.name AS customer, o.product, SUM(o.quantity) AS qty
            FROM orders o JOIN customers c ON c.id = o.customer_id
            GROUP BY c.name, o.product ORDER BY c.name, qty DESC
        ");
        $rows = $stmt->fetchAll();
        $perCustomer = [];
        foreach ($rows as $r) {
            if (!isset($perCustomer[$r['customer']])) {
                $perCustomer[$r['customer']] = ['top_product' => $r['product'], 'qty' => $r['qty']];
            }
        }
        return ['top_products' => $topProducts, 'per_customer' => $perCustomer];
    }

    public function staffInsights() {
        $stmt = $this->db->query("
            SELECT u.username, COUNT(o.id) AS orders_handled, SUM(o.quantity) AS units_processed
            FROM orders o JOIN users u ON u.id = o.user_id
            GROUP BY u.username ORDER BY orders_handled DESC
        ");
        return $stmt->fetchAll();
    }
}
?>
