
<?php
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check Admin Login
    if ($username === "admin" && $password === "12345") {

        $_SESSION['admin'] = $username;

        header("Location: index.php");
        exit();

    } else {

        $error = "Invalid Username or Password!";

    }
}

include 'inc/header.php';
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-4">

            <div class="card bg-dark text-white shadow-lg rounded-4 border-0">

                <div class="card-body p-4">

                    <div class="text-center mb-4">

                        <i class="fas fa-user-shield fa-3x text-warning mb-3"></i>

                        <h3 class="fw-bold text-warning">
                            Admin Login
                        </h3>

                        <p class="text-white-50">
                            Login to your dashboard
                        </p>

                    </div>

                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>

                    <?php endif; ?>

                    <form action="" method="POST">

                        <div class="mb-3">

                            <label class="form-label">Username</label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                value="admin"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label class="form-label">Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                value="12345"
                                required
                            >

                        </div>

                        <button type="submit" name="login"
                                class="btn btn-warning w-100 fw-bold">

                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'inc/footer.php'; ?>
