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
if (!function_exists('kb_avatar_src')) {
    function kb_avatar_src($image) {
        $image = trim((string) ($image ?? ''));
        if ($image === '' || strpos(basename($image), 'default-avatar.') === 0) {
            return 'images/default-avatar.png';
        }
        return kb_image_src($image);
    }
}
if (!function_exists('kb_product_card')) {
    function kb_product_card($row) {
        $id = (int) $row['id'];
        $title = (string) ($row['title'] ?? 'Untitled');
        $price = number_format((float) ($row['price'] ?? 0));
        ?>
        <article class="card product-card h-100 shadow-sm">
            <a href="itemDetails.php?details=<?php echo $id; ?>" aria-label="View details for <?php echo kb_e($title); ?>">
                <img src="<?php echo kb_e(kb_image_src($row['image'] ?? '')); ?>" class="card-img-top product-card-img" alt="<?php echo kb_e($title); ?>" loading="lazy" onerror="this.onerror=null;this.src='images/placeholder.svg?v=2';">
            </a>
            <div class="card-body d-flex flex-column">
                <h3 class="card-title h6"><?php echo kb_e($title); ?></h3>
                <p class="fw-bold text-primary mb-3">&#8377;<?php echo kb_e($price); ?></p>
                <a href="itemDetails.php?details=<?php echo $id; ?>" class="btn btn-sm btn-outline-primary mt-auto align-self-start">View Details</a>
            </div>
        </article>
        <?php
    }
}

$productId = 0;
if (isset($_GET['details'])) {
    $productId = (int) $_GET['details'];
} elseif (isset($_GET['id'])) {
    $productId = (int) $_GET['id'];
}

$product = null;
$similarProducts = [];
$sellerProducts = [];
$dbError = false;

if ($productId > 0) {
    try {
        // p.* (not named migration columns) so this works before and
        // after the migration that adds status/additional_images/phone/
        // email; those keys are read with ?? below. The seller join only
        // names long-standing users columns; profile_picture is fetched
        // separately and tolerated if the column does not exist yet.
        // The previous version named u.profile_picture (and product
        // contact columns) directly: on a database without those
        // columns, mysqli (strict mode on PHP 8.1+) throws on prepare,
        // and the old custom exception handler turned that into the
        // generic "An error occurred" page. It also called
        // getImagePath()/basename() with possibly-null values.
        $stmt = $con->prepare(
            "SELECT p.*, c.categoryname, u.name AS user_name,
                    u.email AS user_email, u.phone AS user_phone
             FROM product p
             LEFT JOIN category c ON c.id = p.categoryid
             LEFT JOIN users u ON u.id = p.user_id
             WHERE p.id = ?"
        );
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && ($row = $result->fetch_assoc())) {
            $product = $row;
        }
        $stmt->close();

        if ($product !== null && !empty($product['user_id'])) {
            try {
                $picStmt = $con->prepare("SELECT profile_picture FROM users WHERE id = ?");
                $sellerIdForPic = (int) $product['user_id'];
                $picStmt->bind_param('i', $sellerIdForPic);
                $picStmt->execute();
                $picResult = $picStmt->get_result();
                if ($picResult && ($picRow = $picResult->fetch_assoc())) {
                    $product['user_profile_picture'] = $picRow['profile_picture'] ?? null;
                }
                $picStmt->close();
            } catch (Throwable $picError) {
                $product['user_profile_picture'] = null;
            }
        }

        if ($product !== null) {
            $categoryId = (int) ($product['categoryid'] ?? 0);
            if ($categoryId > 0) {
                $stmt = $con->prepare(
                    "SELECT p.*, c.categoryname FROM product p
                     LEFT JOIN category c ON c.id = p.categoryid
                     WHERE p.approve = 1 AND p.categoryid = ? AND p.id != ?
                     ORDER BY p.adddate DESC, p.id DESC LIMIT 4"
                );
                $stmt->bind_param('ii', $categoryId, $productId);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $similarProducts[] = $row;
                    }
                }
                $stmt->close();
            }

            $sellerId = (int) ($product['user_id'] ?? 0);
            if ($sellerId > 0) {
                $stmt = $con->prepare(
                    "SELECT p.*, c.categoryname FROM product p
                     LEFT JOIN category c ON c.id = p.categoryid
                     WHERE p.approve = 1 AND p.user_id = ? AND p.id != ?
                     ORDER BY p.adddate DESC, p.id DESC LIMIT 4"
                );
                $stmt->bind_param('ii', $sellerId, $productId);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $sellerProducts[] = $row;
                    }
                }
                $stmt->close();
            }
        }
    } catch (Throwable $e) {
        $dbError = true;
        $product = null;
    }
}

$pageTitle = $product !== null
    ? (string) ($product['title'] ?? 'Product Details') . ' - KhareedBecho'
    : 'Product Details - KhareedBecho';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo kb_e($pageTitle); ?></title>
    <?php include("template/head.php"); ?>
</head>
<body>
<?php
include("include/header.php");
include("include/bannar.php");
?>
<main class="container py-4">
    <?php if ($productId <= 0 || $dbError || $product === null) { ?>
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-light p-3 rounded shadow-sm">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="catWiseItems.php">All Ads</a></li>
                <li class="breadcrumb-item active" aria-current="page">Product Details</li>
            </ol>
        </nav>
        <div class="empty-state text-center py-5">
            <h1 class="h3"><?php echo $dbError ? 'We could not load this ad' : 'This ad could not be found'; ?></h1>
            <p class="text-muted">
                <?php echo $dbError
                    ? 'Something went wrong on our side. Please try again in a little while.'
                    : 'It may have been removed, or the link may be incorrect.'; ?>
            </p>
            <a href="catWiseItems.php" class="btn btn-primary me-2">Browse All Ads</a>
            <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
        </div>
    <?php } else { ?>
        <?php
        $title = (string) ($product['title'] ?? 'Untitled');
        $categoryId = (int) ($product['categoryid'] ?? 0);
        $categoryName = (string) ($product['categoryname'] ?? '');
        $price = number_format((float) ($product['price'] ?? 0));
        $condition = trim((string) ($product['condition'] ?? ''));
        $adType = trim((string) ($product['adtype'] ?? ''));
        $postDate = '';
        if (!empty($product['adddate']) && strtotime((string) $product['adddate']) !== false) {
            $postDate = date('j F Y', strtotime((string) $product['adddate']));
        }
        $sellerName = trim((string) ($product['user_name'] ?? ''));
        if ($sellerName === '') {
            $sellerName = 'Anonymous seller';
        }
        $sellerEmail = trim((string) ($product['email'] ?? ''));
        if ($sellerEmail === '') {
            $sellerEmail = trim((string) ($product['user_email'] ?? ''));
        }
        $sellerPhone = trim((string) ($product['phone'] ?? ''));
        if ($sellerPhone === '') {
            $sellerPhone = trim((string) ($product['user_phone'] ?? ''));
        }
        $mainImage = kb_image_src($product['image'] ?? '');

        $additionalImages = [];
        if (!empty($product['additional_images'])) {
            $decoded = json_decode((string) $product['additional_images'], true);
            if (is_array($decoded)) {
                foreach ($decoded as $extra) {
                    if (is_string($extra) && trim($extra) !== '') {
                        $additionalImages[] = kb_image_src($extra);
                    }
                }
            } elseif (is_string($product['additional_images'])) {
                $additionalImages[] = kb_image_src($product['additional_images']);
            }
        }
        $galleryImages = array_values(array_unique(array_merge([$mainImage], $additionalImages)));
        $isSold = isset($product['status']) && strtolower((string) $product['status']) === 'sold';
        ?>
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb bg-light p-3 rounded shadow-sm">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="catWiseItems.php">All Ads</a></li>
                <?php if ($categoryId > 0 && $categoryName !== '') { ?>
                    <li class="breadcrumb-item"><a href="catWiseItems.php?id=<?php echo $categoryId; ?>"><?php echo kb_e($categoryName); ?></a></li>
                <?php } ?>
                <li class="breadcrumb-item active" aria-current="page"><?php echo kb_e($title); ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <article class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="h2"><?php echo kb_e($title); ?></h1>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="h3 text-primary mb-0">&#8377;<?php echo kb_e($price); ?></span>
                            <?php if ($adType !== '') { ?>
                                <span class="badge bg-secondary"><?php echo kb_e(ucfirst($adType)); ?></span>
                            <?php } ?>
                            <?php if ($isSold) { ?>
                                <span class="badge bg-danger">Sold</span>
                            <?php } ?>
                        </div>

                        <img id="kb-main-image" src="<?php echo kb_e($mainImage); ?>" class="img-fluid rounded w-100 mb-3" alt="<?php echo kb_e($title); ?>" onerror="this.onerror=null;this.src='images/placeholder.svg?v=2';">

                        <?php if (count($galleryImages) > 1) { ?>
                            <div class="row g-2 mb-3" aria-label="Product image gallery">
                                <?php foreach ($galleryImages as $index => $galleryImage) { ?>
                                    <div class="col-3 col-md-2">
                                        <button type="button" class="btn p-0 w-100 kb-gallery-thumb" data-image="<?php echo kb_e($galleryImage); ?>" aria-label="Show product image <?php echo $index + 1; ?>">
                                            <img src="<?php echo kb_e($galleryImage); ?>" class="img-thumbnail w-100" alt="<?php echo kb_e($title); ?> image <?php echo $index + 1; ?>" loading="lazy" onerror="this.onerror=null;this.src='images/placeholder.svg?v=2';">
                                        </button>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>

                        <ul class="list-inline text-muted small mb-4">
                            <?php if ($categoryName !== '') { ?>
                                <li class="list-inline-item"><i class="fas fa-tag" aria-hidden="true"></i> <?php echo kb_e($categoryName); ?></li>
                            <?php } ?>
                            <?php if ($postDate !== '') { ?>
                                <li class="list-inline-item"><i class="fas fa-calendar-alt" aria-hidden="true"></i> Posted <?php echo kb_e($postDate); ?></li>
                            <?php } ?>
                            <?php if ($condition !== '') { ?>
                                <li class="list-inline-item"><i class="fas fa-tools" aria-hidden="true"></i> Condition: <?php echo kb_e(ucfirst($condition)); ?></li>
                            <?php } ?>
                        </ul>

                        <h2 class="h4">Description</h2>
                        <div class="bg-light rounded p-3 mb-4">
                            <?php echo nl2br(kb_e($product['description'] ?? '')); ?>
                        </div>

                        <h2 class="h4">Seller</h2>
                        <div class="d-flex align-items-center gap-3 bg-light rounded p-3">
                            <img src="<?php echo kb_e(kb_avatar_src($product['user_profile_picture'] ?? '')); ?>" class="rounded-circle" width="60" height="60" alt="Seller profile picture" style="object-fit: cover;" onerror="this.onerror=null;this.src='images/default-avatar.png';">
                            <div>
                                <p class="mb-1 fw-bold"><?php echo kb_e($sellerName); ?></p>
                                <?php if ($sellerEmail !== '' && !empty($_SESSION['user_id'])) { ?>
                                    <p class="mb-1 small"><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:<?php echo kb_e($sellerEmail); ?>"><?php echo kb_e($sellerEmail); ?></a></p>
                                <?php } ?>
                                <?php if ($sellerPhone !== '' && !empty($_SESSION['user_id'])) { ?>
                                    <p class="mb-0 small"><i class="fas fa-phone" aria-hidden="true"></i> <a href="tel:<?php echo kb_e($sellerPhone); ?>"><?php echo kb_e($sellerPhone); ?></a></p>
                                <?php } ?>
                                <?php if (empty($_SESSION['user_id'])) { ?>
                                    <p class="mb-0 small text-muted"><a href="login.php">Log in</a> to see seller contact details.</p>
                                <?php } elseif ($sellerEmail === '' && $sellerPhone === '') { ?>
                                    <p class="mb-0 small text-muted">No contact details provided for this ad.</p>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <img src="<?php echo kb_e(kb_avatar_src($product['user_profile_picture'] ?? '')); ?>" class="rounded-circle mb-2" width="80" height="80" alt="Seller profile picture" style="object-fit: cover;" onerror="this.onerror=null;this.src='images/default-avatar.png';">
                        <h2 class="h5 mb-3"><?php echo kb_e($sellerName); ?></h2>
                        <?php if ($sellerPhone !== '' && !empty($_SESSION['user_id'])) { ?>
                            <a href="tel:<?php echo kb_e($sellerPhone); ?>" class="btn btn-success w-100 mb-2"><i class="fas fa-phone-alt" aria-hidden="true"></i> Call Seller</a>
                        <?php } ?>
                        <?php if ($sellerEmail !== '' && !empty($_SESSION['user_id'])) { ?>
                            <a href="mailto:<?php echo kb_e($sellerEmail); ?>?subject=<?php echo kb_e(rawurlencode('Inquiry about ' . $title)); ?>" class="btn btn-primary w-100 mb-2"><i class="fas fa-envelope" aria-hidden="true"></i> Email Seller</a>
                        <?php } ?>
                        <?php if (empty($_SESSION['user_id'])) { ?>
                            <a href="login.php" class="btn btn-primary w-100 mb-2">Log in to Contact Seller</a>
                        <?php } ?>
                        <a href="catWiseItems.php" class="btn btn-outline-secondary w-100">Browse All Ads</a>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h5"><i class="fas fa-shield-alt" aria-hidden="true"></i> Safety Tips</h2>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Meet in a public place</li>
                            <li class="list-group-item">Check the item before paying</li>
                            <li class="list-group-item">Pay only after inspecting the item</li>
                            <li class="list-group-item">Never send money in advance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($similarProducts)) { ?>
            <section class="mt-5" aria-label="Similar products">
                <h2 class="h4 mb-3">Similar Products</h2>
                <div class="row g-4">
                    <?php foreach ($similarProducts as $similar) { ?>
                        <div class="col-6 col-md-3"><?php kb_product_card($similar); ?></div>
                    <?php } ?>
                </div>
            </section>
        <?php } ?>

        <?php if (!empty($sellerProducts)) { ?>
            <section class="mt-5" aria-label="More from this seller">
                <h2 class="h4 mb-3">More from this Seller</h2>
                <div class="row g-4">
                    <?php foreach ($sellerProducts as $sellerProduct) { ?>
                        <div class="col-6 col-md-3"><?php kb_product_card($sellerProduct); ?></div>
                    <?php } ?>
                </div>
            </section>
        <?php } ?>
    <?php } ?>
</main>
<?php include("include/footer.php"); ?>
<?php include("template/scripts.php"); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var mainImage = document.getElementById('kb-main-image');
    if (!mainImage) { return; }
    document.querySelectorAll('.kb-gallery-thumb').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            mainImage.src = thumb.getAttribute('data-image');
        });
    });
});
</script>
</body>
</html>
