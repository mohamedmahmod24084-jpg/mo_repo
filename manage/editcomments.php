<?php
require_once 'config/config.php';
include 'inc/header.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {

    // Verify CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die("Invalid CSRF Token");
    }

    $id = (int) $_POST['id'];
    $action = $_POST['action'];

    if ($id > 0) {
        if ($action === 'approve') {
            $stmt = $conn->prepare(
                "UPDATE comments SET status = 'approved' WHERE id = ?"
            );
            $stmt->execute([$id]);

        } elseif ($action === 'reject') {
            $stmt = $conn->prepare(
                "UPDATE comments SET status = 'rejected' WHERE id = ?"
            );
            $stmt->execute([$id]);

        } elseif ($action === 'delete') {
            $stmt = $conn->prepare(
                "DELETE FROM comments WHERE id = ?"
            );
            $stmt->execute([$id]);
        }
    }

    header("Location: ../index.php?success=1");
    exit;
}

// Search and Filter
$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';

$sql = "
    SELECT c.*, p.title AS post_title
    FROM comments c
    LEFT JOIN posts p ON c.post_id = p.id
    WHERE 1=1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (c.name LIKE ? OR c.email LIKE ? OR c.comment LIKE ? OR p.title LIKE ?)";
    $keyword = "%$search%";
    $params = [$keyword, $keyword, $keyword, $keyword];
}

if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
    $sql .= " AND c.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY c.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistics
$total = $conn->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$pending = $conn->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn();
$approved = $conn->query("SELECT COUNT(*) FROM comments WHERE status = 'approved'")->fetchColumn();
$rejected = $conn->query("SELECT COUNT(*) FROM comments WHERE status = 'rejected'")->fetchColumn();

?>

<main class="col-md-10 col-lg-10 mx-auto px-md-4">

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="bi bi-chat-dots text-primary"></i>
                Comments Management
            </h2>
            <p class="text-muted mb-0">Manage and control all comments</p>
        </div>
    </div>

    <!-- Success Message -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Action completed successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Comments</p>
                        <h3 class="fw-bold"><?= $total ?></h3>
                    </div>
                    <i class="bi bi-chat-dots fs-1 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Pending</p>
                        <h3 class="fw-bold"><?= $pending ?></h3>
                    </div>
                    <i class="bi bi-clock fs-1 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Approved</p>
                        <h3 class="fw-bold"><?= $approved ?></h3>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Rejected</p>
                        <h3 class="fw-bold"><?= $rejected ?></h3>
                    </div>
                    <i class="bi bi-x-circle fs-1 text-danger"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Comments Table -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">All Comments</h5>
        </div>

        <div class="card-body">

            <!-- Search and Filter -->
            <form method="GET" class="row g-2 mb-4">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name, email, comment or post..."
                        value="<?= htmlspecialchars($search) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                        <i class="bi bi-search"></i> Search
                    </button>

                    <a href="../index.php" class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <!-- Table -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Comment</th>
                            <th>Post</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($comments)): ?>

                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-square fs-1 d-block mb-2"></i>
                                No comments found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($comments as $comment): ?>

                            <tr>

                                <td>#<?= (int)$comment['id'] ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($comment['name']) ?>
                                    </strong>

                                    <small class="d-block text-muted">
                                        <?= htmlspecialchars($comment['email'] ?? '') ?>
                                    </small>
                                </td>

                                <td style="min-width:200px; max-width:300px;">
                                    <?= htmlspecialchars(mb_substr($comment['comment'], 0, 80)) ?>
                                    <?= mb_strlen($comment['comment']) > 80 ? '...' : '' ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($comment['post_title'] ?? 'Deleted') ?>
                                </td>

                                <td>

                                    <?php
                                    $badges = [
                                        'approved' => 'success',
                                        'pending' => 'warning',
                                        'rejected' => 'danger'
                                    ];

                                    $badge = $badges[$comment['status']] ?? 'secondary';
                                    ?>

                                    <span class="badge bg-<?= $badge ?>">
                                        <?= htmlspecialchars(ucfirst($comment['status'])) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= date('M d, Y', strtotime($comment['created_at'])) ?>
                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <?php if ($comment['status'] !== 'approved'): ?>

                                            <form method="POST">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                                <input type="hidden" name="id" value="<?= (int)$comment['id'] ?>">
                                                <input type="hidden" name="action" value="approve">

                                                <button class="btn btn-sm btn-success" title="Approve">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                        <?php if ($comment['status'] !== 'rejected'): ?>

                                            <form method="POST">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                                <input type="hidden" name="id" value="<?= (int)$comment['id'] ?>">
                                                <input type="hidden" name="action" value="reject">

                                                <button class="btn btn-sm btn-warning" title="Reject">
                                                    Reject
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this comment?')">

                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$comment['id'] ?>">
                                            <input type="hidden" name="action" value="delete">

                                            <button class="btn btn-sm btn-danger" title="Delete">
                                                Delete
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</main>

<?php include 'inc/footer.php'; ?>