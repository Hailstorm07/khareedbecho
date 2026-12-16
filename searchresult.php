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

// Accept the GET form (name=...); fall back to the old POST field names
// so any stale form still works.
$searchTerm = '';
if (isset($_GET['name'])) {
    $searchTerm = trim((string) $_GET['name']);
} elseif (isset($_GET['q'])) {
    $searchTerm = trim((string) $_GET['q']);
} elseif (isset($_POST['name'])) {
    $searchTerm = trim((string) $_POST['name']);
}

$products = [];
$dbError = false;
$searched = $searchTerm !== '';

if ($searched) {
    try {
        // Escape LIKE wildcards so % and _ in the term match literally.
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $searchTerm);
        $pattern = '%' . $escaped . '%';
        // No expiredate filter: seed ads date from 2015.
        $stmt = $con->prepare(
            "SELECT p.*, c.categoryname FROM product p
             LEFT JOIN category c ON c.id = p.categoryid
             LEFT JOIN subcategory s ON s.id = p.subcategoryid
             WHERE p.approve = 1 AND COALESCE(p.status, 'active') = 'active'
               AND (p.title LIKE ? ESCAPE '\\\\'
                    OR p.description LIKE ? ESCAPE '\\\\'
                    OR c.categoryname LIKE ? ESCAPE '\\\\'
                    OR s.subcategoryname LIKE ? ESCAPE '\\\\')
             ORDER BY p.adddate DESC, p.id DESC
             LIMIT 60"
        );
        $stmt->bind_param('ssss', $pattern, $pattern, $pattern, $pattern);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        $stmt->close();
    } catch (Throwable $e) {
        $dbError = true;
        $products = [];
    }
}

$activeCategoryId = -1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $searched ? 'Search: ' . kb_e($searchTerm) . ' - KhareedBecho' : 'Search - KhareedBecho'; ?></title>
    <?php include("template/head.php"); ?>
</head>
<body>
<?php
include("include/header.php");
include("include/bannar.php");
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <form action="searchresult.php" method="get" class="d-flex flex-wrap justify-content-center align-items-center gap-2 bg-white p-3 rounded shadow-sm" role="search" aria-label="Product search">
                <label class="visually-hidden" for="kb-search-input">Search by product name or category</label>
                <input type="search" id="kb-search-input" name="name" class="form-control" style="max-width: 500px;" placeholder="Search by product name or category" aria-label="Search by product name or category" autocomplete="off" value="<?php echo kb_e($searchTerm); ?>">
                <button type="submit" class="btn btn-primary px-4" aria-label="Search all categories">Search All Categories</button>
            </form>
        </div>
    </div>
</div>

<div class="container mt-4">
    <div class="row g-4">
        <div class="col-12 col-md-3">
            <?php include("include/sidebar.php"); ?>
        </div>
        <div class="col-12 col-md-9">
            <?php if (!$searched) { ?>
                <div class="empty-state text-center py-5">
                    <h1 class="h4">Search KhareedBecho</h1>
                    <p class="text-muted">Enter a product name or category above, or browse everything.</p>
                    <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
                    <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
                </div>
            <?php } elseif ($dbError) { ?>
                <div class="empty-state text-center py-5">
                    <h1 class="h4">Search is unavailable right now</h1>
                    <p class="text-muted">Something went wrong on our side. Please try again in a little while.</p>
                    <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
                    <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
                </div>
            <?php } elseif (empty($products)) { ?>
                <div class="empty-state text-center py-5">
                    <h1 class="h4">No products found for &ldquo;<?php echo kb_e($searchTerm); ?>&rdquo;</h1>
                    <p class="text-muted">Try different keywords, check the spelling, or browse all ads.</p>
                    <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
                    <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
                </div>
            <?php } else { ?>
                <h1 class="h4 mb-3">Found <?php echo count($products); ?> <?php echo count($products) === 1 ? 'product' : 'products'; ?> matching &ldquo;<?php echo kb_e($searchTerm); ?>&rdquo;</h1>
                <div class="row g-4">
                    <?php foreach ($products as $product) { ?>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <?php kb_product_card($product); ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php include("include/footer.php"); ?>
<?php include("template/scripts.php"); ?>
</body>
</html>
