<?php
/**
 * Khareed Becho Function Library
 * 
 * This file contains all the utility functions used throughout the Khareed Becho application.
 * Functions are organized by category: Database, Pagination, Category/Subcategory, Area/Subarea.
 *
 * @author Khareed Becho Team
 * @version 1.0
 */

// Include database connection
require_once("connection.php");

/**
 * ===============================
 * PAGINATION FUNCTIONS
 * ===============================
 */

/**
 * Generate pagination HTML for query results
 *
 * @param string $query SQL query to count total records
 * @param int $per_page Number of items per page
 * @param int $page Current page number
 * @param string $url Base URL for pagination links
 * @return string HTML pagination controls
 */
function pagination($query, $per_page = 10, $page = 1, $url = '?') {        
    global $con;
    $query = "SELECT COUNT(*) as `num` FROM {$query}";
    $result = $con->query($query);
    $row = $result->fetch_array();
    $total = $row['num'];
    $adjacents = "2"; 

    $page = ($page == 0 ? 1 : $page);  
    $start = ($page - 1) * $per_page;                                
    
    $prev = $page - 1;                            
    $next = $page + 1;
    $lastpage = ceil($total/$per_page);
    $lpm1 = $lastpage - 1;
    
    $pagination = "";
    if($lastpage > 1) {
        $pagination .= "<ul class='pagination'>";
        $pagination .= "<li class='details' style='margin-top:2px'>Page $page of $lastpage</li>";
        if ($lastpage < 7 + ($adjacents * 2)) {
            for ($counter = 1; $counter <= $lastpage; $counter++) {
                if ($counter == $page)
                    $pagination.= "<li><a class='current'>$counter</a></li>";
                else
                    $pagination.= "<li><a href='{$url}page=$counter'>$counter</a></li>";                    
            }
        } elseif($lastpage > 5 + ($adjacents * 2)) {
            if($page < 1 + ($adjacents * 2)) {        
                for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) {
                    if ($counter == $page)
                        $pagination.= "<li><a class='current'>$counter</a></li>";
                    else
                        $pagination.= "<li><a href='{$url}page=$counter'>$counter</a></li>";                    
                }
                $pagination.= "<li class='dot'>...</li>";
                $pagination.= "<li><a href='{$url}page=$lpm1'>$lpm1</a></li>";
                $pagination.= "<li><a href='{$url}page=$lastpage'>$lastpage</a></li>";        
            } elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) {
                $pagination.= "<li><a href='{$url}page=1'>1</a></li>";
                $pagination.= "<li><a href='{$url}page=2'>2</a></li>";
                $pagination.= "<li class='dot'>...</li>";
                for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) {
                    if ($counter == $page)
                        $pagination.= "<li><a class='current'>$counter</a></li>";
                    else
                        $pagination.= "<li><a href='{$url}page=$counter'>$counter</a></li>";                    
                }
                $pagination.= "<li class='dot'>..</li>";
                $pagination.= "<li><a href='{$url}page=$lpm1'>$lpm1</a></li>";
                $pagination.= "<li><a href='{$url}page=$lastpage'>$lastpage</a></li>";        
            } else {
                $pagination.= "<li><a href='{$url}page=1'>1</a></li>";
                $pagination.= "<li><a href='{$url}page=2'>2</a></li>";
                $pagination.= "<li class='dot'>..</li>";
                for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) {
                    if ($counter == $page)
                        $pagination.= "<li><a class='current'>$counter</a></li>";
                    else
                        $pagination.= "<li><a href='{$url}page=$counter'>$counter</a></li>";                    
                }
            }
        }
        
        if ($page < $counter - 1) { 
            $pagination.= "<li><a href='{$url}page=$next'>Next</a></li>";
            $pagination.= "<li><a href='{$url}page=$lastpage'>Last</a></li>";
        } else {
            $pagination.= "<li><a class='current'>Next</a></li>";
            $pagination.= "<li><a class='current'>Last</a></li>";
        }
        $pagination.= "</ul>\n";        
    }

    return $pagination;
} 

/**
 * ===============================
 * CATEGORY FUNCTIONS
 * ===============================
 */

/**
 * Get all categories for display in a dropdown
 *
 * @return string HTML option elements for categories
 */
function category() {
    global $con;
    
    // Create select query for category table
    $create_query = "SELECT * FROM category ORDER BY categoryname ASC";
    // Send query to database table
    $send_query = $con->query($create_query);
    // Create null variable for while loop
    $option = "";
    // Fetch data from category table and loop all data in select box using while loop
    while($category = $send_query->fetch_array()) {
        $option .= "<option value='".$category["id"]."'>".$category["categoryname"]."</option>";
    }
    // Return $option variable to get all data from while loop
    return $option;
}

/**
 * Get all categories for display in a list
 *
 * @return void Outputs HTML list items directly
 */
function getCats() {
    global $con;
    $get_cats = "select * from category";
    $select = $con->query($get_cats);
    while($row = $select->fetch_array(MYSQLI_ASSOC)) {
        $cat_id = $row['id'];
        $cat_tittle = $row['categoryname'];
        echo "<li><a href='catWiseItems.php?id=".$cat_id."'> $cat_tittle </a><li>";
    }
}

/**
 * Populate subcategories based on selected category
 *
 * @return string HTML option elements for subcategories
 */
function populateSubcategory() {
    global $con;
    
    if(isset($_POST["action"]) && $_POST["action"] == "populateSubcategory") {
        // Get post data [categoryID] and put in a variable
        $categoryID = $_POST["categoryID"];
        // Create select query for subcategory table where relational column from category table
        $create_query = "SELECT * FROM subcategory WHERE categoryid='".$categoryID."' ORDER BY subcategoryname ASC";
        // Send query to database table
        $send_query = $con->query($create_query);    
        // Create null variable for while loop
        $option = "<option value='-1' class='rd-first'>Select subcategory</option>";
        // Fetch data from subcategory table and loop all data in select box using while loop
        while($subcategory = $send_query->fetch_array()) {
            $option .= "<option value='".$subcategory["id"]."'>".$subcategory["subcategoryname"]."</option>";
        }
        // Return $option variable to get all data from while loop
        return $option;
    }
}



/**
 * Get all areas for display in a dropdown
 *
 * @return string HTML option elements for areas
 */
function area() {
    global $con;
    
    // Create select query for area table
    $create_query = "SELECT * FROM area ORDER BY areaname ASC";
    // Send query to database table
    $send_query = $con->query($create_query);
    // Create null variable for while loop
    $option = "";
    // Fetch data from area table and loop all data in select box using while loop
    while($area = $send_query->fetch_array()) {
        $option .= "<option value='".$area["id"]."'>".$area["areaname"]."</option>";
    }
    // Return $option variable to get all data from while loop
    return $option;
}

/**
 * Populate subareas based on selected area
 *
 * @return string HTML option elements for subareas
 */
function populateSubarea() {
    global $con;
    
    if(isset($_POST["action"]) && $_POST["action"] == "populateSubarea") {
        // Get post data [areaID] and put in a variable
        $areaID = $_POST["areaID"];
        // Create select query for subarea table where relational column from area table
        $create_query = "SELECT * FROM subarea WHERE areaid='".$areaID."' ORDER BY subareaname ASC";
        // Send query to database table
        $send_query = $con->query($create_query);    
        // Create null variable for while loop
        $option = "<option value='-1' class='rd-first'>Select subarea</option>";
        // Fetch data from subarea table and loop all data in select box using while loop
        while($subarea = $send_query->fetch_array()) {
            $option .= "<option value='".$subarea["id"]."'>".$subarea["subareaname"]."</option>";
        }
        // Return $option variable to get all data from while loop
        return $option;
    }
}

// Process AJAX requests for subcategories and subareas
if(isset($_POST["action"]) && ($_POST["action"] == "populateSubcategory" || $_POST["action"] == "populateSubarea")) {
    if($_POST["action"] == "populateSubcategory") {
        echo populateSubcategory();
    } else {
        echo populateSubarea();
    }
}

/**
 * Sanitizes input data to prevent XSS and other attacks
 *
 * @param string $input The input to sanitize
 * @return string Sanitized input
 */
function sanitizeInput($input) {
    
    $input = trim($input);
    $input = strip_tags($input);
    
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    
    return $input;
}

/**
 * ===============================
 * AUTHENTICATION FUNCTIONS
 * ===============================
 */

/**
 * Check if user is logged in, optionally redirect to login page
 *
 * @param bool $redirect Whether to redirect to login page if not logged in
 * @param string $return_url URL to return to after login (optional)
 * @return bool True if user is logged in, false otherwise
 */
function checkUserLogin($redirect = true, $return_url = '') {
    // If user is not logged in
    if (!isset($_SESSION['user_id'])) {
        if ($redirect) {
            // If return URL is not provided, use the current page
            if (empty($return_url)) {
                $return_url = basename($_SERVER['PHP_SELF']);
                // Add query string if exists
                if (!empty($_SERVER['QUERY_STRING'])) {
                    $return_url .= '?' . $_SERVER['QUERY_STRING'];
                }
            }
            
            // Redirect to login page with return URL
            header("Location: login.php?redirect=" . urlencode($return_url));
            exit();
        }
        return false;
    }
    return true;
}

?>