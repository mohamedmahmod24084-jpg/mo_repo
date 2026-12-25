<?php
include 'config/config.php';
include 'inc/header.php';

// Get Categories
$stmt = $conn->query("
    SELECT * FROM categories
    ORDER BY name ASC
");
$categories = $stmt->fetchAll();

// Get Posts with Category Name
$stmt = $conn->query("
    SELECT 
        p.*,
        c.name AS category_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
");
$posts = $stmt->fetchAll();

// Prepare Comments Query
$comments_stmt = $conn->prepare("
    SELECT *
    FROM comments
    WHERE post_id = ? AND status = 'approved'
    ORDER BY created_at DESC
    LIMIT 3
");
?>

<!-- Hero Section -->
<section class="bg-dark text-white text-center py-5">
    <div class="container py-5">

        <h1 class="display-4 fw-bold">
            Welcome To <span class="text-warning">Mo-Restaurant</span>
        </h1>

        <p class="fs-5 text-white-50 mt-3">
            Delicious Food, Amazing Taste!
        </p>

        <a href="#meals" class="btn btn-warning btn-lg mt-3 fw-bold">
            Explore Our Meals
        </a>

    </div>
</section>


<!-- Categories Section -->

<!-- Categories Section -->
<section class="bg-black py-5">

    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5">

            <h2 class="text-white fw-bold display-6">
                Our <span class="text-warning">Categories</span>
            </h2>

            <p class="text-white-50">
                Explore our delicious food categories
            </p>

            <div class="bg-warning mx-auto rounded-pill" style="width: 70px; height: 4px;"></div>

        </div>


        <div class="row g-4 justify-content-center">

            <?php if (empty($categories)): ?>

            <div class="col-12 text-center">

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    No Categories Available.
                </div>

            </div>

            <?php else: ?>

            <?php foreach ($categories as $category): ?>

            <div class="col-lg-3 col-md-4 col-6">

                <div class="card bg-dark text-white text-center shadow-lg h-100 border border-secondary rounded-4">

                    <div class="card-body py-4">

                        <div class="mb-3">
                            <i class="fas fa-utensils fa-3x text-warning"></i>
                        </div>

                        <a href="#"class="card-title fw-bold text-warning text-decoration-none mb-3 d-block">

                            <?= htmlspecialchars($category['name']) ?>

                        </a>

                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                            Explore
                        </span>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

</section>



<!-- Posts Section -->
<section id="meals" class="bg-dark py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="text-white fw-bold display-6">
                Our <span class="text-warning">Meals</span>
            </h2>

            <p class="text-white-50">
                Discover our delicious meals
            </p>

        </div>

        <div class="row g-4">

            <?php if (empty($posts)): ?>

            <div class="col-12">

                <div class="alert alert-warning text-center py-5">
                    <i class="fas fa-utensils fa-3x mb-3"></i>
                    <h4>No Meals Available</h4>
                    <p class="mb-0">No meals available right now.</p>
                </div>

            </div>

            <?php else: ?>

            <?php foreach ($posts as $post): ?>

            <?php
                    // Get Approved Comments
                    $comments_stmt->execute([$post['id']]);
                    $post_comments = $comments_stmt->fetchAll();
                    ?>

            <div class="col-lg-4 col-md-6">

                <!-- Black Card -->
                <div class="card bg-black text-white h-100 shadow border border-secondary rounded-4 overflow-hidden">

                    <!-- Post Image -->
                    <?php if (!empty($post['image'])): ?>

                    <img src="manage/uploads/<?= htmlspecialchars($post['image']) ?>"
                        class="card-img-top w-100 object-fit-cover" height="220"
                        alt="<?= htmlspecialchars($post['title']) ?>">

                    <?php else: ?>

                    <img src="manage/uploads/6b096ed502a7c.jpg" class="card-img-top w-100 object-fit-cover" height="220"
                        alt="No Image">

                    <?php endif; ?>


                    <div class="card-body d-flex flex-column p-4">

                        <!-- Category -->
                        <div class="mb-3">

                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">

                                <i class="fas fa-tag me-1"></i>

                                <?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?>

                            </span>

                        </div>


                        <!-- Post Title -->
                        <h4 class="card-title fw-bold text-warning">

                            <?= htmlspecialchars($post['title']) ?>

                        </h4>


                        <!-- Post Content -->
                        <p class="card-text text-white-50">

                            <?= htmlspecialchars($post['content']) ?>


                        </p>


                        <!-- Comments Section -->
                        <div class="border-top border-secondary pt-3 mt-auto">

                            <h6 class="fw-bold text-white mb-3">

                                <i class="fas fa-comments text-warning me-2"></i>

                                Comments

                                <span class="badge bg-warning text-dark rounded-pill">

                                    <?= count($post_comments) ?>

                                </span>

                            </h6>


                            <?php if (empty($post_comments)): ?>

                            <p class="text-white-50 small">

                                No comments yet.

                            </p>

                            <?php else: ?>

                            <?php foreach ($post_comments as $comment): ?>

                            <div class="bg-dark border border-secondary rounded-3 p-3 mb-2">

                                <strong class="text-warning small">

                                    <i class="fas fa-user-circle me-1"></i>

                                    <?= htmlspecialchars($comment['name']) ?>

                                </strong>

                                <p class="text-white-50 small mb-0 mt-2">

                                    <?= htmlspecialchars($comment['comment']) ?>

                                </p>

                            </div>

                            <?php endforeach; ?>

                            <?php endif; ?>


                            <!-- View Post Button -->
                            <a href="comments/comments.php?id=<?= (int)$post['id'] ?>" class="btn btn-warning w-100 mt-3 fw-bold">

                                <i class="fas fa-comment-dots me-2"></i>

                                View / Add Comment

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

</section>


<?php
include 'inc/footer.php';
?>