<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: index.php?msg=Invalid ID');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $conn->prepare('UPDATE categories SET name=? WHERE id=?');
        $stmt->execute([$name, $id]);
        header('Location: index.php?msg=Update successful');
        exit();
    } else {
        $msg = 'Please enter a category name';
    }
}
$stmt = $conn->prepare('SELECT * FROM categories WHERE id=?');
$stmt->execute([$id]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$cat) {
    header('Location: index.php?msg=Category does not exist');
    exit();
}
?>
<?php include '../admin_header.php'; ?>
<div class="container mt-4">
    <h2 class="mb-4">Edit Category</h2>
    <?php if (isset($msg)): ?>
      <div class="alert alert-danger"> <?php echo htmlspecialchars($msg); ?> </div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($cat['name']); ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
