<?php
session_start();
include 'header.php';
include_once 'config/database.php';

// Get user_id from session
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if (!$user_id) {
    echo '<div class="container py-5"><div class="alert alert-warning">You need to login to view order status.</div></div>';
    include 'footer.php';
    exit;
}

// Get user's order list
$stmt = $conn->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container py-5">
  <h2 class="mb-4">Check your order</h2>
  <?php if (empty($orders)): ?>
    <div class="alert alert-info">You have no orders.</div>
  <?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Order Code</th>
                <th>Note</th>
                <th>Status</th>
                <th>Total</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
              <td><?php echo htmlspecialchars($order['order_code'] ?? $order['id']); ?></td>
              <td><?php 
                // Convert note to English
                $note_en = $order['note'];
                $note_en = str_replace('Tên:', 'Name:', $note_en);
                $note_en = str_replace('SDT:', 'Phone:', $note_en);
                $note_en = str_replace('Địa chỉ:', 'Address:', $note_en);
                $note_en = str_replace('Email:', 'Email:', $note_en);
                echo nl2br(htmlspecialchars($note_en)); 
                ?></td>
              <td><span class="badge bg-info text-dark">
                <?php 
                  $status = $order['status'];
                  if ($status === 'Preparing your order') echo 'Preparing your order';
                  elseif ($status === 'Shipped') echo 'Shipped';
                  elseif ($status === 'Shipping') echo 'Shipping';
                  elseif ($status === 'Delivered') echo 'Delivered';
                  elseif ($status === 'Cancelled') echo 'Cancelled';
                  else echo htmlspecialchars($status);
                ?>
              </span></td>
              <td>$<?php echo number_format($order['total'], 2); ?></td>
              <td><?php echo htmlspecialchars($order['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
