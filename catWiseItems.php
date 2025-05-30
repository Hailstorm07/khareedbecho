<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Category Items - Khareed Becho</title>
    <?php include("template/head.php"); ?>
    <!-- Additional page-specific CSS -->
    <link href="css/pagination-bootstrap5.css" rel="stylesheet" type="text/css" />
</head>

<body>

<?php 
		include ("function/area.php");
		include ("include/header.php");
        include ("include/bannar.php");
		include ("function/connection.php");
        
        // Include Firebase handler for URL detection
        if (file_exists('firebase-handler.php')) {
            require_once('firebase-handler.php');
        }
?> 
    
<?php
if(isset($_GET["id"])) {
    $pro_id = $_GET["id"];
    include ("include/search.php");
?>
      
<section id="content" class="py-4">
    <div class="container-responsive">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-responsive">
            <ol class="breadcrumb bg-light p-3 rounded shadow-sm">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <?php
                if(isset($_GET["id"])) {
                    $cat_id = $_GET["id"];
                    $cat_query = "SELECT categoryname FROM category WHERE id = '$cat_id'";
                    $cat_result = $con->query($cat_query);
                    if($cat_result && $cat_result->num_rows > 0) {
                        $cat_row = $cat_result->fetch_assoc();
                        echo "<li class=\"breadcrumb-item active\" aria-current=\"page\">{$cat_row['categoryname']}</li>";
                    }
                }
                ?>
            </ol>
        </nav>
        
        <div class="row g-4">
            <!-- Sidebar Categories -->
            <div class="col-12 col-md-3 mb-4">
                <div class="card card-responsive shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">All Categories</h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <?php 
                            $get_cats = "select * from category";
                            $select = $con->query($get_cats);
                            while($row = $select->fetch_array(MYSQLI_ASSOC)){
                                $cat_id = $row['id'];
                                $cat_tittle = $row['categoryname'];
                                $active_class = (isset($_GET["id"]) && $_GET["id"] == $cat_id) ? "active" : "";
                                echo "<li class='list-group-item {$active_class}'><a class='text-decoration-none d-block' href='catWiseItems.php?id=".$cat_id."'> $cat_tittle </a></li>";
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Product Listings -->
            <div class="col-12 col-md-9">
                <?php
                include("pagination/function.php");
                $page = (int) (!isset($_GET["page"]) ? 1 : $_GET["page"]);
                $limit = 5; // Number of records per page
                $startpoint = ($page * $limit) - $limit;
                $statement = "product where categoryid='".$pro_id."'"; 
                $res = mysqli_query($con, "select * from product where categoryid='".$pro_id."' LIMIT {$startpoint},{$limit}") or die("ERROR");
                
                if(mysqli_num_rows($res) > 0) {
                    while($row = mysqli_fetch_array($res)){
                        ?>
                        <div class="card mb-4 shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <?php
                                    // Check if image is a Firebase Storage URL or a local path
                                    if (!empty($row['image'])) {
                                        if (function_exists('isFirebaseStorageUrl') && isFirebaseStorageUrl($row['image'])) {
                                            // It's a Firebase URL - use the full URL
                                            $imageSrc = $row['image'];
                                            // Debug
                                            error_log("Firebase URL detected: " . $imageSrc);
                                        } else {
                                            // Check if it's a full path or just a filename
                                            if (strpos($row['image'], '/') === 0 || strpos($row['image'], 'images/') === 0) {
                                                // It's already a path
                                                $imageSrc = $row['image'];
                                            } else {
                                                // It's just a filename, prepend the path
                                                $imageSrc = "./images/" . $row['image'];
                                            }
                                            // Debug
                                            error_log("Local image path: " . $imageSrc);
                                        }
                                    } else {
                                        // No image set
                                        $imageSrc = "./images/placeholder.jpg";
                                        error_log("No image found, using placeholder");
                                    }
                                    ?>
                                    <img src="<?php echo htmlspecialchars($imageSrc); ?>" class="img-fluid rounded-start" alt="<?php echo htmlspecialchars($row['title']); ?>" style="width: 100%; height: 200px; object-fit: cover;" onerror="this.onerror=null;this.src='./images/placeholder.jpg';">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h3 class="card-title text-responsive"><?php echo $row['title']; ?></h3>
                                        <p class="card-text"><?php echo substr($row['description'], 0, 150); ?><?php echo (strlen($row['description']) > 150) ? '...' : ''; ?></p>
                                        <h4 class="text-primary mb-3"><?php echo $row['price']; ?></h4>
                                        <a href="itemDetails.php?details=<?php echo $row['id']; ?>" class="btn btn-primary btn-responsive">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='alert alert-info'>No products found in this category.</div>";
                }
                ?>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    <?php echo pagination($con, $statement, $limit, $page, $url='catWiseItems.php?id='.$pro_id.'&'); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php } else { ?>
    <section class="py-5">
        <div class="container-responsive">
            <div class="alert alert-warning">
                <h4>No category selected</h4>
                <p>Please select a category to view products.</p>
                <a href="index.php" class="btn btn-primary">Go to Homepage</a>
            </div>
        </div>
    </section>
<?php } ?>

<?php include("template/scripts.php"); ?>
</body>

</html>
