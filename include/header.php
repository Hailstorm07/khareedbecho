<header id="header">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/images/khareed-becho-logo.svg" alt="Khareed Becho" class="logo-img" style="max-height: 40px; display: block !important; visibility: visible !important; opacity: 1 !important;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catWiseItems.php?id=1"><i class="fas fa-tags"></i> All Ads</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <?php if (isset($_SESSION['user_name'])) { ?>
                        <span class="me-3 user-welcome">Welcome, <?php echo $_SESSION['user_name']; ?></span>
                        <a href="profile.php" class="btn btn-outline-primary me-2"><i class="fas fa-user-circle"></i> My Profile</a>
                        <a href="logout.php" class="btn btn-outline-secondary me-2"><i class="fas fa-sign-out-alt"></i> Log Out</a>
                    <?php } else { ?>
                        <a href="login.php" class="btn btn-outline-secondary me-2"><i class="fas fa-sign-in-alt"></i> Log In</a>
                        <a href="usersingup.php" class="btn btn-outline-primary me-2"><i class="fas fa-user-plus"></i> Sign Up</a>
                    <?php } ?>
                    <a href="adspost.php" class="btn btn-warning"><i class="fas fa-plus-circle"></i> Post Your Ad</a>
                </div>
            </div>
        </div>
    </nav>
</header>
    