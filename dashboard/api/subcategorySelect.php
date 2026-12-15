<?php
require 'db_config.php';

// HTML table fragment + pagination for the manage page (changePagination()).
$recordsPerPage = 10;
$page = isset($_REQUEST['pageId']) ? (int) $_REQUEST['pageId'] : 1;
if ($page < 1) {
    $page = 1;
}
$totalRow = kb_fetch_one($con, "SELECT COUNT(*) AS total FROM subcategory");
$total = (int) ($totalRow['total'] ?? 0);
$lastPage = max(1, (int) ceil($total / $recordsPerPage));
if ($page > $lastPage) {
    echo 'No Data Found';
    exit;
}
$rows = kb_fetch_all(
    $con,
    "SELECT id, subcategoryname, categoryid, description, createdate FROM subcategory ORDER BY id ASC LIMIT ? OFFSET ?",
    'ii',
    [$recordsPerPage, ($page - 1) * $recordsPerPage]
);
if (!$rows) {
    echo 'No Data Found';
    exit;
}

$html = '<table border="1" cellpadding="2px" cellspacing="2px" width="90%" align="center" '
    . 'class="table table-striped table-bordered bootstrap-datatable datatable responsive">'
    . '<thead><tr><th>ID</th><th>Subcategory Name</th><th>Category ID</th><th>Category Description</th><th>Create Date</th><th>Action</th></tr></thead>';
foreach ($rows as $row) {
    $html .= '<tr>';
        $html .= '<td><span id="editsubcatid">' . htmlspecialchars((string) ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '</span></td>';
        $html .= '<td><span id="editsubcatname">' . htmlspecialchars((string) ($row['subcategoryname'] ?? ''), ENT_QUOTES, 'UTF-8') . '</span></td>';
        $html .= '<td><span id="editcatid">' . htmlspecialchars((string) ($row['categoryid'] ?? ''), ENT_QUOTES, 'UTF-8') . '</span></td>';
        $html .= '<td><span id="editsubcatdes">' . htmlspecialchars((string) ($row['description'] ?? ''), ENT_QUOTES, 'UTF-8') . '</span></td>';
        $html .= '<td><span id="editsubcatdate">' . htmlspecialchars((string) ($row['createdate'] ?? ''), ENT_QUOTES, 'UTF-8') . '</span></td>';
    $html .= '<td><button style="padding:0;" class="glyphicon glyphicon-edit icon-white btn btn-info editbtn" rid="'
        . (int) $row['id'] . '">&nbsp;Edit</button> '
        . '<button style="padding:0;" class="glyphicon glyphicon-trash icon-white btn btn-danger delbtn" rid="'
        . (int) $row['id'] . '">&nbsp;Delete</button></td></tr>';
}
$html .= '</table>';

if ($lastPage > 1) {
    $html .= "<span id='pagenumber'>$page</span><div class='pagination'>";
    $html .= $page > 1
        ? '<a href="#Page=' . ($page - 1) . '" onClick="changePagination(' . ($page - 1) . ');">&laquo; Previous&nbsp;&nbsp;</a>'
        : "<span class='disabled'>&laquo; Previous&nbsp;&nbsp;</span>";
    for ($i = 1; $i <= $lastPage; $i++) {
        $html .= $i === $page
            ? "<span class='current'>$i</span>"
            : '<a href="#Page=' . $i . '" onClick="changePagination(' . $i . ');">' . $i . '</a>';
    }
    $html .= $page < $lastPage
        ? '<a href="#Page=' . ($page + 1) . '" onClick="changePagination(' . ($page + 1) . ');">Next &raquo;</a>'
        : "<span class='disabled'>Next &raquo;</span>";
    $html .= '</div>';
}
echo $html;
?>
<style>
div.pagination { padding: 3px; margin: 3px; text-align: center; }
div.pagination a { padding: 2px 5px; margin: 2px; border: 1px solid #AAAADD; text-decoration: none; color: #000099; }
div.pagination span.current { padding: 2px 5px; margin: 2px; border: 1px solid #000099; font-weight: bold; background-color: #000099; color: #FFF; }
div.pagination span.disabled { padding: 2px 5px; margin: 2px; border: 1px solid #EEE; color: #DDD; }
#pagenumber { display: none; }
</style>
