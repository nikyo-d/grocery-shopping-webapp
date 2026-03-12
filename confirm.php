<?php
require_once __DIR__.'/includes/header.php';

$order = $_SESSION['order'] ?? null;
if (!$order) {
    header("Location: products.php");
    exit;
}

$totalAmount = 0;
$totalItems = 0;
foreach ($order['items'] as $item) {
    $totalAmount += $item['price'] * $item['quantity'];
    $totalItems += $item['quantity'];
}

$pageTitle = "Order Confirmation | Elephant Grocery";
?>

<style>
    .confirmation-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }
    .order-details {
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .order-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
    }
    .order-table th {
        background-color: #f8d7da;
        color: #721c24;
        padding: 12px;
        text-align: left;
    }
    .order-table td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }
    .order-summary {
        font-size: 1.2rem;
        margin-top: 20px;
        text-align: right;
    }
</style>

<div class="confirmation-container">
    <h1 class="category-title">Thank you for your order!</h1>
    
    <div class="order-details">
        <p><strong>Order Number:</strong> #<?= $order['order_id'] ?></p>
        <p><strong>Customer:</strong> <?= $order['name'] ?></p>
        <p><strong>Email:</strong> <strong><?= $order['email'] ?></strong></p>
        <p><strong>Delivery Address:</strong> <?= $order['address'] ?></p>
        <p><strong>Contact Number:</strong> <?= $order['mobile'] ?></p>
        
        <p>We'll deliver your groceries as soon as possible. A confirmation email has been sent to <strong><?= $order['email'] ?></strong>.</p>
    </div>

    <h2>Order Summary</h2>
    <table class="order-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>$<?= number_format($item['price'], 2) ?></td>
                <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="order-summary">
        <p>Total: <strong>$<?= number_format($totalAmount, 2) ?></strong> (<?= $totalItems ?> items)</p>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="products.php" class="btn">Continue Shopping</a>
    </div>
</div>

<script>
localStorage.removeItem('cartData');
localStorage.removeItem('cartSavedAt');
</script>

<?php 

unset($_SESSION['order']);
require_once __DIR__.'/includes/footer.php'; 
?>
