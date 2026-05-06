<?php
include 'session.php'; 
include 'header.php'; 
require_once 'Order.php'; 
require_once 'Customer.php';

$o = new Order(); 
$c = new Customer();

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['authorize_action'])){ 
    $o->create($_POST['customer'], $_POST['product'], $_POST['qty'], $_SESSION['user_id']); 
    echo "<script>window.location='reports.php';</script>";
}

$customers = $c->getAll();
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="pod shadow-lg">
            <div class="text-center mb-5">
                <div class="display-6 text-primary mb-2"><i class="bi bi-cart-check-fill"></i></div>
                <h2 class="fw-800">New Order</h2>
                <p class="text-muted">Click here to add a new order to the list.</p>
            </div>

            <form method="POST" onsubmit="return confirm('Are you sure you want to authorize this transaction?');">
                <div class="row g-4">
                    <div class="col-12" data-bs-toggle="tooltip" title="Select a verified customer">
                        <label class="form-label small fw-bold text-uppercase opacity-50">Select Customer</label>
                        <select name="customer" class="form-select form-select-lg border-0 bg-light rounded-4" required>
                            <option value="" disabled selected>Choose a customer...</option>
                            <?php foreach($customers as $cust): ?>
                            <option value="<?=$cust['id']?>"><?=$cust['name']?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-8" data-bs-toggle="tooltip" title="Enter product description">
                        <label class="form-label small fw-bold text-uppercase opacity-50">Product Description</label>
                        <input name="product" class="form-control form-control-lg border-0 bg-light rounded-4" placeholder="Hardware/Software Item" required>
                    </div>
                    <div class="col-md-4" data-bs-toggle="tooltip" title="Quantity units">
                        <label class="form-label small fw-bold text-uppercase opacity-50">Units</label>
                        <input name="qty" type="number" min="1" class="form-control form-control-lg border-0 bg-light rounded-4" value="1" required>
                    </div>
                    <div class="col-12 mt-5">
                        <button type="submit" name="authorize_action" class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow">
                            <i class="bi bi-shield-lock-fill me-2"></i> CONFIRM ORDER
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
