<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$role = getUserRole($pdo);

// Fetch polls
$stmt = $pdo->prepare("SELECT p.id, p.title, p.description, p.created_at, u.username as creator 
                       FROM polls p JOIN users u ON p.created_by = u.id 
                       ORDER BY p.created_at DESC");
$stmt->execute();
$polls = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: scale(1.02); }
        .poll-card { margin-bottom: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Voting System</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo ucfirst($role); ?>)</span>
                <?php if ($role == 'admin'): ?>
                    <a class="nav-link" href="create_poll.php">Create Poll</a>
                <?php endif; ?>
                <a class="nav-link" href="auth.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['success'])) { echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>'; unset($_SESSION['success']); } ?>
        <?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>

        <h2>Available Polls</h2>
        <?php if (empty($polls)): ?>
            <p class="text-muted">No polls yet. <?php if ($role == 'admin') echo '<a href="create_poll.php">Create one!</a>'; ?></p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($polls as $poll): ?>
                    <div class="col-md-6">
                        <div class="card poll-card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($poll['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($poll['description'] ?: 'No description.'); ?></p>
                                <p class="text-muted small">Created by: <?php echo htmlspecialchars($poll['creator']); ?> on <?php echo $poll['created_at']; ?></p>
                                <a href="view_poll.php?id=<?php echo $poll['id']; ?>" class="btn btn-primary">View Poll</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>