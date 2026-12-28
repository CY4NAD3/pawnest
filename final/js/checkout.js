// checkout.js - shows or hides the address box and updates the total preview.
// The server calculates the real total again when the order is placed.
var radios = document.getElementsByName('delivery_type');
var addressBox = document.getElementById('addressBox');
var feeText = document.getElementById('fee');
var totalText = document.getElementById('total');

function updateCheckout() {
  var home = true;
  for (var i = 0; i < radios.length; i++) {
    if (radios[i].checked) {
      home = radios[i].value === 'home';
    }
  }
  var fee = home ? Number(feeText.dataset.fee) : 0;
  addressBox.style.display = home ? 'block' : 'none';
  feeText.textContent = money(fee);
  totalText.textContent = money(Number(totalText.dataset.subtotal) + fee);
}

if (addressBox) {
  for (var i = 0; i < radios.length; i++) {
    radios[i].addEventListener('change', updateCheckout);
  }
  updateCheckout();
}

// ----- place the order with AJAX: send JSON, show the errors without a reload -----
var checkoutForm = document.getElementById('checkoutForm');
var placeButton = document.getElementById('place-btn');

function showErrors(errors) {
  var fields = ['general', 'delivery_type', 'address'];
  for (var i = 0; i < fields.length; i++) {
    document.getElementById('error-' + fields[i]).textContent = errors[fields[i]] || '';
  }
}

async function placeOrder(event) {
  event.preventDefault();
  placeButton.disabled = true;                 // no double order on a double click
  showErrors({});

  var order = { delivery_type: '', address: document.getElementById('address').value };
  for (var i = 0; i < radios.length; i++) {
    if (radios[i].checked) {
      order.delivery_type = radios[i].value;
    }
  }

  try {
    var result = await callAjax('index.php?action=ajax-checkout', 'POST', order);
    if (result.status === 201) {
      window.location.href = 'index.php?action=orders&msg=placed';
      return;
    }
    if (result.status === 401) {
      goToLogin();
      return;
    }
    if (result.status === 409) {               // the stock changed: the cart page explains it
      window.location.href = 'index.php?action=cart';
      return;
    }
    showErrors(result.data.errors || { general: result.data.error });
  } catch (err) {
    showErrors({ general: 'No connection. Check "My orders" before you try again.' });
  }
  placeButton.disabled = false;
}

if (checkoutForm) {
  checkoutForm.addEventListener('submit', placeOrder);
}
