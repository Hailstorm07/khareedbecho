<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Itemsasdasd</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <link href="pagination/css/pagination.css" rel="stylesheet" type="text/css" />
    <link href="pagination/css/A_green.css" rel="stylesheet" type="text/css" />
    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <!-- custom css -->
    <link rel="stylesheet" type="text/css" href="css/style.css">



</head>

<body>

<?php 
		include ("function/area.php");
		include ("include/header.php");
        include ("include/bannar.php");
		include ("function/connection.php");
    include ("function/function.php");
    
    // Include Firebase handler for URL detection
    if (file_exists('include/firebase-handler.php')) {
        require_once('include/firebase-handler.php');
    }
?> 
    
    

    <?php
	  		if(isset($_GET["subareaid"])) {
			$subareaid = $_GET["subareaid"];
			
	?>
    	    
<?php 
		include ("include/search.php");
 ?>
      
    <br>
    <section id="content">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h4>All Catagories</h4>
                    <ul>
                        <?php 
							getCats();
	?>
    </ul>				
                      
                   <ul>     
                        <?php	
							
							
							echo "<h4>All of Bangladesh</h4>";
							getArea();
                        ?>
                        
                    </ul>

  
                </div>
                
                <?php
     include("pagination/function.php");
 $page = (int) (!isset($_GET["page"]) ? 1 : $_GET["page"]);
    	$limit = 5; //if you want to dispaly 10 records per page then you have to change here
    	$startpoint = ($page * $limit) - $limit;
        $statement ="product where subareaid='".$subareaid."'"; //you have to pass your query over here
		$res=mysqli_query($con,"select * from product where subareaid='".$subareaid."' LIMIT {$startpoint},{$limit}") or die("eRROR");
		
		   echo "<div class='col-md-7'>";		
		   
		   // Add breadcrumb navigation
		   echo "<nav aria-label='breadcrumb'>";
		   echo "<ol class='breadcrumb'>";
		   echo "<li class='breadcrumb-item'><a href='index.php'>Home</a></li>";
		   
		   // Get area name for breadcrumb
		   $area_query = mysqli_query($con, "SELECT * FROM subarea WHERE id='$subareaid'") or die(mysqli_error($con));
		   if($area_row = mysqli_fetch_array($area_query)) {
			   $area_name = $area_row['name'];
			   echo "<li class='breadcrumb-item active' aria-current='page'>$area_name</li>";
		   }
		   
		   echo "</ol>";
		   echo "</nav>";
		   
			while($row=mysqli_fetch_array($res)){
				echo "<div class='media' style=' background-color: #99CCCC;
    border: 3px solid #009999;
    padding: 10px;'>";
				echo "<div class='media-left'>";
				// Check if image is a Firebase Storage URL or a local path
				if (!empty($row['image'])) {
                    if (function_exists('isFirebaseStorageUrl') && isFirebaseStorageUrl($row['image'])) {
                        // It's a Firebase URL - use the full URL
                        $imageSrc = $row['image'];
                        // Debug
                        error_log("Firebase URL detected in areawiseProduct: " . $imageSrc);
                    } else {
                        // Check if it's a full path or just a filename
                        if (strpos($row['image'], '/') === 0 || strpos($row['image'], 'images/') === 0) {
                            // It's already a path
                            $imageSrc = $row['image'];
                        } else {
                            // It's just a filename, prepend the path
                            $imageSrc = "images/".$row['image'];
                        }
                        // Debug
                        error_log("Local image path in areawiseProduct: " . $imageSrc);
                    }
                } else {
                    // No image set
                    $imageSrc = "images/placeholder.jpg";
                    error_log("No image found in areawiseProduct, using placeholder");
                }
				echo "<img class='media-object' src='".htmlspecialchars($imageSrc)."' onerror=\"this.onerror=null;this.src='images/placeholder.jpg';\">";
				echo "</div>";
			 	echo "<div class='media-body'>
				<h2>".$row['title']."</h2>
				<p>".$row['description']."</p>
				<h4>".$row['price']."</h4>
				<a href='itemDetails.php?id=".$row['id']."'><button class='btn btn-primary'>Details</button></a>
				</div>";
				echo "</div>";
				
			}
			echo "</div>";
?>
    
     <?php
echo "<div id='pagingg' class='text-center' >";
echo pagination($con,$statement,$limit,$page,$url='areawiseProduct.php?subareaid='.$subareaid.'&');
echo "</div>";
?>
            </div>
        </div>
    </section>  

    <?php include("include/footer.php"); ?>
    
    <!-- Bootstrap JS -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/modern.js"></script>
</body>

<?php } ?> 
</html>