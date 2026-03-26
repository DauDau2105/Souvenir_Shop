<?php
// admin/orders/view.php - View order details
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    header('Location: index.php');
    exit();
}

// Fetch order details
$stmt = $conn->prepare('
    SELECT o.*, u.name as username, u.email as user_email, u.phone as user_phone, u.address as user_address
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
');
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Order not found.</div></div>';
    include '../admin_footer.php';
    exit();
}

// Fetch order items
$stmtItems = $conn->prepare('
    SELECT oi.*, p.name as product_name, p.thumbnail as product_thumbnail
    FROM order_items oi
    LEFT JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
');
$stmtItems->execute([$id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Order Details #<?php echo $order['id']; ?></h2>
        <a href="index.php" class="btn btn-secondary">Back to Orders</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone'] ?? 'N/A'); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($order['user_address'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Date:</strong> <?php echo $order['created_at']; ?></p>
                    <p>
                        <strong>Status:</strong> 
                        <span class="badge bg-<?php echo $order['status'] === 'Delivered' ? 'success' : ($order['status'] === 'Preparing' ? 'warning' : 'info'); ?>">
                            <?php echo htmlspecialchars($order['status']); ?>
                        </span>
                    </p>
                    <p><strong>Shipping Method:</strong> <?php echo htmlspecialchars($order['shipping_method'] ?? 'Standard'); ?></p>
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method'] ?? 'COD'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Order Items</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th width="10%">Image</th>
                        <th>Product</th>
                        <th width="15%" class="text-center">Price</th>
                        <th width="10%" class="text-center">Quantity</th>
                        <th width="15%" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($items) > 0): ?>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['product_thumbnail'])): ?>
                                    <img src="../../assets/images/product-images/<?php echo htmlspecialchars($item['product_thumbnail']); ?>" alt="Product" class="img-thumbnail" style="max-height: 50px;">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($item['product_name'] ?? 'Unknown Product'); ?></td>
                            <td class="text-center">$<?php echo number_format($item['price'], 2); ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-end">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No items found for this order.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end"><strong>Total Amount:</strong></td>
                        <td class="text-end text-danger"><strong>$<?php echo number_format($order['total'], 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include '../admin_footer.php'; ?>
