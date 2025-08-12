<?php
session_start();
include 'header.php';
include_once 'config/database.php';

// Lấy giỏ hàng
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart)) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name && $phone && $address) {
            // Tính tổng tiền
            $total_amount = 0;
            foreach ($cart as $item) {
                $total_amount += $item['price'] * $item['qty'];
            }
            // Tạo đơn hàng (sử dụng đúng tên cột bảng orders)
            $note = "Tên: $name\nSĐT: $phone\nĐịa chỉ: $address\nEmail: $email";
            $stmt = $conn->prepare('INSERT INTO orders (user_id, note, status, total, created_at) VALUES (?, ?, ?, ?, NOW())');
            $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            $stmt->execute([$user_id, $note, 'Preparing your order', $total_amount]);
        $order_id = $conn->lastInsertId();
        // Thêm sản phẩm vào đơn hàng
        $item_stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        foreach ($cart as $item) {
            $item_stmt->execute([$order_id, $item['id'], $item['qty'], $item['price']]);
        }
        // Xóa giỏ hàng
        unset($_SESSION['cart']);
        $success = true;
    } else {
        $error = 'Please enter all required information.';
    }
}
?>
<div class="container py-5">
  <h2 class="mb-4">Checkout</h2>
  <?php if (!empty($success)): ?>
    <div class="alert alert-success">Order placed successfully! Thank you.</div>
    <script>setTimeout(function(){ toastr.success('Order placed successfully!'); }, 300);</script>
    <div class="mt-4">
      <a href="order-status.php" class="btn btn-success btn-lg">My Orders</a>
      <div class="mt-2 text-muted">You can click this button to view the status of your recent order.</div>
    </div>
  <?php elseif (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>
  <?php if (empty($success)): ?>
  <form method="post" class="row g-3 mb-4">
    <div class="col-md-6">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Phone Number</label>
      <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="col-md-12">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control" required>
    </div>
    <div class="col-md-12">
      <label class="form-label">Email (optional)</label>
      <input type="email" name="email" class="form-control">
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-primary px-5">Place Order</button>
    </div>
  </form>
  <h4>Your Cart</h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php $total = 0; foreach ($cart as $item): $total += $item['price'] * $item['qty']; ?>
      <tr>
        <td><?php echo htmlspecialchars($item['name']); ?></td>
        <td><?php echo number_format($item['price'],0,',','.'); ?>₫</td>
        <td><?php echo $item['qty']; ?></td>
        <td><?php echo number_format($item['price'] * $item['qty'],0,',','.'); ?>₫</td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="3" class="text-end fw-bold">Total</td>
        <td class="fw-bold text-danger"><?php echo number_format($total,0,',','.'); ?>₫</td>
      </tr>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
