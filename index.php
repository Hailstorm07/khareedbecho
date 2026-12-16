<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/function/connection.php';

if (!function_exists('kb_e')) {
    function kb_e($value) {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('kb_image_src')) {
    function kb_image_src($image) {
        $image = trim((string) ($image ?? ''));
        if ($image === '') {
            return 'images/placeholder.svg?v=2';
        }
        if (preg_match('#^https?://#i', $image)) {
            return $image;
        }
        $path = (strpos($image, 'images/') === 0 || strpos($image, '/') === 0) ? ltrim($image, '/') : 'images/' . $image;
        // Seeded listings reference image files that were never uploaded;
        // show the branded placeholder instead of a broken image.
        return file_exists(__DIR__ . '/' . $path) ? $path : 'images/placeholder.svg?v=2';
    }
}
if (!function_exists('kb_product_card')) {
    function kb_product_card($row) {
        $id = (int) $row['id'];
        $title = (string) ($row['title'] ?? 'Untitled');
        $description = trim((string) ($row['description'] ?? ''));
        if (strlen($description) > 120) {
            $description = substr($description, 0, 117) . '...';
        }
        $price = number_format((float) ($row['price'] ?? 0));
        $meta = [];
        if (!empty($row['categoryname'])) {
            $meta[] = (string) $row['categoryname'];
        }
        if (!empty($row['adddate']) && strtotime((string) $row['adddate']) !== false) {
            $meta[] = date('j M Y', strtotime((string) $row['adddate']));
        }
        if (!empty($row['condition'])) {
            $meta[] = 'Condition: ' . ucfirst((string) $row['condition']);
        }
        ?>
        <article class="card product-card h-100 shadow-sm">
            <a href="itemDetails.php?details=<?php echo $id; ?>" aria-label="View details for <?php echo kb_e($title); ?>">
                <img src="<?php echo kb_e(kb_image_src($row['image'] ?? '')); ?>" class="card-img-top product-card-img" alt="<?php echo kb_e($title); ?>" loading="lazy" onerror="this.onerror=null;this.src='images/placeholder.svg?v=2';">
            </a>
            <div class="card-body d-flex flex-column">
                <h3 class="card-title h5"><a class="text-decoration-none" href="itemDetails.php?details=<?php echo $id; ?>"><?php echo kb_e($title); ?></a></h3>
                <?php if ($description !== '') { ?>
                    <p class="card-text text-muted small"><?php echo kb_e($description); ?></p>
                <?php } ?>
                <p class="fw-bold text-primary mb-2">&#8377;<?php echo kb_e($price); ?></p>
                <?php if (!empty($meta)) { ?>
                    <p class="text-muted small mt-auto mb-3"><?php echo kb_e(implode(' · ', $meta)); ?></p>
                <?php } ?>
                <a href="itemDetails.php?details=<?php echo $id; ?>" class="btn btn-primary btn-sm align-self-start mt-auto">View Details</a>
            </div>
        </article>
        <?php
    }
}

// Latest approved ads. No expiredate filter: seed ads date from 2015.
$latestAds = [];
try {
    $stmt = $con->prepare(
        "SELECT p.*, c.categoryname FROM product p
         LEFT JOIN category c ON c.id = p.categoryid
         WHERE p.approve = 1 AND COALESCE(p.status, 'active') = 'active'
         ORDER BY p.adddate DESC, p.id DESC
         LIMIT 8"
    );
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $latestAds[] = $row;
        }
    }
    $stmt->close();
} catch (Throwable $e) {
    $latestAds = [];
}

// Category seed ids: 5 Electronics, 1 Books, 8 Home Appliance, 15 Vehicles.
$featuredCategories = [
    ['id' => 5, 'name' => 'Electronics', 'icon' => 'images/electronics-icon.svg', 'blurb' => 'Phones, laptops, and more'],
    ['id' => 1, 'name' => 'Books', 'icon' => 'images/books-icon.svg', 'blurb' => 'Textbooks and novels'],
    ['id' => 8, 'name' => 'Home Appliance', 'icon' => 'images/furniture-icon.svg', 'blurb' => 'Dorm and apartment essentials'],
    ['id' => 15, 'name' => 'Vehicles', 'icon' => 'images/vehicles-icon.svg', 'blurb' => 'Cars, bikes, and more'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home - KhareedBecho</title>
    <?php include("template/head.php"); ?>
</head>
<body>
<?php
include("include/header.php");
include("include/bannar.php");
?>

<section id="hero" class="fade-in">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="hero-content fwhite">
                    <h1>Welcome to KhareedBecho</h1>
                    <h2 class="h3">Buy and sell used items with ease</h2>
                    <p class="lead">The premier marketplace exclusively for IGNTU students</p>
                    <form action="searchresult.php" method="get" role="search" aria-label="Product search" class="d-flex justify-content-center align-items-center gap-2 flex-wrap my-4">
                        <label class="visually-hidden" for="kb-hero-search">Search by product name or category</label>
                        <input type="search" id="kb-hero-search" name="name" class="form-control" style="max-width: 480px;" placeholder="Search by product name or category" aria-label="Search by product name or category" autocomplete="off">
                        <button type="submit" class="btn btn-info" aria-label="Search"><i class="fas fa-search" aria-hidden="true"></i> Search</button>
                    </form>
                    <div class="hero-buttons">
                        <a href="catWiseItems.php" class="btn btn-primary btn-lg me-2">Browse Items</a>
                        <a href="adspost.php" class="btn btn-warning btn-lg">Post Your Ad</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="categories" class="fade-in py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2>Browse Categories</h2>
                <p>Find exactly what you're looking for</p>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredCategories as $featured) { ?>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card h-100 shadow-sm text-center">
                        <img src="<?php echo kb_e($featured['icon']); ?>" alt="<?php echo kb_e($featured['name']); ?>" class="img-fluid">
                        <h3 class="h4"><?php echo kb_e($featured['name']); ?></h3>
                        <p><?php echo kb_e($featured['blurb']); ?></p>
                        <a href="catWiseItems.php?id=<?php echo (int) $featured['id']; ?>" class="btn btn-primary btn-sm" aria-label="View all <?php echo kb_e($featured['name']); ?> ads">View All</a>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="text-center mt-4">
            <a href="catWiseItems.php" class="btn btn-outline-primary">All Ads</a>
        </div>
    </div>
</section>

<section id="latest-ads" class="latest-ads fade-in py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2>Latest Ads</h2>
                <p class="text-muted">Sample listings shown for demonstration — post your own ad to sell on campus.</p>
                <p>The newest items posted by students</p>
            </div>
        </div>
        <?php if (empty($latestAds)) { ?>
            <div class="empty-state text-center py-4">
                <p class="text-muted">No ads have been posted yet. Be the first to sell something.</p>
                <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
            </div>
        <?php } else { ?>
            <div class="row g-4">
                <?php foreach ($latestAds as $ad) { ?>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <?php kb_product_card($ad); ?>
                    </div>
                <?php } ?>
            </div>
            <div class="text-center mt-4">
                <a href="catWiseItems.php" class="btn btn-primary">Browse All Ads</a>
            </div>
        <?php } ?>
    </div>
</section>

<section id="how-it-works" class="fade-in py-5">
    <div class="container fwhite">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2>How It Works</h2>
                <p>Buying and selling made simple</p>
            </div>
        </div>
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="step-card h-100">
                    <div class="step-number">1</div>
                    <h3 class="h4">Create an Account</h3>
                    <p>Sign up with your student email to join our community</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card h-100">
                    <div class="step-number">2</div>
                    <h3 class="h4">Post or Browse</h3>
                    <p>List your items for sale or find what you need</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card h-100">
                    <div class="step-number">3</div>
                    <h3 class="h4">Connect &amp; Exchange</h3>
                    <p>Meet on campus to complete your transaction</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section fade-in">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h2 class="h3">Do you have something to sell?</h2>
                <p class="h4">Post your ad on KhareedBecho today!</p>
                <a href="adspost.php" class="btn btn-warning btn-lg">Post Your Ad Now!</a>
            </div>
        </div>
    </div>
</section>
<?php include("include/footer.php"); ?>
<?php include("template/scripts.php"); ?>
</body>
</html>
