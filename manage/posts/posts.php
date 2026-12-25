<?php

require_once "../config/config.php";
require_once "../inc/header.php";

// Get Categories
$stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

// Get Posts
$stmt = $conn->query("
    SELECT p.*, c.name AS category_name 
    FROM posts p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.id DESC
");
$posts = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?? '';

    $image = '';

    // Upload Image
    if (!empty($_FILES['image']['name'])) {

        $fileName = basename($_FILES['image']['name']);
        $tmpName = $_FILES['image']['tmp_name'];

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($extension, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {

            $newFileName = uniqid() . '.' . $extension;

            if (move_uploaded_file($tmpName, '../uploads/' . $newFileName)) {
                $image = $newFileName;
            }
        }
    }

    // Insert Post
    $stmt = $conn->prepare("
        INSERT INTO posts (title, content, image, category_id)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([$title, $content, $image, $category_id]);

    header("Location: posts.php");
    exit;
}



?>

<div class="container">
    <div class="py-4">

        <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">

            <h1 class="h2">
                <i class="fa-solid fa-plus-circle"></i>
                Add New Post
            </h1>

            <a href="posts.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

        </div>

        <!-- Add Post Form -->
        <div class="card shadow-sm mb-5">

            <div class="card-header">
                <h5 class="mb-0">Post Information</h5>
            </div>

            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">

                        <label class="form-label">Post Title *</label>

                        <input type="text" name="title" class="form-control"
                            value="<?= htmlspecialchars($_POST["title"] ?? "") ?>" placeholder="Enter post title"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Category *</label>

                        <select name="category_id" class="form-select" required>

                            <option value="">Select Category</option>

                            <?php foreach ($categories as $category): ?>

                            <option value="<?= $category["id"] ?>"
                                <?= (($_POST["category_id"] ?? "") == $category["id"]) ? "selected" : "" ?>>
                                <?= htmlspecialchars($category["name"]) ?>
                            </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Post Content *</label>

                        <textarea name="content" class="form-control" rows="7" placeholder="Write your post..."
                            required><?= htmlspecialchars($_POST["content"] ?? "") ?></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Post Image</label>

                        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>

                        <small class="text-muted">
                            Allowed: JPG, PNG, WEBP - Maximum 2MB
                        </small>

                    </div>

                    <button type="submit" name="add_post" class="btn btn-success">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Post
                    </button>

                    <a href="posts.php" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

        <!-- Posts Table -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">All Posts</h5>
            </div>
            <div class="card-body">
                <?php if (empty($posts)): ?>
                <p class="text-muted text-center">No posts found.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Image</th>
                                <th>Content</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?= $post['id'] ?></td>
                                <td><?= htmlspecialchars($post['title']) ?></td>
                                <td><?= htmlspecialchars($post['category_name'] ?? 'No Category') ?></td>
                                <td>
                                    <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" alt="Post Image"
                                        class="img-thumbnail" style="width: 70px; height: 50px; object-fit: cover;">
                                </td>
                                <td>
                                    <?= htmlspecialchars($post['content']) ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-edit"></i>
                                        Edit
                                    </a>
                                    <a href="delete.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-danger">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php require_once "../inc/footer.php"; ?>