<div class="container sbar py-3">
    <div class="row g-3">
        <div class="col-md-12">
            <div class="search-bar">
                <form action="searchresult.php" method="get" role="search" aria-label="Product search">
                    <div class="input-group">
                        <label class="visually-hidden" for="kb-site-search">Search by product name or category</label>
                        <input type="search" id="kb-site-search" class="form-control larger-input" name="name" placeholder="Search by product name or category" aria-label="Search by product name or category" autocomplete="off" value="<?php echo isset($_GET['name']) ? htmlspecialchars((string) $_GET['name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                        <button type="submit" class="btn btn-info" aria-label="Search">
                            <i class="fas fa-search" aria-hidden="true"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
