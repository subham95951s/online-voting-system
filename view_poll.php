<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$poll_id = (int)$_GET['id'] ?? 0;
if ($poll_id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Fetch poll
$stmt = $pdo->prepare("SELECT * FROM polls WHERE id = ?");
$stmt->execute([$poll_id]);
$poll = $stmt->fetch();
if (!$poll) {
    $_SESSION['error'] = 'Poll not found.';
    header('Location: dashboard.php');
    exit;
}

// Fetch options
$stmt = $pdo->prepare("SELECT * FROM poll_options WHERE poll_id = ?");
$stmt->execute([$poll_id]);
$options = $stmt->fetchAll();

// Check if user voted
$stmt = $pdo->prepare("SELECT option_id FROM user_votes WHERE user_id = ? AND poll_id = ?");
$stmt->execute([$_SESSION['user_id'], $poll_id]);
$voted_option_id = $stmt->fetchColumn();

// Calculate total votes
$total_votes = array_sum(array_column($options, 'votes'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($poll['title']); ?> - Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .progress { height: 25px; margin-bottom: 10px; }
        .vote-btn { transition: background 0.3s; }
        .vote-btn:hover { background: #0056b3 !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Voting System</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">Dashboard</a>
                <a class="nav-link" href="auth.php?action=logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title"><?php echo htmlspecialchars($poll['title']); ?></h2>
                <p class="card-text"><?php echo htmlspecialchars($poll['description'] ?: 'No description.'); ?></p>
                
                <?php if ($voted_option_id): ?>
                    <!-- Show Results -->
                    <h4>Results (Total Votes: <?php echo $total_votes; ?>)</h4>
                    <?php foreach ($options as $option): ?>
                        <div class="mb-3">
                            <strong><?php echo htmlspecialchars($option['option_text']); ?></strong>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo $total_votes > 0 ? ($option['votes'] / $total_votes * 100) : 0; ?>%;"
                                     role="progressbar"><?php echo $option['votes']; ?> votes (<?php echo $total_votes > 0 ? round(($option['votes'] / $total_votes * 100), 1) : 0; ?>%)</div>
                            </div>
                            <?php if ($option['id'] == $voted_option_id): ?>
                                <small class="text-success">You voted for this!</small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Voting Form -->
                    <form method="POST" action="vote.php?poll_id=<?php echo $poll_id; ?>">
                        <h4>Cast Your Vote</h4>
                        <?php foreach ($options as $option): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="option_id" id="opt<?php echo $option['id']; ?>" value="<?php echo $option['id']; ?>" required>
                                <label class="form-check-label" for="opt<?php echo $option['id']; ?>">
                                    <?php echo htmlspecialchars($option['option_text']); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                        <button type="submit" class="btn btn-success vote-btn">Vote</button>
                    </form>
                <?php endif; ?>

                <a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])) { echo '<script>alert("' . $_SESSION['success'] . '");</script>'; unset($_SESSION['success']); } ?>
    <?php if (isset($_SESSION['error'])) { echo '<script>alert("' . $_SESSION['error'] . '");</script>'; unset($_SESSION['error']); } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>