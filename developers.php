<?php include 'session.php'; include 'header.php'; ?>

<div class="row g-4">
    <div class="col-12">
        <div class="pod text-center py-5">
            <h1 class="display-4 fw-800">Developers of the Smart<span class="text-primary">OS</span></h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Meet the students of Laguna State Polytechnic University who created the SmartOS.
            </p>
        </div>
    </div>

    <div class="col-md-4 text-center">
        <div class="pod h-100">
            <div class="profile-container mb-4 mx-auto">
                <img src="assets/img/palejon_v2.jpg" alt="Rodelio Jr. B. Palejon" class="developer-img">
            </div>
            <h3 class="fw-bold mb-1">Rodelio Jr. B. Palejon</h3>
            <p class="text-primary fw-600 mb-3">Systems & Logic</p>
            <p class="text-muted small">
                Focused on creating seamless connections between users and their data, ensuring every click feels intuitive and every process stays secure.
            </p>
        </div>
    </div>

    <div class="col-md-4 text-center">
        <div class="pod h-100">
            <div class="profile-container mb-4 mx-auto">
                <img src="assets/img/arazo_v2.jpg" alt="Blessie Q. Arazo" class="developer-img">
            </div>
            <h3 class="fw-bold mb-1">Blessie Q. Arazo</h3>
            <p class="text-primary fw-600 mb-3">UI/UX Design</p>
            <p class="text-muted small">
                The bridge between raw code and the human eye. Obsessed with clean layouts, Bento grids, and the perfect glass-morphic finish.
            </p>
        </div>
    </div>

    <div class="col-md-4 text-center">
        <div class="pod h-100">
            <div class="profile-container mb-4 mx-auto">
                <img src="assets/img/eubanas_v2.jpg" alt="Ann Janet S. Eubanas" class="developer-img">
            </div>
            <h3 class="fw-bold mb-1">Ann Janet S. Eubanas</h3>
            <p class="text-primary fw-600 mb-3">Database Security</p>
            <p class="text-muted small">
                Dedicated to maintaining the integrity of every record. He ensures that behind the beautiful interface lies a rock-solid, high-performance engine.
            </p>
        </div>
    </div>

    <div class="col-12 text-center mt-5">
        <p class="text-muted">Curious about the tech stack? Explore the <a href="about.php" class="text-primary fw-bold text-decoration-none">About System</a> page.</p>
    </div>
</div>

<style>
    .profile-container {
        width: 140px;
        height: 140px;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border: 3px solid #fff;
        background: #f8fafc;
    }
    .developer-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<?php include 'footer.php'; ?>
