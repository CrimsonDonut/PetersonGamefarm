<?php
// Extracts the filename (e.g., "index.php", "about.php") from the current script path
$current_page = basename($_SERVER['SCRIPT_NAME']); 
?>

<nav class="navbar navbar-expand-lg navbar-dark py-3" id="custom-nav">
    <div class="container">
        <a class="navbar-brand d-flex flex-column" href="../public/index.php" id="navlogo">
            <span>PETERSON</span>
            <span class="ms-3">GAMEFARM</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav mx-auto">
                <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="../public/index.php">Home</a>
                <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="../public/about.php">About</a>
                <a class="nav-link <?php echo ($current_page == 'bloodlines.php') ? 'active' : ''; ?>" href="../public/bloodlines.php">Bloodlines</a>
                <a class="nav-link <?php echo ($current_page == 'videos.php') ? 'active' : ''; ?>" href="../public/videos.php">Videos</a>
                <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="../public/contact.php">Contact</a>
            </div>
            <div class="d-flex justify-content-center mt-3 mt-lg-0">
                <a href="../public/process-inquiry.php" class="btn btn-primary ms-lg-auto" role="button" id="inqr-btn">Inquire Now</a>
            </div>
        </div>
    </div>
</nav>

