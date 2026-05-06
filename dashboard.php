<?php include 'session.php'; include 'header.php'; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="pod h-100 d-flex flex-column justify-content-center">
            <h4 class="text-accent opacity-50 mb-1">GOOD TO SEE YOU</h4>
            <h1 class="display-4 fw-bold">Welcome back, <span class="text-primary"><?= $_SESSION['username'] ?></span>.</h1>
            <p class="lead mt-3">Everything is prepped and ready for you to manage the workflow today. Where should we begin?</p>
            <div class="mt-4">
                <a href="orders.php" class="btn btn-dark px-4 py-2 rounded-pill">Create New Order</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="pod bg-primary text-white h-100">
            <h5>System Snapshot</h5>
            <div class="mt-4">
                <small class="opacity-75">DATA SYNC</small>
                <p class="h4">Everything is Current</p>
                <hr>
                <small class="opacity-75">ACCESS LEVEL</small>
                <p class="h4">Full Manager Rights</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="pod">
            <i class="bi bi-shield-check text-success h1"></i>
            <h3>Your Safety First</h3>
            <p class="text-muted">We take your security seriously. Your session is fully encrypted and your credentials are protected by industry-standard hashing.</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="pod">
            <i class="bi bi-lightning-charge-fill text-warning h1"></i>
            <h3>Built for Speed</h3>
            <p class="text-muted">SmartOS is fine-tuned to run light and fast, ensuring you stay productive regardless of your server environment.</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
