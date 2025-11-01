<?php
require_once '../includes/config.php';
requireAdminAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Form Submission Results:</h3>";
    echo "<pre>";
    echo "POST Data:\n";
    print_r($_POST);
    echo "FILES Data:\n";
    print_r($_FILES);
    echo "</pre>";
    
    if (!empty($_POST['title'])) {
        try {
            $pdo = $GLOBALS['pdo'];
            $sql = "INSERT INTO movies (title, description, year, rating, duration, language, content_type, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                $_POST['title'],
                $_POST['description'],
                $_POST['year'],
                $_POST['rating'],
                $_POST['duration'],
                $_POST['language'],
                $_POST['content_type'],
                $_SESSION['admin_id']
            ]);
            
            if ($result) {
                echo "<p style='color: green;'>✅ Movie inserted successfully! ID: " . $pdo->lastInsertId() . "</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to insert movie</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Movie Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Simple Test Movie Form</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Title *</label>
            <input type="text" name="title" class="form-control" value="Test Movie <?php echo time(); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description *</label>
            <textarea name="description" class="form-control" required>Test Description</textarea>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Year *</label>
                    <input type="number" name="year" class="form-control" value="2024" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Rating *</label>
                    <input type="number" name="rating" class="form-control" value="7.5" step="0.1" required>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Duration *</label>
            <input type="text" name="duration" class="form-control" value="2h 0m" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Language *</label>
            <input type="text" name="language" class="form-control" value="English" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content Type *</label>
            <select name="content_type" class="form-select" required>
                <option value="original">Original</option>
                <option value="translated">Translated</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Test Movie</button>
    </form>
</body>
</html>