<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f0f4f8; --accent: #2c5282; --pod-bg: rgba(255, 255, 255, 0.7); --text-main: #1a365d; }
        body { background: radial-gradient(circle at top right, #e2e8f0, #f0f4f8); color: var(--text-main); font-family: 'Outfit', sans-serif; min-height: 100vh; padding-bottom: 100px; }
        .bento-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .pod { background: var(--pod-bg); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03); transition: 0.3s ease; }
        .nav-dock { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background: rgba(26, 54, 93, 0.9); backdrop-filter: blur(15px); padding: 10px 25px; border-radius: 50px; display: flex; align-items: center; gap: 15px; z-index: 2000; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .nav-dock a { color: #fff; font-size: 1.4rem; opacity: 0.6; transition: 0.3s; text-decoration: none; display: flex; align-items: center; }
        .nav-dock a:hover { opacity: 1; transform: scale(1.05); }
        .nav-label { font-size: 0.85rem; font-weight: 600; margin-left: 8px; letter-spacing: 0.5px; }
        .tooltip-inner { background-color: #1a365d !important; font-family: 'Outfit', sans-serif; border-radius: 8px; padding: 8px 12px; }
    </style>
</head>
<body>

<div class="nav-dock">
    <a href="dashboard.php" data-bs-toggle="tooltip" title="Home"><i class="bi bi-house-door-fill"></i></a>
    <a href="customers.php" data-bs-toggle="tooltip" title="Customers"><i class="bi bi-people-fill"></i></a>
    <a href="orders.php" data-bs-toggle="tooltip" title="Orders"><i class="bi bi-bag-plus-fill"></i></a>
    <a href="reports.php" data-bs-toggle="tooltip" title="Reports"><i class="bi bi-bar-chart-fill"></i></a>
    <a href="developers.php" data-bs-toggle="tooltip" title="Developers"><i class="bi bi-code-square"></i></a>
    <a href="about.php" data-bs-toggle="tooltip" title="About System"><i class="bi bi-info-circle-fill"></i></a>
    <a href="ml_dashboard.php" data-bs-toggle="tooltip" title="ML Dashboard" style="color:#a78bfa !important; opacity:1 !important;">
        <i class="bi bi-cpu-fill"></i>
        <span class="nav-label" style="color:#a78bfa;">ML</span>
    </a>
    
    <div style="width: 1px; height: 25px; background: rgba(255,255,255,0.2); margin: 0 5px;"></div>
    <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#logoutModal" data-bs-toggle="tooltip" title="End Session">
        <i class="bi bi-power"></i>
        <span class="nav-label">LOGOUT</span>
    </a>
</div>

<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content pod border-0" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(20px);">
      <div class="modal-body text-center p-5">
        <div class="display-4 text-danger mb-4"><i class="bi bi-exclamation-circle"></i></div>
        <h3 class="fw-bold">Sign Out?</h3>
        <p class="text-muted small">Confirm that you wish to end your current session.</p>
        <div class="d-flex gap-3 justify-content-center mt-4">
          <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
          <a href="logout.php" class="btn btn-dark rounded-pill px-4 fw-bold">Logout</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="bento-container">
