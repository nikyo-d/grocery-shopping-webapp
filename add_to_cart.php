<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = (int) $_POST['product_id'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($product = $result->fetch_assoc()) {
        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = [
                'name' => $product['product_name'],
                'price' => $product['unit_price'],
                'quantity' => 1
            ];
        } else {
            $_SESSION['cart'][$productId]['quantity'] += 1;
        }

        $_SESSION['cart_created'] = time();
    }

    $stmt->close();
}
$conn->close();

header("Location: cart.php?added_to_cart=true");
exit();
