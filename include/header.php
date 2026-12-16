<?php
$kbLoggedIn = !empty($_SESSION['user_id']) || !empty($_SESSION['user_name']);
$kbUserName = isset($_SESSION['user_name']) ? (string) $_SESSION['user_name'] : '';
?>
<header id="header">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php" aria-label="KhareedBecho home">
                <img src="assets/images/khareed-becho-logo-white.svg?v=2" alt="KhareedBecho" class="logo-img" style="height: 40px; width: auto;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home" aria-hidden="true"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catWiseItems.php"><i class="fas fa-tags" aria-hidden="true"></i> All Ads</a>
                    </li>
                </ul>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <?php if ($kbLoggedIn) { ?>
                        <?php if ($kbUserName !== '') { ?>
                            <span class="user-welcome text-white">Welcome, <?php echo htmlspecialchars($kbUserName, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php } ?>
                        <a href="profile.php" class="btn btn-outline-light" aria-label="My Profile"><i class="fas fa-user-circle" aria-hidden="true"></i> My Profile</a>
                        <a href="logout.php" class="btn btn-outline-secondary" aria-label="Log Out"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> Log Out</a>
                    <?php } else { ?>
                        <a href="login.php" class="btn btn-outline-secondary" aria-label="Log In"><i class="fas fa-sign-in-alt" aria-hidden="true"></i> Log In</a>
                        <a href="usersingup.php" class="btn btn-outline-light" aria-label="Sign Up"><i class="fas fa-user-plus" aria-hidden="true"></i> Sign Up</a>
                    <?php } ?>
                    <a href="adspost.php" class="btn btn-warning" aria-label="Post Your Ad"><i class="fas fa-plus-circle" aria-hidden="true"></i> Post Your Ad</a>
                </div>
            </div>
        </div>
    </nav>
</header>
