<?php
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';
$msg = '';
// Process POST before including header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $descriptions = trim($_POST['descriptions']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $created_at = date('Y-m-d H:i:s');
    $updated_at = $created_at;
    // Process thumbnail
    $thumbnail = '';
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = 'thumb_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], '../../assets/images/product-images/' . $thumbnail);
    }
    // Add product
    $stmt = $conn->prepare('INSERT INTO products (name, price, descriptions, thumbnail, stock, category_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$name, $price, $descriptions, $thumbnail, $stock, $category_id, $created_at, $updated_at]);
    $product_id = $conn->lastInsertId();
    // Process additional images
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $i => $img_name) {
            if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                $img_file = 'img_' . time() . '_' . rand(1000,9999) . '_' . $i . '.' . $ext;
                move_uploaded_file($_FILES['images']['tmp_name'][$i], '../../assets/images/product-images/' . $img_file);
                $img_stmt = $conn->prepare('INSERT INTO product_images (image_url, product_id) VALUES (?, ?)');
                $img_stmt->execute([$img_file, $product_id]);
            }
        }
    }
    header('Location: index.php?msg=Product added successfully.');
    exit();
}
// Get category list
$cat_stmt = $conn->query('SELECT * FROM categories ORDER BY name ASC');
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
include '../admin_header.php';
?>
<div class="container mt-4">
    <h2 class="mb-4">Add New Product</h2>
    <?php if ($msg): ?>
      <div class="alert alert-danger"> <?php echo htmlspecialchars($msg); ?> </div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" required min="0" step="0.01">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="descriptions" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" required min="0">
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Thumbnail (Representative Image)</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Additional Images (can select multiple)</label>
            <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
        </div>
        <button type="submit" class="btn btn-success">Add Product</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
