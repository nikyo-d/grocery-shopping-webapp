<?php
$searchTerm = trim($_GET['q'] ?? '');
$pageTitle = "Search Results for \"$searchTerm\" | Elephant Grocery";

require_once 'includes/db.php';
require_once 'includes/header.php';

$results = [];
if (!empty($searchTerm)) {
    $searchLike = '%' . $searchTerm . '%';
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_name LIKE ? OR category LIKE ?");
    $stmt->bind_param("ss", $searchLike, $searchLike);
    $stmt->execute();
    $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

    <h1 class="category-title">Search Results for "<?php echo htmlspecialchars($searchTerm); ?>"</h1>
    
    <div class="product-grid">
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $row): ?>
                <?php
                $id = $row['product_id'];
                $name = htmlspecialchars($row['product_name']);
                $price = number_format($row['unit_price'], 2);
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
                        <button class="add-btn" onclick="addToCart(<?php echo $id; ?>, <?php echo $row['unit_price']; ?>, '<?php echo addslashes($name); ?>')">
                            Add to Cart
                        </button>
                    <?php else: ?>
                        <p class="out-of-stock">Out of Stock</p>
                        <button disabled>Out of Stock</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; font-size:1.2rem; grid-column:1/-1;">
                <?php echo empty($searchTerm) ? 'Please enter a search term.' : 'No products matched your search.'; ?>
            </p>
        <?php endif; ?>
    </div>

    <a href="products.php" class="back-btn">&larr; Back to Shop</a>

<?php

$conn->close();
require_once 'includes/footer.php';
?>