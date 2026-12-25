
<?php include 'inc/header.php'; ?>

<div class="container py-5">

    <!-- Dashboard Heading -->
    <div class="text-center mb-5">

        <h1 class="fw-bold text-dark">
            Admin <span class="text-warning">Dashboard</span>
        </h1>

        <p class="text-muted">
            Manage your restaurant website easily
        </p>

    </div>


    <div class="row g-4 justify-content-center">

        <!-- Posts Card -->
        <div class="col-lg-4 col-md-6">

            <div class="card bg-dark text-white border-0 shadow-lg rounded-4 h-100">

                <div class="card-body text-center p-5">

                    <div class="mb-4">
                        <i class="fas fa-newspaper fa-4x text-warning"></i>
                    </div>

                    <h3 class="fw-bold mb-3">Posts</h3>

                    <p class="text-white-50 mb-4">
                        Create, edit, delete and manage all restaurant posts.
                    </p>

                    <a href="posts/posts.php"
                       class="btn btn-warning w-100 fw-bold rounded-pill">

                        <i class="fas fa-arrow-right me-2"></i>
                        Manage Posts

                    </a>

                </div>

            </div>

        </div>


        <!-- Categories Card -->
        <div class="col-lg-4 col-md-6">

            <div class="card bg-dark text-white border-0 shadow-lg rounded-4 h-100">

                <div class="card-body text-center p-5">

                    <div class="mb-4">
                        <i class="fas fa-layer-group fa-4x text-warning"></i>
                    </div>

                    <h3 class="fw-bold mb-3">Categories</h3>

                    <p class="text-white-50 mb-4">
                        Add, edit, delete and organize restaurant categories.
                    </p>

                    <a href="categories/categories.php"
                       class="btn btn-warning w-100 fw-bold rounded-pill">

                        <i class="fas fa-arrow-right me-2"></i>
                        Manage Categories

                    </a>

                </div>

            </div>

        </div>


        <!-- Comments Card -->
        <div class="col-lg-4 col-md-6">

            <div class="card bg-dark text-white border-0 shadow-lg rounded-4 h-100">

                <div class="card-body text-center p-5">

                    <div class="mb-4">
                        <i class="fas fa-comments fa-4x text-warning"></i>
                    </div>

                    <h3 class="fw-bold mb-3">Comments</h3>

                    <p class="text-white-50 mb-4">
                        Review, approve and delete customer comments.
                    </p>

                    <a href="editcomments.php"
                       class="btn btn-warning w-100 fw-bold rounded-pill">

                        <i class="fas fa-arrow-right me-2"></i>
                        Manage Comments

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'inc/footer.php'; ?>
