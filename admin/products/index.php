<?php
// admin/products/index.php - Product management page
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';
// Fetch products with category
$stmt = $conn->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Manage Products</h2>
    <a href="add.php" class="btn btn-primary mb-3">Add Product</a>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Thumbnail</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $prod): ?>
                <tr>
                    <td><?php echo $prod['id']; ?></td>
                    <td><img src="../../assets/images/product-images/<?php echo htmlspecialchars($prod['thumbnail']); ?>" style="width:60px;height:60px;object-fit:cover" alt=""></td>
                    <td><?php echo htmlspecialchars($prod['name']); ?></td>
                    <td>$<?php echo number_format($prod['price'], 2); ?></td>
                    <td>
                        <?php if (!empty($prod['category_name'])): ?>
                            <a href="../categories/edit.php?id=<?php echo $prod['category_id']; ?>">
                                <?php echo htmlspecialchars($prod['category_name']); ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No category</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $prod['stock']; ?></td>
                    <td><?php echo $prod['created_at']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>
