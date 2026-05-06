<?php
include 'session.php';
require_once 'config.php';
require_once 'MLModel.php';

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    echo "<div style='background:#fee2e2;color:#991b1b;padding:16px;margin:16px;border-radius:8px;font-family:monospace;'>
        <strong>PHP Error [$errno]:</strong> $errstr<br>
        <small>in $errfile on line $errline</small></div>";
    return true;
});

try {
    $ml = new MLModel($pdo);
    $classification = $ml->classifyCustomers();
    $clustering     = $ml->clusterCustomers();
    $reorder        = $ml->predictReorder();
    $recommendations= $ml->recommendProducts();
    $staff          = $ml->staffInsights();
} catch (Exception $e) {
    include 'header.php';
    echo "<div class='container mt-4'><div class='alert alert-danger'>
        <strong>ML Error:</strong> " . htmlspecialchars($e->getMessage()) . "
    </div></div>";
    include 'footer.php';
    exit;
}

include 'header.php';

function segmentBadge($seg) {
    if ($seg === 'Frequent Buyer')   return 'success';
    if ($seg === 'Occasional Buyer') return 'warning';
    return 'secondary';
}
function clusterBadge($c) {
    if ($c === 'High Buyer')   return 'success';
    if ($c === 'Medium Buyer') return 'primary';
    if ($c === 'Low Buyer')    return 'secondary';
    return 'light text-dark';
}
function scoreBadge($s) {
    if ($s >= 7) return 'success';
    if ($s >= 4) return 'warning';
    return 'secondary';
}
?>

<style>
.ml-section-title {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    opacity: .45;
    margin-bottom: 1rem;
}
.score-bar { height: 6px; border-radius: 3px; background: #e2e8f0; overflow: hidden; }
.score-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg,#0d6efd,#6610f2); }
.insight-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(13,110,253,.08); color: #0d6efd;
    border-radius: 50px; padding: .25rem .75rem;
    font-size: .78rem; font-weight: 600;
}
.empty-state { color: #94a3b8; text-align: center; padding: 2rem 0; font-size: .9rem; }
</style>

<div class="row g-4 mb-2">
    <div class="col-12">
        <div class="pod d-flex align-items-center gap-4 py-4">
            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:56px;height:56px;font-size:1.6rem;">
                <i class="bi bi-cpu-fill"></i>
            </div>
            <div>
                <h1 class="fw-bold mb-0">ML Dashboard</h1>
                <p class="text-muted mb-0 small">
                    Powered by <strong>php-ai/php-ml</strong> (Packagist) &middot; KNN &middot; K-Means &middot; Least Squares Regression
                </p>
            </div>
            <div class="ms-auto text-end d-none d-md-block">
                <span class="insight-chip"><i class="bi bi-stars"></i> AI-Powered Insights</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    
    <div class="col-lg-6">
        <div class="pod h-100">
            <p class="ml-section-title"><i class="bi bi-diagram-3 me-1"></i>Customer Classification &middot; KNN</p>
            <h4 class="fw-bold mb-1">Who Are Your Buyers?</h4>
            <p class="text-muted small mb-4">
                Uses <strong>K-Nearest Neighbors</strong> to label each customer based on their order count and quantity.
            </p>
            <?php if (empty($classification)): ?>
                <div class="empty-state"><i class="bi bi-people fs-2 d-block mb-2"></i>No customer data yet.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Customer</th>
                            <th class="border-0 text-center">Orders</th>
                            <th class="border-0 text-center">Qty</th>
                            <th class="border-0 text-center">Segment</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($classification as $r): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($r['name']) ?></td>
                            <td class="text-center"><?= $r['total_orders'] ?></td>
                            <td class="text-center"><?= $r['total_qty'] ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= segmentBadge($r['segment']) ?>"><?= $r['segment'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="col-lg-6">
        <div class="pod h-100">
            <p class="ml-section-title"><i class="bi bi-graph-up-arrow me-1"></i>Re-Order Prediction &middot; Linear Regression</p>
            <h4 class="fw-bold mb-1">Will They Order Again?</h4>
            <p class="text-muted small mb-4">
                <strong>Least Squares Regression</strong> predicts a 0–10 likelihood score for each customer.
            </p>
            <?php if (empty($reorder)): ?>
                <div class="empty-state"><i class="bi bi-graph-up fs-2 d-block mb-2"></i>No data yet.</div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Customer</th>
                            <th class="border-0">Score / 10</th>
                            <th class="border-0 text-center">Likely?</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($reorder as $r): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($r['name']) ?></td>
                            <td style="min-width:140px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="score-bar flex-grow-1">
                                        <div class="score-fill" style="width:<?= ($r['score']/10)*100 ?>%"></div>
                                    </div>
                                    <span class="badge bg-<?= scoreBadge($r['score']) ?>"><?= $r['score'] ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($r['likely'] === 'Yes'): ?>
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <?php else: ?>
                                    <i class="bi bi-x-circle-fill text-secondary fs-5"></i>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4 mt-0">

    
    <div class="col-lg-6">
        <div class="pod h-100">
            <p class="ml-section-title"><i class="bi bi-share me-1"></i>Customer Clustering &middot; K-Means (k=3)</p>
            <h4 class="fw-bold mb-1">Buyer Groups</h4>
            <p class="text-muted small mb-4">
                Groups customers into High, Medium, and Low buyers without using pre-defined labels.
            </p>
            <?php if (empty($clustering) || ($clustering[0]['cluster'] ?? '') === 'Insufficient Data'): ?>
                <div class="empty-state"><i class="bi bi-diagram-2 fs-2 d-block mb-2"></i>Need at least 3 customers.</div>
            <?php else: ?>
            <?php
                $clusterCount = array_count_values(array_column($clustering, 'cluster'));
                $clusterColors = ['High Buyer'=>'success','Medium Buyer'=>'primary','Low Buyer'=>'secondary'];
            ?>
            <div class="d-flex gap-4 mb-4">
                <?php foreach ($clusterColors as $label => $color): ?>
                <div class="text-center">
                    <div class="fw-bold fs-4 text-<?= $color ?>"><?= $clusterCount[$label] ?? 0 ?></div>
                    <div class="small text-muted"><?= $label ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Customer</th>
                            <th class="border-0 text-center">Orders</th>
                            <th class="border-0 text-center">Qty</th>
                            <th class="border-0 text-center">Group</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($clustering as $r): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($r['name']) ?></td>
                            <td class="text-center"><?= $r['total_orders'] ?></td>
                            <td class="text-center"><?= $r['total_qty'] ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= clusterBadge($r['cluster']) ?>"><?= $r['cluster'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="col-lg-6">
        <div class="pod h-100">
            <p class="ml-section-title"><i class="bi bi-person-badge me-1"></i>Staff Performance Insight</p>
            <h4 class="fw-bold mb-1">Who's Driving the Business?</h4>
            <p class="text-muted small mb-4">
                Ranks staff by total orders handled and units processed.
            </p>
            <?php if (empty($staff)): ?>
                <div class="empty-state"><i class="bi bi-person fs-2 d-block mb-2"></i>No orders yet.</div>
            <?php else: ?>
            <?php $maxOrders = max(array_column($staff, 'orders_handled')) ?: 1; ?>
            <div class="d-flex flex-column gap-3">
            <?php foreach ($staff as $i => $s): ?>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width:36px;height:36px;font-size:.85rem;
                                background:<?= $i===0?'#0d6efd':'#e2e8f0' ?>;
                                color:<?= $i===0?'#fff':'#64748b' ?>;">
                        #<?= $i+1 ?>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-semibold">@<?= htmlspecialchars($s['username']) ?></span>
                            <small class="text-muted"><?= $s['orders_handled'] ?> orders &middot; <?= $s['units_processed'] ?> units</small>
                        </div>
                        <div class="score-bar">
                            <div class="score-fill"
                                 style="width:<?= ($s['orders_handled']/$maxOrders)*100 ?>%;
                                        background:<?= $i===0?'linear-gradient(90deg,#0d6efd,#6610f2)':'#94a3b8' ?>">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4 mt-0">
    <div class="col-12">
        <div class="pod">
            <p class="ml-section-title"><i class="bi bi-stars me-1"></i>Product Recommendation Engine</p>
            <div class="row g-4">

                
                <div class="col-md-5">
                    <h4 class="fw-bold mb-1">Top 5 Products</h4>
                    <p class="text-muted small mb-4">Most ordered items across all transactions.</p>
                    <?php if (empty($recommendations['top_products'])): ?>
                        <div class="empty-state"><i class="bi bi-bag fs-2 d-block mb-2"></i>No orders yet.</div>
                    <?php else: ?>
                    <?php $maxSold = max(array_column($recommendations['top_products'],'total_sold')) ?: 1; ?>
                    <ol class="list-unstyled d-flex flex-column gap-3">
                    <?php foreach ($recommendations['top_products'] as $i => $p): ?>
                        <li class="d-flex align-items-center gap-3">
                            <span class="fw-bold text-primary" style="width:20px"><?= $i+1 ?>.</span>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold"><?= htmlspecialchars($p['product']) ?></span>
                                    <small class="text-muted"><?= $p['total_sold'] ?> units</small>
                                </div>
                                <div class="score-bar">
                                    <div class="score-fill" style="width:<?= ($p['total_sold']/$maxSold)*100 ?>%"></div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    </ol>
                    <?php endif; ?>
                </div>

                <div class="col-md-1 d-none d-md-flex justify-content-center">
                    <div style="width:1px;background:rgba(0,0,0,.06);height:100%;"></div>
                </div>

                
                <div class="col-md-6">
                    <h4 class="fw-bold mb-1">Personalized Recommendations</h4>
                    <p class="text-muted small mb-4">The product each customer orders most — suggest it again.</p>
                    <?php if (empty($recommendations['per_customer'])): ?>
                        <div class="empty-state"><i class="bi bi-bag-heart fs-2 d-block mb-2"></i>No order history yet.</div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Customer</th>
                                    <th class="border-0">Recommend</th>
                                    <th class="border-0 text-center">Times</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($recommendations['per_customer'] as $customer => $info): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($customer) ?></td>
                                    <td>
                                        <span class="insight-chip">
                                            <i class="bi bi-bag-heart"></i>
                                            <?= htmlspecialchars($info['top_product']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><?= $info['qty'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
