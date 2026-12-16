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

$subareaId = isset($_GET['subareaid']) ? (int) $_GET['subareaid'] : 0;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$limit = 12;

$areaName = null;
$products = [];
$totalProducts = 0;
$totalPages = 1;
$dbError = false;

if ($subareaId > 0) {
    try {
        // Subarea display column is subareaname (see function/library.php);
        // select * and pick whichever name column exists so a schema
        // variant cannot fatal this page.
        $stmt = $con->prepare("SELECT * FROM subarea WHERE id = ?");
        $stmt->bind_param('i', $subareaId);
        $stmt->execute();
        $areaResult = $stmt->get_result();
        if ($areaResult && ($areaRow = $areaResult->fetch_assoc())) {
            $areaName = $areaRow['subareaname'] ?? $areaRow['name'] ?? null;
        }
        $stmt->close();

        // No expiredate filter: seed ads date from 2015.
        $countStmt = $con->prepare("SELECT COUNT(*) AS total FROM product WHERE approve = 1 AND COALESCE(status, 'active') = 'active' AND subareaid = ?");
        $countStmt->bind_param('i', $subareaId);
        $countStmt->execute();
        $countResult = $countStmt->get_result();
        if ($countResult && ($countRow = $countResult->fetch_assoc())) {
            $totalProducts = (int) $countRow['total'];
        }
        $countStmt->close();

        $totalPages = $totalProducts > 0 ? (int) ceil($totalProducts / $limit) : 1;
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $limit;

        $stmt = $con->prepare(
            "SELECT p.*, c.categoryname FROM product p
             LEFT JOIN category c ON c.id = p.categoryid
             WHERE p.approve = 1 AND COALESCE(p.status, 'active') = 'active' AND p.subareaid = ?
             ORDER BY p.adddate DESC, p.id DESC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param('iii', $subareaId, $limit, $offset);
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

$heading = $areaName ? 'Ads in ' . $areaName : 'Ads by Area';
$activeCategoryId = -1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo kb_e($heading); ?> - KhareedBecho</title>
    <?php include("template/head.php"); ?>
    <link href="css/pagination-bootstrap5.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php
include("include/header.php");
include("include/bannar.php");
include("include/search.php");
?>
<section id="content" class="py-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-light p-3 rounded shadow-sm">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="catWiseItems.php">All Ads</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo kb_e($areaName ?? 'Area'); ?></li>
            </ol>
        </nav>

        <h1 class="mb-4"><?php echo kb_e($heading); ?></h1>

        <div class="row g-4">
            <div class="col-12 col-md-3">
                <?php include("include/sidebar.php"); ?>
            </div>
            <div class="col-12 col-md-9">
                <?php if ($subareaId <= 0) { ?>
                    <div class="empty-state text-center py-5">
                        <h2 class="h4">No area selected</h2>
                        <p class="text-muted">Browse all ads, or post your own.</p>
                        <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
                        <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
                    </div>
                <?php } elseif ($dbError) { ?>
                    <div class="empty-state text-center py-5">
                        <h2 class="h4">We could not load these ads</h2>
                        <p class="text-muted">Something went wrong on our side. Please try again in a little while.</p>
                        <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
                        <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
                    </div>
                <?php } elseif (empty($products)) { ?>
                    <div class="empty-state text-center py-5">
                        <h2 class="h4">No ads in this area yet</h2>
                        <p class="text-muted">There are no approved ads here right now. Be the first to post one.</p>
                        <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
                        <a href="adspost.php" class="btn btn-warning">Post Your Ad</a>
                    </div>
                <?php } else { ?>
                    <div class="row g-4">
                        <?php foreach ($products as $product) { ?>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <?php kb_product_card($product); ?>
                            </div>
                        <?php } ?>
                    </div>
                    <?php if ($totalPages > 1) { ?>
                        <nav aria-label="Ads pages" class="mt-4">
                            <ul class="pagination justify-content-center flex-wrap">
                                <?php $baseQuery = 'areawiseProduct.php?subareaid=' . $subareaId . '&amp;page='; ?>
                                <li class="page-item<?php echo $page <= 1 ? ' disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo $baseQuery . max(1, $page - 1); ?>" aria-label="Previous page">Previous</a>
                                </li>
                                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                                    <li class="page-item<?php echo $i === $page ? ' active' : ''; ?>">
                                        <a class="page-link" href="<?php echo $baseQuery . $i; ?>"<?php echo $i === $page ? ' aria-current="page"' : ''; ?>><?php echo $i; ?></a>
                                    </li>
                                <?php } ?>
                                <li class="page-item<?php echo $page >= $totalPages ? ' disabled' : ''; ?>">
                                    <a class="page-link" href="<?php echo $baseQuery . min($totalPages, $page + 1); ?>" aria-label="Next page">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<?php include("include/footer.php"); ?>
<?php include("template/scripts.php"); ?>
</body>
</html>
