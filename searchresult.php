<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Search Results - Khareed Becho</title>
    <?php include("template/head.php"); ?>
</head>

<body>

<?php 
    include ("function/area.php");
    include ("include/header.php");
    include ("include/bannar.php");
    include ("function/connection.php");
    include ("function/function.php");
?>

<!-- Enhanced Search Area -->
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10 text-center">
            <form method="POST" class="d-flex flex-wrap justify-content-center align-items-center gap-2 bg-white p-3 rounded shadow-sm" role="search" aria-label="Product search">
                <input type="text" name="name" class="form-control" style="max-width: 500px; font-size:1.1rem; border-radius:6px;" placeholder="Search by product name or category" aria-label="Search by product name or category" autocomplete="off">
                <button type="submit" name="submit" class="btn btn-primary px-4" style="background:#5000c9; border:none; font-weight:600;">Search All Categories</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-3 mb-4">
            <?php include ("include/sidebar.php"); ?>
        </div>
        <div class="col-md-7">
            <div class="search-results-wrapper bg-white rounded shadow-sm p-4 mb-4">
                <?php
                if(isset($_POST['submit'])){
                    $name = trim($_POST['name']);
                    if(empty($name)){
                        echo '<div class="alert alert-warning" role="alert">Please enter a search term.</div>';
                    } else {
                        $sele = "SELECT * FROM product WHERE title LIKE '%".$con->real_escape_string($name)."%' OR description LIKE '%".$con->real_escape_string($name)."%'";
                        $result = $con->query($sele);
                        if($result && $result->num_rows > 0){
                            $resultCount = $result->num_rows;
                            echo "<div class='mb-3 text-muted'><i class='fa fa-search me-2'></i>Found <strong>$resultCount</strong> " . ($resultCount == 1 ? "product" : "products") . " matching '<strong>" . htmlspecialchars($name) . "</strong>'</div>";
                            echo "<ul class='list-group mb-4 mx-auto' style='max-width: 800px;'>";
                            while($row = $result->fetch_array(MYSQLI_ASSOC)){
                                $title = htmlspecialchars($row['title']);
                                $desc = htmlspecialchars($row['description']);
                                $desc = strlen($desc) > 80 ? substr($desc,0,77).'...' : $desc;
                                $img = !empty($row['image']) ? 'images/'.htmlspecialchars($row['image']) : 'images/placeholder.svg';
                                echo "<li class='list-group-item d-flex align-items-center gap-3 py-3'>";
                                echo "<img src='$img' alt='$title' style='width:64px;height:64px;object-fit:cover;border-radius:8px;'>";
                                echo "<div class='flex-grow-1'>";
                                echo "<div class='fw-bold' style='color:#5000c9;font-size:1.08rem;'>$title</div>";
                                echo "<div class='text-muted small'>$desc</div>";
                                echo "</div>";
                                echo "<div class='text-end'>";
                                echo "<span class='fw-bold d-block mb-2' style='color:#333;font-size:1.08rem;'>₹".htmlspecialchars($row['price'])."</span>";
                                echo "<a href='itemDetails.php?details=".$row['id']."' class='btn btn-outline-primary btn-sm' style='border-color:#5000c9;color:#5000c9;font-weight:600;'>Details</a>";
                                echo "</div>";
                                echo "</li>";
                            }
                            echo "</ul>";
                        } else {
                            echo '<div class="alert alert-info" role="alert">
                                <i class="fa fa-info-circle me-2"></i>No products found matching <strong>"' . htmlspecialchars($name) . '"</strong>
                                <div class="mt-2 small">Try using different keywords or check for spelling errors.</div>
                            </div>';
                        }
                    }
                } else {
                    echo '<div class="alert alert-secondary" role="alert">
                        <i class="fa fa-search me-2"></i>Start your search by entering a product name or category above.
                        <div class="mt-2 small">You can search for products by name, description, or category.</div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<style>
    /* Card styling and hover effects */
    .product-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    .product-card:focus-within, .product-card:hover { 
        box-shadow: 0 8px 28px rgba(80,0,201,0.18) !important; 
        transform: translateY(-5px);
    }
    
    /* Button styling and hover effects */
    .btn-outline-primary {
        transition: all 0.25s ease;
        border-radius: 6px;
        padding: 0.4rem 1rem;
    }
    .btn-outline-primary:focus, .btn-outline-primary:hover { 
        background:#5000c9 !important; 
        color:#fff !important; 
        border-color:#5000c9 !important; 
        transform: scale(1.05);
    }
    
    /* Card content styling */
    .card-img-top {
        transition: all 0.5s ease;
    }
    .product-card:hover .card-img-top {
        transform: scale(1.03);
    }
    
    .footer {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
        margin-top: auto !important;
    }
    html, body {
        min-height: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
    }
    body > .container-fluid:last-of-type {
        flex: 1 0 auto;
    }
    
    @media (max-width: 767px) {
        .search-results-wrapper { padding: 1rem !important; }
        .card-img-top { height: 140px !important; }
        .row.g-4 { gap: 1rem !important; }
    }
    @media (max-width: 575px) {
        .search-results-wrapper { padding: 0.5rem !important; }
        .card-title { font-size: 1rem !important; }
        .card-text { font-size: 0.9rem !important; min-height: 40px !important; }
        .btn-outline-primary { font-size: 0.85rem; }
    }
</style>

<?php include("template/scripts.php"); ?>
