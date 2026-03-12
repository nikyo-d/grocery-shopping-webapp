<?php
session_start();
require_once __DIR__.'/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$cartDataJson = $_POST['cartData'] ?? '';
$cartData = json_decode($cartDataJson, true) ?? [];

$name   = htmlspecialchars($_POST['name'] ?? '');
$street = htmlspecialchars($_POST['street'] ?? '');
$city   = htmlspecialchars($_POST['city'] ?? '');
$state  = htmlspecialchars($_POST['state'] ?? '');
$mobile = htmlspecialchars($_POST['mobile'] ?? '');
$email  = htmlspecialchars($_POST['email'] ?? '');

$address = "$street, $city, $state";
$order_id = mt_rand(100000, 999999);

$insufficient = [];
foreach ($cartData as $id => $item) {
    $id  = (int)$id;
    $qty = (int)$item['quantity'];
    $result = $conn->query("SELECT in_stock FROM products WHERE product_id = $id");
    if ($result && $row = $result->fetch_assoc()) {
        if ($row['in_stock'] < $qty) {
            $insufficient[] = htmlspecialchars($item['name']);
        }
    }
}

if (!empty($insufficient)) {
    $names = implode(', ', $insufficient);
    $_SESSION['order_error'] = "The following items are out of stock: $names.\nPlease adjust your cart.";
    header("Location: cart.php");
    exit;
}

$stmt = $conn->prepare("UPDATE products SET in_stock = in_stock - ? WHERE product_id = ?");
foreach ($cartData as $id => $item) {
    $qty = (int)$item['quantity'];
    $pid = (int)$id;
    $stmt->bind_param("ii", $qty, $pid);
    $stmt->execute();
}
$stmt->close();

$_SESSION['order'] = [
    'order_id' => $order_id,
    'name'     => $name,
    'email'    => $email,
    'address'  => $address,
    'mobile'   => $mobile,
    'items'    => $cartData
];

unset($_SESSION['cart']);
unset($_SESSION['cartData']);

echo "<script>
    localStorage.removeItem('cartData');
    localStorage.removeItem('cartSavedAt');
    window.location.href = 'confirm.php';
</script>";
exit;
?>
