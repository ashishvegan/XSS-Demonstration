<?php
$conn = new mysqli("localhost", "root", "", "xss_demo");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->query("CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT
)");
$example = isset($_GET['example']) ? $_GET['example'] : 'stored';
if ($example === 'stored' && $_SERVER["REQUEST_METHOD"] == "POST") {
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("INSERT INTO comments (content) VALUES (?)");
    $stmt->bind_param("s", $comment);
    $stmt->execute();
    $stmt->close();
}
$search = isset($_GET['search']) ? $_GET['search'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>XSS Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="mb-4">Web Security XSS Demo</h1>

    <form method="GET" class="mb-4">
        <label class="form-label">Choose XSS Example:</label>
        <select name="example" class="form-select mb-3" onchange="this.form.submit()">
            <option value="stored" <?php if($example==='stored') echo 'selected'; ?>>Stored XSS</option>
            <option value="reflected" <?php if($example==='reflected') echo 'selected'; ?>>Reflected XSS</option>
            <option value="dom" <?php if($example==='dom') echo 'selected'; ?>>DOM-based XSS</option>
        </select>
    </form>

    <?php if ($example === 'stored'): ?>
        <h2>Stored XSS</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <textarea class="form-control" name="comment" rows="3" placeholder="Your comment..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Post Comment</button>
                </form>
            </div>
        </div>

        <h4>All Comments</h4>
        <?php
        $result = $conn->query("SELECT * FROM comments");
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="alert alert-secondary">'.$row['content'].'</div>';
            }
        } else {
            echo '<p class="text-muted">No comments yet.</p>';
        }
        ?>

    <?php elseif ($example === 'reflected'): ?>
        <h2>Reflected XSS</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET">
                    <input type="hidden" name="example" value="reflected">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>

        <?php if ($search): ?>
            <p>You searched for: <?php echo $search; ?></p>
            <p>Raw output: <?php echo $search; ?></p>
        <?php endif; ?>

    <?php elseif ($example === 'dom'): ?>
        <h2>DOM-based XSS</h2>
        <div class="card mb-4">
            <div class="card-body">
                <p>Use this hash to load an external image:</p>
                <code>#&lt;img src="https://upload.wikimedia.org/wikipedia/commons/6/63/Wikipedia-logo.png"&gt;</code>

                <p>Or use this full link:</p>
                <code>http://localhost/webapps/XSS/xss.php?example=dom#&lt;img src="https://upload.wikimedia.org/wikipedia/commons/6/63/Wikipedia-logo.png"&gt;</code>

                <p class="mt-3">Output:</p>
                <div id="output"></div>
            </div>
        </div>

        <div id="output"></div>

<script>
  var hash = decodeURIComponent(location.hash.substring(1));
  document.getElementById('output').innerHTML = hash;
</script>



    <?php endif; ?>

</div>
</body>
</html>
