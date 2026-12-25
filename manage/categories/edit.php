<?php

require_once "../config/config.php";
require_once "../inc/header.php";

// Get Category ID
$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: index.php?error=invalid");
    exit;
}

// Get Category
$sql = "SELECT * FROM categories WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$category = $stmt->fetch();

if (!$category) {
    header("Location: index.php");
    exit;
}

$error = "";

// Update Category
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_category"])) {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "") {

        $error = "Category name is required!";

    } else {

        $sql = "UPDATE categories
                SET name = ?, description = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $name,
            $description,
            $id
        ]);

        header("Location: categories.php");
        exit;
    }

    // Keep entered values if validation fails
    $category["name"] = $name;
    $category["description"] = $description;
}



?>

<div class="container">
    <div class="py-4">

        <!-- Page Title -->

        <div class="d-flex justify-content-between align-items-center
                pb-3 mb-4 border-bottom">

            <h1 class="h2">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Category
            </h1>

            <a href="categories.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

        </div>


        <!-- Edit Category Form -->

        <div class="card shadow-sm">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    Update Category Information
                </h5>

            </div>

            <div class="card-body">

                <form method="POST">

                    <!-- Category Name -->

                    <div class="mb-3">

                        <label for="categoryName" class="form-label">
                            Category Name *
                        </label>

                        <input type="text" class="form-control" id="categoryName" name="name"
                            value="<?= htmlspecialchars($category["name"]) ?>" required>

                    </div>


                    <!-- Category Description -->

                    <div class="mb-3">

                        <label for="categoryDescription" class="form-label">
                            Description
                        </label>

                        <textarea class="form-control" id="categoryDescription" name="description"
                            rows="4"><?= htmlspecialchars($category["description"] ?? "") ?></textarea>

                    </div>


                    <!-- Buttons -->

                    <button type="submit" name="update_category" class="btn btn-primary">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Category

                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>
<?php require_once "../inc/footer.php"; ?>