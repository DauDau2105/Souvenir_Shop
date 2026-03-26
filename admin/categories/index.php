<?php
// admin/categories/index.php - Category management page
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

// Fetch categories
$stmt = $conn->query('SELECT * FROM categories ORDER BY id DESC');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Manage Categories</h2>
    <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success"> <?php echo htmlspecialchars($_GET['msg']); ?> </div>
    <?php endif; ?>
    <form method="post" action="add.php" class="mb-3 d-flex gap-2">
      <input type="text" name="name" class="form-control" placeholder="Category Name" required>
      <button type="submit" class="btn btn-primary">Add New</button>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>
