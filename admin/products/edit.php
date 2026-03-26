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
// Get product info
$stmt = $conn->prepare('SELECT * FROM products WHERE id=?');
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    header('Location: index.php?msg=Product does not exist');
    exit();
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $descriptions = trim($_POST['descriptions']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $updated_at = date('Y-m-d H:i:s');
    // Process thumbnail
    $thumbnail = $product['thumbnail'];
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        // Delete old thumbnail if exists
        if ($thumbnail && file_exists('../../assets/images/product-images/' . $thumbnail)) {
            unlink('../../assets/images/product-images/' . $thumbnail);
        }
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = 'thumb_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], '../../assets/images/product-images/' . $thumbnail);
    }
    // Update product
    $stmt = $conn->prepare('UPDATE products SET name=?, price=?, descriptions=?, thumbnail=?, stock=?, category_id=?, updated_at=? WHERE id=?');
    $stmt->execute([$name, $price, $descriptions, $thumbnail, $stock, $category_id, $updated_at, $id]);
    // Process adding new additional images
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $i => $img_name) {
            if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                $img_file = 'img_' . time() . '_' . rand(1000,9999) . '_' . $i . '.' . $ext;
                move_uploaded_file($_FILES['images']['tmp_name'][$i], '../../assets/images/product-images/' . $img_file);
                $img_stmt = $conn->prepare('INSERT INTO product_images (image_url, product_id) VALUES (?, ?)');
                $img_stmt->execute([$img_file, $id]);
            }
        }
    }
    header('Location: index.php?msg=Product updated successfully');
    exit();
}
// Get category
$cat_stmt = $conn->query('SELECT * FROM categories ORDER BY name ASC');
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
// Get additional images
$img_stmt = $conn->prepare('SELECT * FROM product_images WHERE product_id=?');
$img_stmt->execute([$id]);
$product_images = $img_stmt->fetchAll(PDO::FETCH_ASSOC);
include '../admin_header.php';
?>
<div class="container mt-4">
    <h2 class="mb-4">Edit Product</h2>
    <?php if ($msg): ?>
      <div class="alert alert-danger"> <?php echo htmlspecialchars($msg); ?> </div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" required min="0" step="0.01">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="descriptions" class="form-control" rows="3"><?php echo htmlspecialchars($product['descriptions']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required min="0">
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $product['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Thumbnail (Avatar)</label><br>
            <?php if ($product['thumbnail']): ?>
                <img src="../../assets/images/product-images/<?php echo htmlspecialchars($product['thumbnail']); ?>" style="width:80px;height:80px;object-fit:cover" alt=""><br>
            <?php endif; ?>
            <input type="file" name="thumbnail" class="form-control mt-2" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">Current Additional Images</label><br>
            <?php foreach ($product_images as $img): ?>
                <div style="display:inline-block;position:relative;margin-right:10px;">
                    <img src="../../assets/images/product-images/<?php echo htmlspecialchars($img['image_url']); ?>" style="width:70px;height:70px;object-fit:cover" alt="">
                    <a href="delete_image.php?id=<?php echo $img['id']; ?>&product_id=<?php echo $id; ?>" onclick="return confirm('Delete this image?')" style="position:absolute;top:0;right:0;background:#fff;color:red;padding:2px 5px;border-radius:50%;font-weight:bold;">&times;</a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Add another image</label>
            <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
        </div>
        <button type="submit" class="btn btn-success">Update Product</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
