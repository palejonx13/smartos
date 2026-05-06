<?php
include 'session.php'; include 'header.php'; require_once 'Order.php';
$o = new Order();
$data = $o->getAllWithJoin();
?>

<div class="pod mb-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold m-0">Business Reports</h2>
        <button onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4">Print</button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="border-0 rounded-start">ORDER ID</th>
                    <th class="border-0">CUSTOMER NAME</th>
                    <th class="border-0">ITEM</th>
                    <th class="border-0 text-center">QTY</th>
                    <th class="border-0 rounded-end">CREATED BY</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data as $r): ?>
                <tr>
                    <td class="text-muted">#<?= $r['id'] ?></td>
                    <td class="fw-bold"><?= $r['customer'] ?></td>
                    <td><?= $r['product'] ?></td>
                    <td class="text-center"><span class="badge bg-light text-dark border"><?= $r['quantity'] ?></span></td>
                    <td><span class="text-primary small fw-bold">@<?= $r['username'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
