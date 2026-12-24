// cart.js - the cart page. The cart lives in the database; this page asks for it as JSON.
// Prices come from the server, so the browser cannot change them.

var cartItems = document.getElementById('cart-items');
var emptyCart = document.getElementById('empty-cart');
var message = document.getElementById('checkout-message');

async function loadCart() {
  try {
    var result = await callApi('api.php?action=cart', 'GET');
    if (result.status === 401 || result.status === 403) {
      goToLogin();
      return;
    }
    showCart(result.data);
    if (result.data.notice !== '') {
      message.textContent = result.data.notice;
    }
  } catch (err) {
    message.textContent = 'Could not load your cart. Please reload the page.';
  }
}

function showCart(cart) {
  var quantity = 0;
  for (var i = 0; i < cart.items.length; i++) {
    quantity = quantity + cart.items[i].quantity;
  }

  document.getElementById('item-count').textContent = quantity + (quantity === 1 ? ' item' : ' items');
  document.getElementById('subtotal').textContent = money(cart.subtotal);
  document.getElementById('delivery').textContent = money(cart.delivery);
  document.getElementById('total').textContent = money(cart.total);
  document.getElementById('checkout-btn').disabled = cart.items.length === 0;
  emptyCart.hidden = cart.items.length !== 0;

  cartItems.innerHTML = '';
  for (var j = 0; j < cart.items.length; j++) {
    cartItems.appendChild(makeRow(cart.items[j]));
  }
}

function makeRow(item) {
  var row = makeEl('article', 'cart-row');

  var imageBox = makeEl('div', 'item-image');
  var img = document.createElement('img');
  img.src = item.image;
  img.alt = item.name;
  imageBox.appendChild(img);

  var minus = makeEl('button', '', '−');
  minus.type = 'button';
  minus.addEventListener('click', function () {
    changeQuantity(item.id, item.quantity - 1);
  });
  var plus = makeEl('button', '', '+');
  plus.type = 'button';
  plus.addEventListener('click', function () {
    changeQuantity(item.id, item.quantity + 1);
  });
  var control = makeEl('div', 'quantity-control');
  control.appendChild(minus);
  control.appendChild(makeEl('span', '', item.quantity));
  control.appendChild(plus);

  var details = makeEl('div');
  details.appendChild(makeEl('p', 'item-name', item.name));
  details.appendChild(makeEl('p', 'item-meta', item.category));
  details.appendChild(makeEl('div', 'item-price', money(item.price) + ' each'));
  details.appendChild(control);

  var remove = makeEl('button', 'remove-btn', 'Remove');
  remove.type = 'button';
  remove.addEventListener('click', function () {
    removeItem(item.id);
  });
  var actions = makeEl('div', 'item-actions');
  actions.appendChild(makeEl('div', 'line-total', money(item.line_total)));
  actions.appendChild(remove);

  row.appendChild(imageBox);
  row.appendChild(details);
  row.appendChild(actions);
  return row;
}

async function changeQuantity(productId, quantity) {
  var result = await callApi('api.php?action=cart-update', 'POST', { product_id: productId, quantity: quantity });
  message.textContent = result.status === 200 ? '' : result.data.error;
  loadCart();
}

async function removeItem(productId) {
  await callApi('api.php?action=cart-remove', 'POST', { product_id: productId });
  message.textContent = '';
  loadCart();
}

document.getElementById('checkout-btn').addEventListener('click', function () {
  window.location.href = 'index.php?action=checkout';
});

loadCart();
