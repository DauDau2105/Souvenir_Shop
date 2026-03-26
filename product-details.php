<?php
include 'header.php';
require_once 'config/database.php';

$product = null;
$product_images = [];
$similar_products = [];
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product) {
        $img_stmt = $conn->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
        $img_stmt->execute([$id]);
        $product_images = $img_stmt->fetchAll(PDO::FETCH_COLUMN);
        // Get products in the same category, excluding the current product
        $cat_stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 10");
        $cat_stmt->execute([$product['category_id'], $id]);
        $similar_products = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!--end top header-->


<!--start page content-->
<div class="page-content">


  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page">Page Details</li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->


  <!--start product details-->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-xl-7">
          <div class="product-images">
            <div class="product-zoom-images">
              <div class="row row-cols-2 g-3">
                <?php if ($product): ?>
                  <?php if (!empty($product['thumbnail'])): ?>
                    <div class="col">
                      <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="<?php echo 'assets/images/product-images/' . htmlspecialchars($product['thumbnail']); ?>">
                        <img src="<?php echo 'assets/images/product-images/' . htmlspecialchars($product['thumbnail']); ?>" class="img-fluid" alt="Thumbnail">
                      </div>
                    </div>
                  <?php endif; ?>
                  <?php foreach ($product_images as $img): ?>
                    <div class="col">
                      <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="<?php echo 'assets/images/product-images/' . htmlspecialchars($img); ?>">
                        <img src="<?php echo 'assets/images/product-images/' . htmlspecialchars($img); ?>" class="img-fluid" alt="Product Image">
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="col">
                    <div class="img-thumb-container overflow-hidden position-relative">
                      <img src="assets/images/product-images/no-image.png" class="img-fluid" alt="No image">
                    </div>
                  </div>
                <?php endif; ?>
              </div><!--end row-->
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-5">
          <div class="product-info">
            <?php if ($product): ?>
              <h4 class="product-title fw-bold mb-1"><?php echo htmlspecialchars($product['name']); ?></h4>
              <div class="product-price d-flex align-items-center gap-3">
                <div class="h4 fw-bold">$<?php echo number_format($product['price'], 2); ?></div>
              </div>
              <p class="fw-bold mb-0 mt-1 text-success">In stock: <?php echo (int)$product['stock']; ?></p>
              <hr class="my-3">
              <div class="product-info">
                <h6 class="fw-bold mb-3">Product Description</h6>
                <p class="mb-1"><?php echo nl2br(htmlspecialchars($product['descriptions'])); ?></p>
              </div>
            <?php else: ?>
              <h4 class="product-title fw-bold mb-1">This product is not available</h4>
            <?php endif; ?>
            <div class="cart-buttons mt-3">
              <div class="buttons d-flex flex-column flex-lg-row gap-3 mt-4">
                <?php if ($product): ?>
                <form method="post" action="cart-add.php" class="d-inline">
                  <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                   <button type="submit" class="btn btn-lg btn-dark btn-ecomm px-5 py-3 col-lg-6"><i class="bi bi-basket2 me-2"></i>Add to Cart</button>
                </form>
                <?php endif; ?>
                 <a href="wishlist.php?id=<?php echo $product ? $product['id'] : ''; ?>" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3"><i class="bi bi-suit-heart me-2"></i>Wishlist</a>
              </div>
            </div>
          </div>
        </div>
      </div><!--end row-->
    </div>
  </section>
  <!--start product details-->


  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="separator pb-3">
        <div class="line"></div>
        <h3 class="mb-0 h3 fw-bold">Similar Products</h3>
        <div class="line"></div>
      </div>
      <div class="similar-products">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 g-4">
          <?php if (!empty($similar_products)): ?>
            <?php foreach ($similar_products as $sp): ?>
              <div class="col">
                <a href="product-details.php?id=<?php echo $sp['id']; ?>">
                  <div class="card rounded-0">
                    <img src="assets/images/product-images/<?php echo htmlspecialchars($sp['thumbnail']); ?>" alt="<?php echo htmlspecialchars($sp['name']); ?>" class="card-img-top rounded-0">
                    <div class="card-body border-top">
                      <h5 class="mb-0 fw-bold product-short-title"><?php echo htmlspecialchars($sp['name']); ?></h5>
                      <p class="mb-0 product-short-name"><?php echo htmlspecialchars($sp['descriptions']); ?></p>
                      <div class="product-price d-flex align-items-center gap-3 mt-2">
                        <div class="h6 fw-bold">$<?php echo number_format($sp['price'], 2); ?></div>
                        <?php if (!empty($sp['old_price']) && $sp['old_price'] > $sp['price']): ?>
                          <div class="h6 fw-light text-muted text-decoration-line-through">$<?php echo number_format($sp['old_price'], 2); ?></div>
                          <div class="h6 fw-bold text-danger">
                            (<?php echo round(100 - ($sp['price'] / $sp['old_price']) * 100); ?>% off)
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12"><div class="alert alert-info">No other products in this category.</div></div>
          <?php endif; ?>
        </div>
        <!--end row-->
      </div>
    </div>
  </section>
  <!--end product details-->


</div>
<!--end page content-->


<?php include 'footer.php'; ?>
