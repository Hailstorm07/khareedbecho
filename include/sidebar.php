<?php
// Category sidebar, populated from the database.
// Expects $con (mysqli) when available and, optionally,
// $activeCategoryId (0 = "All Ads", -1/unset = nothing active).
$kbSidebarActive = isset($activeCategoryId) ? (int) $activeCategoryId : -1;
$kbSidebarCategories = [];
if (isset($con) && $con instanceof mysqli) {
    try {
        $kbSidebarResult = $con->query("SELECT id, categoryname FROM category ORDER BY id ASC");
        if ($kbSidebarResult) {
            while ($kbSidebarRow = $kbSidebarResult->fetch_assoc()) {
                $kbSidebarCategories[] = $kbSidebarRow;
            }
        }
    } catch (Throwable $kbSidebarError) {
        $kbSidebarCategories = [];
    }
}
?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white py-3">
        <h4 class="m-0 h5">All Categories</h4>
    </div>
    <div class="card-body p-0">
        <nav class="list-group list-group-flush" aria-label="Categories">
            <a href="catWiseItems.php" class="list-group-item list-group-item-action<?php echo $kbSidebarActive === 0 ? ' active' : ''; ?>"<?php echo $kbSidebarActive === 0 ? ' aria-current="page"' : ''; ?>>All Ads</a>
            <?php foreach ($kbSidebarCategories as $kbSidebarCategory) { ?>
                <?php $kbSidebarId = (int) $kbSidebarCategory['id']; ?>
                <a href="catWiseItems.php?id=<?php echo $kbSidebarId; ?>" class="list-group-item list-group-item-action<?php echo $kbSidebarActive === $kbSidebarId ? ' active' : ''; ?>"<?php echo $kbSidebarActive === $kbSidebarId ? ' aria-current="page"' : ''; ?>><?php echo htmlspecialchars((string) $kbSidebarCategory['categoryname'], ENT_QUOTES, 'UTF-8'); ?></a>
            <?php } ?>
        </nav>
    </div>
</div>
