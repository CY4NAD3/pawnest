// shop.js - reads product cards from MySQL through an AJAX request to index.php.

var shopPage = document.getElementById("shop-page");
var grid = document.getElementById("grid");
var searchBox = document.getElementById("search");
var minPrice = document.getElementById("min-price");
var maxPrice = document.getElementById("max-price");
var minText = document.getElementById("min-text");
var maxText = document.getElementById("max-text");
var applyButton = document.getElementById("apply-btn");
var sortSelect = document.getElementById("sort");
var countText = document.getElementById("count");
var pagination = document.getElementById("pagination");
var shopMessage = document.getElementById("shop-message");
var ageButtons = document.querySelectorAll(".age-btn");
var currentPage = 1;
var searchTimer = null;

function selectedAge() {
    var activeButton = document.querySelector(".age-btn.active");
    return activeButton ? activeButton.dataset.age : "";
}

function selectedCategory() {
    var selected = document.querySelector('input[name="category"]:checked');
    return selected ? selected.value : "All";
}

function showPrices() {
    minText.textContent = Number(minPrice.value).toLocaleString();
    maxText.textContent = Number(maxPrice.value).toLocaleString();
}

function fixPriceRange(changed) {
    if (Number(minPrice.value) > Number(maxPrice.value)) {
        if (changed === "min") {
            maxPrice.value = minPrice.value;
        } else {
            minPrice.value = maxPrice.value;
        }
    }
    showPrices();
}

// Ask index.php for the matching product cards.
async function loadProducts(pageNumber) {
    currentPage = pageNumber;
    shopMessage.textContent = "";

    var parameters = new URLSearchParams();
    parameters.set("scope", shopPage.dataset.scope);
    parameters.set("category", selectedCategory());
    parameters.set("min", minPrice.value);
    parameters.set("max", maxPrice.value);
    parameters.set("age", selectedAge());
    parameters.set("q", searchBox.value.trim());
    parameters.set("sort", sortSelect.value);
    parameters.set("page", currentPage);

    try {
        var response = await fetch("index.php?action=ajax-shop-products&" + parameters.toString());
        if (!response.ok) {
            throw new Error("The products could not be loaded.");
        }

        var html = await response.text();
        var temporary = document.createElement("div");
        temporary.innerHTML = html;
        var newGrid = temporary.querySelector("#grid");

        if (!newGrid) {
            throw new Error("The server sent an invalid product list.");
        }

        grid.parentNode.replaceChild(newGrid, grid);
        grid = newGrid;
        countText.textContent = grid.dataset.total;
        showPagination(Number(grid.dataset.pages));
    } catch (error) {
        shopMessage.textContent = "Could not load products. Please try again.";
    }
}

// Create the page links below the product cards.
function showPagination(totalPages) {
    pagination.innerHTML = "";

    for (var i = 1; i <= totalPages; i++) {
        var pageLink = document.createElement("a");
        pageLink.href = "#";
        pageLink.textContent = i;
        if (i === currentPage) {
            pageLink.classList.add("active");
        }
        pageLink.addEventListener("click", function (event) {
            event.preventDefault();
            loadProducts(Number(this.textContent));
        });
        pagination.appendChild(pageLink);
    }
}

// The card details come from MySQL. Only the selected product id is sent back.
async function addToCart(productId, button) {
    button.disabled = true;
    try {
        var result = await callAjax("index.php?action=ajax-cart-add", "POST", {
            product_id: productId
        });

        if (result.status === 201) {
            shopMessage.textContent = "Item added to your cart.";
            await showCartCount();
        } else {
            shopMessage.textContent = result.data.error || "Could not add this item.";
            if (result.status === 401) {
                goToLogin();
            }
        }
    } catch (error) {
        shopMessage.textContent = "Could not add this item. Please try again.";
    }
    button.disabled = false;
}

minPrice.addEventListener("input", function () {
    fixPriceRange("min");
});
maxPrice.addEventListener("input", function () {
    fixPriceRange("max");
});

applyButton.addEventListener("click", function () {
    loadProducts(1);
});

sortSelect.addEventListener("change", function () {
    loadProducts(1);
});

searchBox.addEventListener("input", function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
        loadProducts(1);
    }, 300);
});

for (var i = 0; i < ageButtons.length; i++) {
    ageButtons[i].addEventListener("click", function () {
        for (var j = 0; j < ageButtons.length; j++) {
            ageButtons[j].classList.remove("active");
        }
        this.classList.add("active");
        loadProducts(1);
    });
}

var categoryInputs = document.querySelectorAll('input[name="category"]');
for (var i = 0; i < categoryInputs.length; i++) {
    categoryInputs[i].addEventListener("change", function () {
        loadProducts(1);
    });
}

document.addEventListener("click", function (event) {
    var button = event.target.closest("#grid .add-btn");
    if (button) {
        addToCart(Number(button.dataset.productId), button);
    }
});

showPrices();
showPagination(Number(grid.dataset.pages));
loadProducts(1);
