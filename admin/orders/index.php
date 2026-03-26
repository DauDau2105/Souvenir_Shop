<?php
// admin/orders/index.php - Order management page
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';
// Process order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
  $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
  $stmt->execute([$_POST['status'], $_POST['order_id']]);
}

// Filter by user if user_id is set
$where = '';
$params = [];
if (isset($_GET['user_id']) && is_numeric($_GET['user_id'])) {
    $where = 'WHERE o.user_id = ?';
    $params[] = (int)$_GET['user_id'];
}
$sql = 'SELECT o.*, u.name as username FROM orders o LEFT JOIN users u ON o.user_id = u.id ' . $where . ' ORDER BY o.id DESC';
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Manage Orders</h2>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
                echo $_SESSION['success_message']; 
                unset($_SESSION['success_message']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php 
                echo $_SESSION['error_message']; 
                unset($_SESSION['error_message']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo $order['id']; ?></td>
                    <td>
                        <a href="../users/edit.php?id=<?php echo $order['user_id']; ?>">
                            <?php echo htmlspecialchars($order['username']); ?>
                        </a>
                    </td>
                    <td><?php echo number_format($order['total'], 0, ',', '.'); ?>$</td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td>
                      <form method="post" style="display:inline-block;">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <select name="status" onchange="this.form.submit()">
                          <?php
                          $statuses = ['Preparing', 'Shipped', 'In Transit', 'Delivered'];
                          foreach ($statuses as $s) {
                            echo '<option value="'.htmlspecialchars($s).'"'.($order['status']==$s?' selected':'').'>'.htmlspecialchars($s).'</option>';
                          }
                          ?>
                        </select>
                      </form>
                    </td>
                    <td><?php echo $order['created_at']; ?></td>
                    <td>
                        <a href="view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">View</a>
                        <a href="delete.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>
