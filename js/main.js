function addToCart(id, price, name) {
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  if (!cart[id]) cart[id] = { quantity: 0, price, name };
  cart[id].quantity++;
  localStorage.setItem("cartData", JSON.stringify(cart));
  localStorage.setItem("cartSavedAt", Date.now().toString());
  updateCartSummary();
  showCartNotification(`Added ${name} to cart!`);
  syncCartToSessionSilently();

  if (event && event.target) {
    event.target.classList.add("click-effect");
    setTimeout(() => event.target.classList.remove("click-effect"), 200);
  }
}

function updateCartSummary() {
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  let items = 0;
  let total = 0;
  for (const id in cart) {
    items += cart[id].quantity;
    total += cart[id].quantity * cart[id].price;
  }
  const summary = document.getElementById("cart-summary");
  if (summary) summary.innerText = `${items} item${items !== 1 ? 's' : ''} | $${total.toFixed(2)}`;
}

function showCartNotification(message) {
  const notification = document.createElement('div');
  notification.className = 'cart-notification';
  notification.innerHTML = `<i class="fa fa-check-circle"></i> ${message}`;
  document.body.appendChild(notification);

  setTimeout(() => {
    notification.style.opacity = '0';
    setTimeout(() => notification.remove(), 500);
  }, 2000);
}

function addClickEffect(selector) {
  document.querySelectorAll(selector).forEach(el => {
    el.addEventListener("click", () => {
      el.classList.add("click-effect");
      setTimeout(() => el.classList.remove("click-effect"), 200);
    });
  });
}

function clearCart() {
  if (confirm("Are you sure you want to clear the cart?")) {
    localStorage.removeItem("cartData");
    localStorage.removeItem("cartSavedAt");
    updateCartSummary();
    syncCartToSessionSilently();
    renderCart();
  }
}

function syncCartBeforeSubmit(form) {
  const cartData = localStorage.getItem("cartData") || '{}';
  const input = form.querySelector("#cartDataInput");
  if (input) input.value = cartData;
  return true;
}

function checkCartExpiration() {
  const savedAt = parseInt(localStorage.getItem("cartSavedAt") || "0");
  if (savedAt && Date.now() - savedAt > 20 * 60 * 1000) {
    localStorage.removeItem("cartData");
    localStorage.removeItem("cartSavedAt");
    alert("Your cart expired after 20 minutes of inactivity.");
  }
}

function renderCart() {
  const cartTable = document.getElementById("cart-items-body");
  const subtotalEl = document.getElementById("cart-subtotal");
  if (!cartTable || !subtotalEl) return;

  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  const entries = Object.entries(cart);
  let subtotal = 0;

  cartTable.innerHTML = "";

  if (entries.length === 0) {
    cartTable.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:20px;">Your cart is empty.</td></tr>';
    subtotalEl.textContent = "$0.00";
    togglePlaceOrderButton();
    return;
  }

  entries.forEach(([id, item], index) => {
    const total = item.price * item.quantity;
    subtotal += total;

    const row = document.createElement("tr");
    row.innerHTML = `
      <td style="padding:12px;">
        <div style="display:flex; align-items:center; gap:15px;">
          <img src="images/${id}.png" alt="${item.name}" style="width:60px; height:60px; object-fit:contain;">
          ${item.name}
        </div>
      </td>
      <td style="text-align:right; padding:12px;">$${item.price.toFixed(2)}</td>
      <td style="text-align:center; padding:12px;">
        <input type="number" value="${item.quantity}" min="1" data-id="${id}" style="width:70px; padding:5px; text-align:center; font-size:1rem;" onchange="changeQuantity(this)">
      </td>
      <td style="text-align:right; padding:12px;">$${total.toFixed(2)}</td>
      <td style="text-align:center; padding:12px;">
        <button class="btn" onclick="removeItem('${id}')" style="background-color:#FFA500; padding:6px 10px; font-size:1.2rem;">🗑️</button>
      </td>`;
    cartTable.appendChild(row);
  });

  subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
  syncCartToSessionSilently();
  togglePlaceOrderButton();
}

function togglePlaceOrderButton() {
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  const btn = document.getElementById("place-order-btn");
  if (!btn) return;
  btn.disabled = Object.keys(cart).length === 0;
}

function changeQuantity(input) {
  const id = input.dataset.id;
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  if (!cart[id]) return;
  cart[id].quantity = Math.max(1, parseInt(input.value));
  localStorage.setItem("cartData", JSON.stringify(cart));
  renderCart();
  updateCartSummary();
}

function removeItem(id) {
  const cart = JSON.parse(localStorage.getItem("cartData") || '{}');
  delete cart[id];
  localStorage.setItem("cartData", JSON.stringify(cart));
  renderCart();
  updateCartSummary();
  syncCartToSessionSilently();
}

function syncCartToSessionSilently() {
  const cartData = localStorage.getItem("cartData") || '{}';
  fetch('sync_cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: cartData
  });
}

document.addEventListener("DOMContentLoaded", () => {
  checkCartExpiration();
  updateCartSummary();
  renderCart();
  addClickEffect('.add-btn, .cart a, .logo a, .navbar a, .subnavbtn, .search-bar button, .btn, .back-btn');
});
