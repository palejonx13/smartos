<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
require_once 'Auth.php';
if($_POST){
    $auth = new Auth();
    if($auth->login($_POST['username'], $_POST['password'])){
        header("Location: dashboard.php"); exit;
    } else { $error = "Access Denied."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background: radial-gradient(circle at top right, #e2e8f0, #f0f4f8); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Outfit'; }
        .login-pod { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border-radius: 32px; padding: 50px; width: 400px; box-shadow: 0 25px 50px rgba(0,0,0,0.05); }
        .form-control { border-radius: 12px; border: 1px solid #d1d9e6; background: rgba(255,255,255,0.5); }
        .input-group-text { background: rgba(255,255,255,0.5); border-radius: 0 12px 12px 0; border-left: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-pod">
        <h2 class="fw-800 text-center mb-4">Smart<span class="text-primary">OS</span></h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger small'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="small fw-600">USERNAME</label>
                <input name="username" class="form-control" data-bs-toggle="tooltip" title="Enter Username" required>
            </div>
            <div class="mb-4">
                <label class="small fw-600">PASSWORD</label>
                <div class="input-group" data-bs-toggle="tooltip" title="Enter Password">
                    <input name="password" type="password" id="logPass" class="form-control" style="border-right:none" required>
                    <span class="input-group-text" onclick="toggle('logPass', 'eye')"><i class="bi bi-eye-slash" id="eye"></i></span>
                </div>
            </div>
            <button class="btn btn-primary w-100 rounded-pill py-2">Login</button>
            <div class="text-center mt-3"><a href="signup.php" class="small text-muted">Register</a></div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggle(id, eId) {
            const p = document.getElementById(id);
            const i = document.getElementById(eId);
            p.type = p.type === "password" ? "text" : "password";
            i.classList.toggle("bi-eye"); i.classList.toggle("bi-eye-slash");
        }
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
    </script>
</body>
</html>
