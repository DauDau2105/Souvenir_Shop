<?php
// admin/users/index.php - User management page
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

// Fetch users
$stmt = $conn->query('SELECT * FROM users ORDER BY id DESC');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Manage Users</h2>
    <a href="add.php" class="btn btn-primary mb-3">Add User</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td>
                        <a href="../orders/index.php?user_id=<?php echo $user['id']; ?>">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </a>
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $user['id']; ?>">
                            <?php echo htmlspecialchars($user['role']); ?>
                        </a>
                    </td>
                    <td><?php echo isset($user['created_at']) ? $user['created_at'] : ''; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?');">Xóa</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>
