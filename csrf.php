<!-- index2.php -->
<?php
session_start();

// Simulate login
$_SESSION['user'] = 'Alice';

// Handle transfer if form submitted
if (isset($_POST['to']) && isset($_POST['amount'])) {
    $to = htmlspecialchars($_POST['to']);
    $amount = htmlspecialchars($_POST['amount']);
    echo "<div class='container mt-5'><div class='alert alert-success'>Transferred $$amount to $to</div></div>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bank Transfer</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h2 class="mb-0">Welcome, <?php echo $_SESSION['user']; ?></h2>
            </div>
            <div class="card-body">
                <form action="csrf.php" method="POST">
                    <div class="mb-3">
                        <label for="to" class="form-label">Send to:</label>
                        <input type="text" class="form-control" id="to" name="to" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount:</label>
                        <input type="number" class="form-control" id="amount" name="amount" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Transfer</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle (Optional for extra features) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
