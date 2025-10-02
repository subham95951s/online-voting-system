<?php
require_once 'config.php';

if (!isLoggedIn() || getUserRole($pdo) != 'admin') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $options = array_filter(array_map('trim', $_POST['options'])); // Array of options

    // Validation
    if (empty($title) || count($options) < 2 || strlen($title) > 255) {
        $_SESSION['error'] = 'Title required, at least 2 options, title max 255 chars.';
        header('Location: create_poll.php');
        exit;
    }

    // Remove empty options
    $options = array_filter($options, function($opt) { return !empty($opt); });
    if (count($options) < 2) {
        $_SESSION['error'] = 'At least 2 valid options required.';
        header('Location: create_poll.php');
        exit;
    }

    // Insert poll
    $stmt = $pdo->prepare("INSERT INTO polls (title, description, created_by) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $_SESSION['user_id']]);
    $poll_id = $pdo->lastInsertId();

    // Insert options
    $stmt = $pdo->prepare("INSERT INTO poll_options (poll_id, option_text) VALUES (?, ?)");
    foreach ($options as $opt) {
        $stmt->execute([$poll_id, $opt]);
    }

    $_SESSION['success'] = 'Poll created successfully!';
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Poll - Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .btn-custom { background: #007bff; border: none; }
        .btn-custom:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="text-center mb-4">Create New Poll</h2>
            <?php if (isset($_SESSION['error'])) { echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>'; unset($_SESSION['error']); } ?>
            <form method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label">Poll Title</label>
                    <input type="text" class="form-control" id="title" name="title" required maxlength="255">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description (Optional)</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                <div id="options-container">
                    <div class="option-row mb-2">
                        <input type="text" class="form-control d-inline-block w-75" name="options[]" placeholder="Option 1" required>
                        <button type="button" class="btn btn-danger btn-sm ms-2 remove-option" style="display:none;">Remove</button>
                    </div>
                    <div class="option-row mb-2">
                        <input type="text" class="form-control d-inline-block w-75" name="options[]" placeholder="Option 2" required>
                        <button type="button" class="btn btn-danger btn-sm ms-2 remove-option" style="display:none;">Remove</button>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary mb-3" id="add-option">Add Option</button>
                <button type="submit" class="btn btn-custom w-100">Create Poll</button>
            </form>
            <a href="dashboard.php" class="btn btn-outline-primary mt-3">Back to Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let optionCount = 2;
        document.getElementById('add-option').addEventListener('click', function() {
            const container = document.getElementById('options-container');
            const newRow = document.createElement('div');
            newRow.className = 'option-row mb-2';
            newRow.innerHTML = `<input type="text" class="form-control d-inline-block w-75" name="options[]" placeholder="Option ${++optionCount}" required>
                               <button type="button" class="btn btn-danger btn-sm ms-2 remove-option">Remove</button>`;
            container.appendChild(newRow);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-option')) {
                if (document.querySelectorAll('.option-row').length > 2) {
                    e.target.parentElement.remove();
                } else {
                    alert('At least 2 options required!');
                }
            }
        });
    </script>
</body>
</html>