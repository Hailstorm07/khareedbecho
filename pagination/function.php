<?php
/**
 * Bootstrap 5 Pagination Function
 * Creates a responsive, accessible pagination component using Bootstrap 5 classes
 */
function pagination($con, $query, $per_page = 10, $page = 1, $url = '?') {       
    // Get total records
    $query = "SELECT COUNT(*) as `num` FROM {$query}";
    $row = mysqli_fetch_array(mysqli_query($con, $query));
    $total = $row['num'];
    $adjacents = "2"; 

    // Calculate pagination values
    $page = ($page == 0 ? 1 : $page);  
    $start = ($page - 1) * $per_page;                               
    $prev = $page - 1;                           
    $next = $page + 1;
    $lastpage = ceil($total/$per_page);
    $lpm1 = $lastpage - 1;
    
    $pagination = "";
    if($lastpage > 1) { 
        // Start pagination container with Bootstrap 5 classes
        $pagination .= "<nav aria-label='Page navigation' id='pagingg'>";
        $pagination .= "<ul class='pagination pagination-responsive justify-content-center'>";
        
        // Add page info as accessible text
        $pagination .= "<li class='page-item disabled d-none d-md-block'><span class='page-link'>Page $page of $lastpage</span></li>";
        
        // Previous button
        if($page > 1) {
            $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$prev' aria-label='Previous'><span aria-hidden='true'>&laquo;</span></a></li>";
        } else {
            $pagination .= "<li class='page-item disabled'><span class='page-link'><span aria-hidden='true'>&laquo;</span></span></li>";
        }
        
        // Page numbers
        if($lastpage < 7 + ($adjacents * 2)) { 
            // Not enough pages to bother breaking it up
            for($counter = 1; $counter <= $lastpage; $counter++) {
                if($counter == $page) {
                    $pagination .= "<li class='page-item active' aria-current='page'><span class='page-link'>$counter</span></li>";
                } else {
                    $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$counter'>$counter</a></li>";
                }
            }
        } elseif($lastpage > 5 + ($adjacents * 2)) {
            // Enough pages to hide some
            
            // Near beginning, only hide later pages
            if($page < 1 + ($adjacents * 2)) {
                for($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) {
                    if($counter == $page) {
                        $pagination .= "<li class='page-item active' aria-current='page'><span class='page-link'>$counter</span></li>";
                    } else {
                        $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$counter'>$counter</a></li>";
                    }
                }
                $pagination .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$lpm1'>$lpm1</a></li>";
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$lastpage'>$lastpage</a></li>";
            }
            // In middle, hide some front and some back
            elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) {
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=1'>1</a></li>";
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=2'>2</a></li>";
                $pagination .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
                
                for($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) {
                    if($counter == $page) {
                        $pagination .= "<li class='page-item active' aria-current='page'><span class='page-link'>$counter</span></li>";
                    } else {
                        $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$counter'>$counter</a></li>";
                    }
                }
                
                $pagination .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$lpm1'>$lpm1</a></li>";
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$lastpage'>$lastpage</a></li>";
            }
            // Near end, only hide early pages
            else {
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=1'>1</a></li>";
                $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=2'>2</a></li>";
                $pagination .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
                
                for($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) {
                    if($counter == $page) {
                        $pagination .= "<li class='page-item active' aria-current='page'><span class='page-link'>$counter</span></li>";
                    } else {
                        $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$counter'>$counter</a></li>";
                    }
                }
            }
        }
        
        // Next and Last buttons
        if($page < $counter - 1) { 
            $pagination .= "<li class='page-item'><a class='page-link' href='{$url}page=$next' aria-label='Next'><span aria-hidden='true'>&raquo;</span></a></li>";
            $pagination .= "<li class='page-item d-none d-sm-block'><a class='page-link' href='{$url}page=$lastpage'>Last</a></li>";
        } else {
            $pagination .= "<li class='page-item disabled'><span class='page-link'><span aria-hidden='true'>&raquo;</span></span></li>";
            $pagination .= "<li class='page-item disabled d-none d-sm-block'><span class='page-link'>Last</span></li>";
        }
        
        $pagination .= "</ul>";
        $pagination .= "</nav>";
    }
    
    return $pagination;
} 
?>