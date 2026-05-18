<?php
require_once 'components/pdo.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

// 1. UPDATE FUNCTIONALITY (Handle Form Submission)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    if (!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare("UPDATE posts SET title = :title, content = :content WHERE id = :id");
        
        if ($stmt->execute([':title' => $title, ':content' => $content, ':id' => $id])) {
            header("Location: index.php?msg=Post updated successfully");
            exit();
        }
    }
}

// 2. FETCH CURRENT DATA TO FILL IN THE FORM
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Edit Post UI</h4>
                <a href="index.php" class="btn btn-sm btn-light">Back</a>
            </div>
            <div class="card-body">
                
                <form action="edit.php?id=<?php echo $id; ?>" method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Post Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea name="content" id="content" rows="5" class="form-control" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Save Updates</button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>