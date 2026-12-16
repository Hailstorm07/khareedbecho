<?php
// Render at most once: some pages include this footer directly and also
// include template/scripts.php, which includes it again.
if (!empty($GLOBALS['kb_footer_rendered'])) {
    return;
}
$GLOBALS['kb_footer_rendered'] = true;
$kbFooterLoggedIn = !empty($_SESSION['user_id']) || !empty($_SESSION['user_name']);
?>
<footer class="footer mt-5 py-4 bg-primary text-white">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <img src="assets/images/khareed-becho-logo-white.svg?v=2" alt="KhareedBecho" class="footer-logo mb-3" style="max-height: 48px; width: auto;">
                <p class="mb-2">KhareedBecho is a marketplace exclusively for IGNTU students to buy and sell used items within the campus community.</p>
            </div>
            <div class="col-md-4">
                <h5 class="mb-2">Quick Links</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                    <li class="mb-1"><a href="catWiseItems.php" class="text-white text-decoration-none">Browse Items</a></li>
                    <li class="mb-1"><a href="adspost.php" class="text-white text-decoration-none">Post an Ad</a></li>
                    <?php if ($kbFooterLoggedIn) { ?>
                        <li class="mb-1"><a href="profile.php" class="text-white text-decoration-none">My Profile</a></li>
                        <li class="mb-1"><a href="logout.php" class="text-white text-decoration-none">Log Out</a></li>
                    <?php } else { ?>
                        <li class="mb-1"><a href="login.php" class="text-white text-decoration-none">Login</a></li>
                        <li class="mb-1"><a href="usersingup.php" class="text-white text-decoration-none">Sign Up</a></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-2">Contact Us</h5>
                <p class="mb-1">Have questions or suggestions? Reach out to us!</p>
                <p class="mb-1"><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:contact@khareedbecho.com" class="text-white text-decoration-none">contact@khareedbecho.com</a></p>
            </div>
        </div>
        <hr class="my-3 border-light">
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> KhareedBecho. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
