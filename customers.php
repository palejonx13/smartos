<?php
include 'session.php'; include 'header.php'; require_once 'Customer.php';
$c = new Customer();
if(isset($_POST['add'])){ $c->create($_POST['name'], $_POST['email']); }
if(isset($_GET['delete'])){ $c->delete($_GET['delete']); }
$data = $c->getAll();
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="pod">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h4 class="fw-bold m-0">New Customer</h4>
            </div>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-600 opacity-75">FULL NAME</label>
                    <input name="name" class="form-control" placeholder="Juan Dela Cruz" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-600 opacity-75">EMAIL ADDRESS</label>
                    <input name="email" type="email" class="form-control" placeholder="juandelacruz@example.com" required>
                </div>
                <button name="add" class="btn btn-dark w-100 py-2 rounded-pill fw-bold">Register Customer</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="pod h-100">
            <h4 class="fw-bold mb-4">Customer Directory</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start">NAME</th>
                            <th class="border-0">CONTACT</th>
                            <th class="border-0 text-end rounded-end">MANAGEMENT</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data as $d): ?>
                        <tr>
                            <td class="fw-600"><?= $d['name'] ?></td>
                            <td class="text-muted"><?= $d['email'] ?></td>
                            <td class="text-end">
                                <a href="?delete=<?= $d['id'] ?>" class="btn btn-link text-danger p-0 fw-bold small text-decoration-none" onclick="return confirm('Archive this client?')">REMOVE</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
