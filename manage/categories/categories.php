<?php

require_once '../config/config.php';
include '../inc/header.php';

// Add Category
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_category"])) {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "") {
        header("Location: index.php");
        exit;
    }

    $sql = "INSERT INTO categories (name, description)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $name,
        $description
    ]);

    header("Location: categories.php");
    exit;
}

// Get All Categories
$sql = "SELECT * FROM categories ORDER BY id DESC";

$stmt = $conn->query($sql);

$categories = $stmt->fetchAll();


?>

<div class="container">


        <!-- Page Title -->
        <div class="d-flex justify-content-between flex-wrap
                flex-md-nowrap align-items-center
                pb-2 mb-3 border-bottom">

            <h1 class="h2">
                <i class="fa-solid fa-tags"></i>
                Categories Management
            </h1>

        </div>

        <!-- Success/Error Messages -->

        <?php if (isset($_GET["success"])): ?>

        <div class="alert alert-success alert-dismissible fade show">
            Category added successfully!

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <?php endif; ?>

        <?php if (isset($_GET["error"])): ?>

        <div class="alert alert-danger alert-dismissible fade show">
            Category name is required!

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <?php endif; ?>


        <!-- Add Category Form -->

        <div class="card mb-4 shadow-sm">

            <div class="card-header">
                <h5 class="card-title mb-0">
                    Add New Category
                </h5>
            </div>

            <div class="card-body">

                <form method="POST" class="row g-3">

                    <div class="col-md-4">

                        <label for="categoryName" class="form-label">
                            Category Name *
                        </label>

                        <input type="text" class="form-control" id="categoryName" name="name"
                            placeholder="Enter category name" required>

                    </div>


                    <div class="col-md-6">

                        <label for="categoryDescription" class="form-label">
                            Description
                        </label>

                        <input type="text" class="form-control" id="categoryDescription" name="description"
                            placeholder="Enter category description">

                    </div>


                    <div class="col-md-2">

                        <label class="form-label">&nbsp;</label>

                        <button type="submit" class="btn btn-primary w-100" name="add_category">

                            <i class="fa-solid fa-plus-circle"></i>
                            Add

                        </button>

                    </div>

                </form>

            </div>

        </div>


        <!-- Categories Table -->

        <div class="card shadow-sm">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    All Categories
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped table-hover">

                        <thead class="table-dark">

                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (count($categories) > 0): ?>

                            <?php foreach ($categories as $category): ?>

                            <tr>

                                <td>
                                    <?= $category["id"] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($category["name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($category["description"] ?? "") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($category["created-at"]) ?>
                                </td>

                                <td>

                                    <a href="edit.php?id=<?= $category["id"] ?>" class="btn btn-warning btn-sm">

                                        <i class="fa-solid fa-pen"></i>
                                        Edit

                                    </a>


                                    <a href="delete.php?id=<?= $category["id"] ?>" class="btn btn-danger btn-sm">

                                        <i class="fa-solid fa-trash"></i>
                                        Delete

                                    </a>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                            <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center">
                                    No Categories Found
                                </td>
                            </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

   

</div>
<?php require_once "../inc/footer.php"; ?>