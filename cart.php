<?php
session_start();
require_once 'includes/session_check.php';
$pageTitle = "Your Shopping Cart | Elephant Grocery";

$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cartData'])) {
    $cartData = json_decode($_POST['cartData'], true);
    $conn = new mysqli("localhost", "root", "", "assignment1");

    if ($conn->connect_error) {
        die("Database connection failed");
    }

    $adjusted = false;
    $adjustmentList = [];

    foreach ($cartData as $id => &$item) {
        $id = (int)$id;
        $qty = (int)$item['quantity'];
        $res = $conn->query("SELECT product_name, in_stock FROM products WHERE product_id = $id");

        if ($res && $row = $res->fetch_assoc()) {
            $stock = (int)$row['in_stock'];
            if ($qty > $stock) {
                $item['quantity'] = $stock;
                $adjusted = true;
                $adjustmentList[] = ['name' => $row['product_name'], 'stock' => $stock];
            }
        }
    }

    $conn->close();
    $_SESSION['cartData'] = $cartData;

    if ($adjusted) {
        $adjustmentDetails = array_map(function ($item) {
            return "{$item['name']} (only {$item['stock']} in stock)";
        }, $adjustmentList);
        $msg = "Some items are out of stock:\\n" . implode("\\n", $adjustmentDetails);
        $errorMessage = $msg;
    } else {
        echo "<script>window.location.href = 'delivery.php';</script>";
        exit;
    }
}

require_once 'includes/header.php';
?>

<h1 class="category-title">Your Shopping Cart</h1>

<?php if (!empty($_SESSION['order_error'])): ?>
  <script>alert("<?= $_SESSION['order_error'] ?>");</script>
  <?php unset($_SESSION['order_error']); ?>
<?php endif; ?>

<?php if (!empty($errorMessage)): ?>
  <script>alert("<?php echo $errorMessage; ?>");</script>
<?php endif; ?>

<?php if (!empty($_SESSION['cart_timeout_notice'])): ?>
  <script>alert("Your cart has expired due to 20 minutes of inactivity.");</script>
  <?php unset($_SESSION['cart_timeout_notice']); ?>
<?php endif; ?>

<table style="width: 100%; max-width: 800px; margin: 0 auto; border-collapse: collapse;">
  <thead>
    <tr style="background-color: #ffcce5;">
      <th style="padding: 12px; text-align: left;">Product</th>
      <th style="padding: 12px; text-align: right;">Price</th>
      <th style="padding: 12px; text-align: center;">Quantity</th>
      <th style="padding: 12px; text-align: right;">Total</th>
      <th style="padding: 12px;"></th>
    </tr>
  </thead>
  <tbody id="cart-items-body">
    <tr><td colspan="5" style="text-align:center; padding:20px;">Loading your cart...</td></tr>
  </tbody>
  <tfoot>
    <tr>
      <td colspan="3" style="padding: 12px; text-align: right; font-weight: bold;">Subtotal:</td>
      <td id="cart-subtotal" style="padding: 12px; text-align: right; font-weight: bold;">$0.00</td>
      <td></td>
    </tr>
  </tfoot>
</table>

<div style="display: flex; justify-content: center; gap: 20px; margin: 30px 0; flex-wrap: wrap;">
  <button type="button" class="btn cart-btn" onclick="clearCart()" style="background-color: #dc3545; min-width: 180px;">
    <i class="fa fa-trash"></i> Clear Cart
  </button>

  <a href="products.php" class="btn cart-btn" style="background-color: #d63384; min-width: 180px;">
    <i class="fa fa-arrow-left"></i> Continue Shopping
  </a>

  <form method="post" action="cart.php" onsubmit="return validateAndSubmitCart(this)">
    <input type="hidden" name="cartData" id="cartDataInput" value="">
    <button id="place-order-btn" type="submit" class="btn cart-btn" style="background-color: #FFA500; min-width: 180px;" disabled>
      <i class="fa fa-credit-card"></i> Place Order
    </button>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>

<script>
function validateAndSubmitCart(form) {
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  if (!Object.keys(cart).length) {
    alert("Your cart is empty. Please add items before placing an order.");
    return false;
  }
  for (const id in cart) {
    const qty = parseInt(cart[id].quantity);
    if (isNaN(qty) || qty < 1) {
      alert("Please ensure all items have a valid quantity.");
      return false;
    }
  }
  const input = document.getElementById("cartDataInput");
  if (input) input.value = JSON.stringify(cart);
  return true;
}

if (!localStorage.getItem("cartData") && <?= isset($_SESSION['cartData']) ? 'true' : 'false' ?>) {
  const sessionCart = <?= json_encode($_SESSION['cartData'] ?? '{}') ?>;
  localStorage.setItem("cartData", JSON.stringify(sessionCart));
  localStorage.setItem("cartSavedAt", Date.now().toString());
}

function togglePlaceOrderButton() {
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  const btn = document.getElementById("place-order-btn");
  if (!btn) return;
  btn.disabled = Object.keys(cart).length === 0;
}

if (typeof renderCart === 'function') {
  renderCart();
  togglePlaceOrderButton();
}
</script>
