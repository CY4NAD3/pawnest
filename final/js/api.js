// api.js - shared helpers for AJAX with JSON (Week 12 and 13)
// Every page that talks to api.php loads this file first.

var csrfMeta = document.querySelector('meta[name="csrf-token"]');
var csrfToken = csrfMeta ? csrfMeta.content : '';

// Send one request to api.php and wait for the answer.
// body: nothing, an object (sent as JSON), or a FormData (a form with a file).
// Returns { status: 200, data: {...} }. The page checks the status code.
async function callApi(url, method, body) {
  var options = { method: method, headers: { 'X-CSRF-Token': csrfToken } };

  if (body instanceof FormData) {
    options.body = body;
  } else if (body) {
    options.headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(body);
  }

  var response = await fetch(url, options);
  var data = {};
  try {
    data = await response.json();
  } catch (err) {
    data = { error: 'The server sent a bad answer.' };
  }
  return { status: response.status, data: data };
}

// make one element. textContent is safe: a script tag in the text never runs
function makeEl(tag, className, text) {
  var el = document.createElement(tag);
  if (className) {
    el.className = className;
  }
  if (text !== undefined) {
    el.textContent = text;
  }
  return el;
}

function money(number) {
  return 'Tk ' + Number(number).toLocaleString();
}

// the small number on the cart icon. A guest sees 0
async function showCartCount() {
  var badge = document.getElementById('cart-count') || document.getElementById('cartCount');
  if (!badge) {
    return;
  }
  try {
    var result = await callApi('api.php?action=cart-count', 'GET');
    badge.textContent = result.data.count || 0;
  } catch (err) {
    badge.textContent = 0;
  }
}

// a guest who presses "Add" goes to the login page
function goToLogin() {
  window.location.href = 'index.php?action=login';
}

document.addEventListener('DOMContentLoaded', showCartCount);
