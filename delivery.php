<?php
require_once 'includes/header.php';
$pageTitle = "Delivery Details | Elephant Grocery";
?>

<style>
.delivery-form {
  background-color: white;
  max-width: 600px;
  margin: 30px auto;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.delivery-form label {
  display: block;
  margin-bottom: 6px;
  font-weight: bold;
}
.delivery-form input,
.delivery-form select {
  width: 100%;
  padding: 10px;
  margin-bottom: 20px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 1rem;
}
.form-buttons {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
}
.cancel-btn {
  background-color: #dc3545 !important;
}
.cancel-btn:hover {
  background-color: #c82333 !important;
}
</style>

<h1 class="category-title">Delivery Details</h1>

<form class="delivery-form" method="post" action="place_order.php" onsubmit="return handleDeliverySubmit(this)">
  <label for="name">Full Name *</label>
  <input type="text" id="name" name="name" required placeholder="e.g. Alice Smith"
         pattern="^[A-Za-z ]{2,40}$" title="Name should only contain letters and spaces, 2–40 characters">

  <label for="street">Street Address *</label>
  <input type="text" id="street" name="street" required placeholder="e.g. 123 King St">

  <label for="city">City/Suburb *</label>
  <input type="text" id="city" name="city" required placeholder="e.g. Sydney"
         pattern="^[A-Za-z ]{2,40}$" title="City/Suburb should only contain letters and spaces">

  <label for="state">State *</label>
  <select id="state" name="state" required>
    <option value="">-- Select State --</option>
    <option value="NSW">NSW</option>
    <option value="VIC">VIC</option>
    <option value="QLD">QLD</option>
    <option value="WA">WA</option>
    <option value="SA">SA</option>
    <option value="TAS">TAS</option>
    <option value="ACT">ACT</option>
    <option value="NT">NT</option>
    <option value="Others">Others</option>
  </select>

  <label for="mobile">Mobile Number *</label>
  <input type="tel" id="mobile" name="mobile" required pattern="[0-9]{8,12}" placeholder="e.g. 0412345678">

  <label for="email">Email Address *</label>
  <input type="email" id="email" name="email" required placeholder="e.g. name@example.com">

  <input type="hidden" name="cartData" id="cartDataInput">

  <div class="form-buttons">
    <button type="button" class="btn cancel-btn" onclick="confirmCancel()">Cancel / Back to Cart</button>
    <button type="submit" class="btn">Place Order</button>
  </div>
</form>

<script>
function handleDeliverySubmit(form) {
  const cart = localStorage.getItem("cartData") || "{}";
  const parsed = JSON.parse(cart);
  if (Object.keys(parsed).length === 0) {
    alert("Your cart is empty. Please add items before placing an order.");
    return false;
  }
  const input = form.querySelector("#cartDataInput");
  if (input) input.value = cart;
  return true;
}

function confirmCancel() {
  if (confirm("Are you sure you want to cancel and go back to your cart?")) {
    window.location.href = "cart.php";
  }
}
</script>

<?php require_once 'includes/footer.php'; ?>
