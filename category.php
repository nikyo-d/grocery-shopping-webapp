<?php
$category = $_GET['cat'] ?? '';
$categoryName = ucwords(str_replace('-', ' ', $category));
$pageTitle = "$categoryName | Elephant Grocery";

require_once 'includes/db.php';
require_once 'includes/header.php';

if (in_array($category, ['frozen', 'fresh', 'household', 'beverages', 'pet'])) {
    $likePattern = $category . '-%';
    $stmt = $conn->prepare("SELECT * FROM products WHERE category LIKE ?");
    $stmt->bind_param("s", $likePattern);
} else {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $category);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<h1 class="category-title">Products in category: <?php echo htmlspecialchars($categoryName); ?></h1>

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
                <img src="<?php echo $imgPath; ?>" alt="<?php echo $name; ?>">
                <h4><?php echo $name; ?></h4>
                <p><strong>Price:</strong> $<?php echo $price; ?></p>
                <p><strong>Unit:</strong> <?php echo $qty; ?></p>

                <?php if ($stock > 0): ?>
                    <p class="in-stock">In Stock (<?php echo $stock; ?>)</p>
                    <button class="btn add-btn" onclick="addToCart(<?php echo $id; ?>, <?php echo $priceRaw; ?>, '<?php echo addslashes($name); ?>')">
                        Add to Cart
                    </button>

                <?php else: ?>
                    <p class="out-of-stock">Out of Stock</p>
                    <button disabled>Out of Stock</button>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; font-size:1.2rem; grid-column:1/-1;">No products found in this category.</p>
    <?php endif; ?>
</div>

<a href="products.php" class="back-btn">&larr; Back to Shop</a>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>
