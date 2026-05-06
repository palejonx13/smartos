<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
require_once 'Auth.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $auth = new Auth();
    if($auth->signup($_POST['username'], $_POST['password'])){
        header("Location: login.php?signup=success"); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background: radial-gradient(circle at top right, #e2e8f0, #f0f4f8); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Outfit'; }
        .pod { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border-radius: 32px; padding: 40px; width: 450px; }
        .form-control { border-radius: 12px; border: 1px solid #d1d9e6; }
        .input-group-text { background: transparent; border-radius: 0 12px 12px 0; border-left: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="pod">
        <h2 class="fw-800 text-center mb-4">Register</h2>
        <form method="POST" onsubmit="return val()">
            <div class="mb-3">
                <label class="small fw-600">USERNAME</label>
                <input name="username" class="form-control" data-bs-toggle="tooltip" title="Minimum 4 characters" required>
            </div>
            <div class="mb-3">
                <label class="small fw-600">PASSWORD</label>
                <div class="input-group">
                    <input name="password" type="password" id="p1" class="form-control" style="border-right:none" required>
                    <span class="input-group-text" onclick="togg('p1', 'e1')"><i class="bi bi-eye-slash" id="e1"></i></span>
                </div>
            </div>
            <div class="mb-4">
                <label class="small fw-600">CONFIRM PASSWORD</label>
                <div class="input-group">
                    <input type="password" id="p2" class="form-control" style="border-right:none" required>
                    <span class="input-group-text" onclick="togg('p2', 'e2')"><i class="bi bi-eye-slash" id="e2"></i></span>
                </div>
                <div id="err" class="text-danger small mt-1 d-none">Mismatch</div>
            </div>
            <button class="btn btn-primary w-100 rounded-pill py-2">Create</button>
            <div class="text-center mt-3"><a href="login.php" class="small text-muted">Login</a></div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togg(id, eId) {
            const p = document.getElementById(id);
            const i = document.getElementById(eId);
            p.type = p.type === "password" ? "text" : "password";
            i.classList.toggle("bi-eye"); i.classList.toggle("bi-eye-slash");
        }
        function val() {
            if(document.getElementById('p1').value !== document.getElementById('p2').value) {
                document.getElementById('err').classList.remove('d-none'); return false;
            }
            return true;
        }
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
    </script>
</body>
</html>
