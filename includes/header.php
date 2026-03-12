<?php
require_once 'session_check.php'; 

$cartItemCount = 0;
$cartTotal = 0.00;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartItemCount += $item['quantity'];
        $cartTotal += $item['price'] * $item['quantity'];
    }
}

if (!isset($pageTitle)) {
    $pageTitle = 'Elephant Grocery';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="header">
        <div class="logo">
            <a href="index.php">
                <img src="images/logo.png" alt="Elephant Grocery Logo">
            </a>
        </div>
        <div class="shop-name">Elephant Grocery</div>
        <div class="cart-container">
            <div class="cart">
                <a href="cart.php" class="cart-link"><i class="fa fa-shopping-cart"></i> Cart</a>
                <div class="cart-summary" id="cart-summary">
                    <?= $cartItemCount ?> item<?= $cartItemCount != 1 ? 's' : '' ?> | $<?= number_format($cartTotal, 2) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="search-bar">
        <form action="search.php" method="get" onsubmit="return handleSearchSubmit(this)">
            <input type="text" name="q" placeholder="Search for fruits, coffee, snacks..." required>
            <button type="submit"><i class="fa fa-search"></i> Search</button>
        </form>
    </div>

    <?php include __DIR__ . '/navbar.php'; ?>

    <main class="main-content">
