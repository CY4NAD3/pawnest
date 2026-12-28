// ajax.js - small helpers used by pages that send AJAX requests to index.php.
// JSON is only an optional format for exchanging values; AJAX is the main technique.

var csrfMeta = document.querySelector('meta[name="csrf-token"]');
var csrfToken = csrfMeta ? csrfMeta.content : "";

// Send an AJAX request and read the server's response.
// A plain object is sent as JSON. FormData is used when a page uploads a file.
async function callAjax(url, method, body) {
    var options = {
        method: method,
        headers: {
            "X-CSRF-Token": csrfToken
        }
    };

    if (body instanceof FormData) {
        options.body = body;
    } else if (body) {
        options.headers["Content-Type"] = "application/json";
        options.body = JSON.stringify(body);
    }

    var response = await fetch(url, options);
    var data = {};
    try {
        data = await response.json();
    } catch (error) {
        data = { error: "The server sent an invalid response." };
    }

    return { status: response.status, data: data };
}

// Create an element and put text inside it safely.
function makeEl(tag, className, text) {
    var element = document.createElement(tag);
    if (className) {
        element.className = className;
    }
    if (text !== undefined) {
        element.textContent = text;
    }
    return element;
}

function money(number) {
    return "Tk " + Number(number).toLocaleString();
}

// Show the number of items in the cart beside the cart icon.
async function showCartCount() {
    var badge = document.getElementById("cart-count") || document.getElementById("cartCount");
    if (!badge) {
        return;
    }

    try {
        var result = await callAjax("index.php?action=ajax-cart-count", "GET");
        badge.textContent = result.data.count || 0;
        badge.style.display = Number(result.data.count) > 0 ? "block" : "none";
    } catch (error) {
        badge.textContent = "0";
    }
}

function goToLogin() {
    window.location.href = "login.php";
}

document.addEventListener("DOMContentLoaded", showCartCount);
