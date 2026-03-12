<?php
$pageTitle = "Shop All | Elephant Grocery";
require_once 'includes/db.php';
require_once 'includes/header.php';

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>

<h1 class="category-title">All Products</h1>

<div class="product-grid">
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <?php
        $id = $row['product_id'];
        $name = htmlspecialchars($row['product_name']);
        $priceRaw = $row['unit_price'];
        $price = number_format($priceRaw, 2);
        $qty = htmlspecialchars($row['unit_quantity']);
        $stock = (int)$row['in_stock'];
        $imgPath = file_exists("images/$id.png") ? "images/$id.png" : "images/placeholder.png";
      ?>
      <div class="product-card">
        <img src="<?= $imgPath ?>" alt="<?= $name ?>">
        <h4><?= $name ?></h4>
        <p><strong>Price:</strong> $<?= $price ?></p>
        <p><strong>Unit:</strong> <?= $qty ?></p>
        <?php if ($stock > 0): ?>
          <p class="in-stock">In Stock (<?= $stock ?>)</p>
          <button class="btn add-btn" onclick="addToCart(<?= $id ?>, <?= $priceRaw ?>, '<?= addslashes($name) ?>')">
            Add to Cart
          </button>
        <?php else: ?>
          <p class="out-of-stock">Out of Stock</p>
          <button disabled>Out of Stock</button>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center; font-size:1.2rem; grid-column:1/-1;">No products found.</p>
  <?php endif; ?>
</div>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
