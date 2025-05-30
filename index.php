<?php
session_start();
?>
<!DOCTYPE html>

<html lang="en">

<head>
    <title>Home - Khareed Becho</title>
    <?php include("template/head.php"); ?>
</head>

<body>

    <?php 
        
	    include ("function/area.php");
        include ("function/function.php");
		include ("include/header.php");
		include ("include/bannar.php");
		include ("include/search.php");
	?>

    <section id="hero" class="fade-in">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="hero-content fwhite">
                        <h1>Welcome to Khareed Becho</h1>
                        <h3>Buy and sell used items with ease</h3>
                        <p class="lead">The premier marketplace exclusively for IGNTU students</p>
                        <div class="hero-buttons">
                            <a href="catWiseItems.php?id=1" class="btn btn-primary btn-lg me-2">Browse Items</a>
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
                <div class="col-lg-3 col-md-6">
                    <div class="category-card h-100 shadow-sm">
                        <img src="./images/electronics-icon.svg" alt="Electronics" class="img-fluid">
                        <h4>Electronics</h4>
                        <p>Phones, laptops, and more</p>
                        <a href="catWiseItems.php?id=1" class="btn btn-primary btn-sm">View All</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card h-100 shadow-sm">
                        <img src="./images/books-icon.svg" alt="Books" class="img-fluid">
                        <h4>Books</h4>
                        <p>Textbooks and novels</p>
                        <a href="catWiseItems.php?id=2" class="btn btn-primary btn-sm">View All</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card h-100 shadow-sm">
                        <img src="./images/furniture-icon.svg" alt="Furniture" class="img-fluid">
                        <h4>Furniture</h4>
                        <p>Dorm and apartment essentials</p>
                        <a href="catWiseItems.php?id=3" class="btn btn-primary btn-sm">View All</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="category-card h-100 shadow-sm">
                        <img src="./images/vehicles-icon.svg" alt="Vehicles" class="img-fluid">
                        <h4>Vehicles</h4>
                        <p>Cars, bikes, and more</p>
                        <a href="catWiseItems.php?id=4" class="btn btn-primary btn-sm">View All</a>
                    </div>
                </div>
            </div>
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
                        <h4>Create an Account</h4>
                        <p>Sign up with your student email to join our community</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Post or Browse</h4>
                        <p>List your items for sale or find what you need</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Connect & Exchange</h4>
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
                    <h3>Do you have something to sell?</h3>
                    <h4>Post your ad on Khareed Becho today!</h4>
                    <a href="adspost.php" class="btn btn-warning btn-lg">Post Your Ad Now!</a>
                </div>
            </div>
        </div>
    </section>
    <?php include("template/scripts.php"); ?>
</body>
</html>