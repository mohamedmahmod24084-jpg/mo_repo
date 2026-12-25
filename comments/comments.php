
<?php
require_once '../config/config.php';

$post_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$post_id || $post_id <= 0) {
    exit("Invalid Post ID");
}

// Check Post Exists
$post_stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$post_stmt->execute([$post_id]);
$post = $post_stmt->fetch();

if (!$post) {
    exit("Post Not Found");
}

$error = "";

// Add Comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if (empty($name) || empty($email) || empty($comment)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email.";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO comments
            (post_id, name, email, comment, status)
            VALUES (?, ?, ?, ?, 'approved')
        ");

        $stmt->execute([$post_id, $name, $email, $comment]);

        header("Location: ../index.php?id=$post_id&success=1");
        exit;
    }
}

// Get Approved Comments
$comments_stmt = $conn->prepare("
    SELECT *
    FROM comments
    WHERE post_id = ? AND status = 'approved'
    ORDER BY created_at DESC
");

$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();

include '../inc/header.php';
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <!-- Post Title -->
            <div class="card bg-dark text-white border-0 shadow rounded-4 mb-4">

                <div class="card-body p-4">

                    <span class="badge bg-warning text-dark mb-3">
                        Restaurant Post
                    </span>

                    <h2 class="fw-bold text-warning">
                        <?= htmlspecialchars($post['title']) ?>
                    </h2>

                    <p class="text-white-50 mb-0">
                        <?= htmlspecialchars(mb_substr($post['content'], 0, 200)) ?>
                    </p>

                </div>

            </div>


            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>

                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>
                    Your comment has been added successfully!

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>

            <?php endif; ?>


            <!-- Comment Form -->
            <div class="card bg-dark text-white border-0 shadow rounded-4 mb-5">

                <div class="card-body p-4">

                    <h3 class="fw-bold text-warning mb-4">
                        <i class="fas fa-comment-dots me-2"></i>
                        Add Your Comment
                    </h3>

                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Your Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                    required
                                >

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">Your Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                    required
                                >

                            </div>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">Your Comment</label>

                            <textarea
                                name="comment"
                                class="form-control"
                                rows="4"
                                placeholder="Write your comment here..."
                                required
                            ><?= htmlspecialchars($_POST['comment'] ?? '') ?></textarea>

                        </div>


                        <button
                            type="submit"
                            name="add_comment"
                            class="btn btn-warning fw-bold px-4"
                        >

                            <i class="fas fa-paper-plane me-2"></i>
                            Post Comment

                        </button>

                    </form>

                </div>

            </div>


            <!-- Comments List -->
            <div class="card bg-dark text-white border-0 shadow rounded-4">

                <div class="card-body p-4">

                    <h3 class="fw-bold text-warning mb-4">

                        <i class="fas fa-comments me-2"></i>
                        Comments

                        <span class="badge bg-warning text-dark">
                            <?= count($comments) ?>
                        </span>

                    </h3>


                    <?php if (empty($comments)): ?>

                        <div class="text-center py-4">

                            <i class="far fa-comment-dots fa-3x text-warning mb-3"></i>

                            <h5>No Comments Yet</h5>

                            <p class="text-white-50">
                                Be the first to share your opinion!
                            </p>

                        </div>

                    <?php else: ?>

                        <?php foreach ($comments as $comment): ?>

                            <div class="bg-black border border-secondary rounded-3 p-3 mb-3">

                                <div class="d-flex align-items-center mb-2">

                                    <i class="fas fa-user-circle fa-2x text-warning me-3"></i>

                                    <div>

                                        <h6 class="fw-bold mb-0">
                                            <?= htmlspecialchars($comment['name']) ?>
                                        </h6>

                                        <small class="text-white-50">
                                            <?= htmlspecialchars($comment['created_at']) ?>
                                        </small>

                                    </div>

                                </div>


                                <p class="text-white-50 mb-0">
                                    <?= nl2br(htmlspecialchars($comment['comment'])) ?>
                                </p>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>

            <!-- Back Button -->
            <a href="../index.php" class="btn btn-outline-white mt-4">
                <i class="fas fa-arrow-left me-2"></i>
                Back To Home
            </a>

        </div>

    </div>

</div>

<?php include '../inc/footer.php'; ?>
