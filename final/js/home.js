async function loadFeatured() {

    var petList = document.getElementById("petList");

    petList.textContent = "Loading featured pets...";

    try {

        var result = await callApi(
            "api.php?action=featured",
            "GET"
        );

        if (
            result.status !== 200 ||
            !result.data ||
            !Array.isArray(result.data.products)
        ) {

            throw new Error("Invalid server response");
        }

        petList.textContent = "";

        if (result.data.products.length === 0) {

            petList.appendChild(
                makeEl(
                    "p",
                    "home-status",
                    "No featured pets available."
                )
            );

            return;
        }

        result.data.products.forEach(function (pet) {

            petList.appendChild(makePetCard(pet));

        });

    } catch (error) {

        petList.textContent =
            "Could not load pets. Please reload the page.";
    }
}


function makePetCard(pet) {

    var card = makeEl("div", "pet-card");

    var picture = makeEl("div", "pet-picture");

    var image = document.createElement("img");

    image.src = pet.image;

    image.alt = pet.name;

    picture.appendChild(image);

    var bottom = makeEl("div", "pet-bottom");

    var button = makeEl(
        "button",
        "add-btn",
        "Add"
    );

    button.type = "button";

    button.addEventListener("click", function () {

        addToCart(pet.id, button);

    });

    bottom.appendChild(
        makeEl(
            "span",
            "price",
            money(pet.price)
        )
    );

    bottom.appendChild(button);

    card.appendChild(picture);

    card.appendChild(
        makeEl("h3", "", pet.name)
    );

    card.appendChild(
        makeEl("p", "info", pet.info)
    );

    card.appendChild(bottom);

    return card;
}


async function addToCart(productId, button) {

    var message =
        document.getElementById("cartMessage");

    productId = Number(productId);

    if (
        !Number.isSafeInteger(productId) ||
        productId <= 0
    ) {

        message.textContent = "Invalid product.";

        return;
    }

    var buttons =
        document.querySelectorAll(".add-btn");

    buttons.forEach(function (item) {

        item.disabled = true;

    });

    button.textContent = "Adding...";

    message.textContent = "";

    try {

        var result = await callApi(

            "api.php?action=cart-add",

            "POST",

            {
                product_id: productId
            }

        );

        var data = result.data || {};

        if (result.status === 401) {

            goToLogin();

        } else if (result.status === 201) {

            document.getElementById("cartCount")
                .textContent = data.count;

            message.textContent =
                "Item added to cart successfully.";

        } else {

            message.textContent =
                data.error ||
                "Could not add the item.";
        }

    } catch (error) {

        message.textContent =
            "Network error. Please try again.";

    } finally {

        buttons.forEach(function (item) {

            item.disabled = false;

        });

        button.textContent = "Add";
    }
}


function validateSearch() {

    var input =
        document.getElementById("searchBox");

    var error =
        document.getElementById("searchError");

    var keyword = input.value.trim();

    error.textContent = "";

    input.removeAttribute("aria-invalid");

    if (keyword === "") {

        error.textContent =
            "Search keyword is required.";

    } else if (Array.from(keyword).length > 100) {

        error.textContent =
            "Maximum 100 characters allowed.";

    } else if (/[\x00-\x1F\x7F]/.test(keyword)) {

        error.textContent =
            "Invalid search keyword.";
    }

    if (error.textContent !== "") {

        input.setAttribute(
            "aria-invalid",
            "true"
        );

        input.focus();

        return false;
    }

    input.value = keyword;

    return true;
}


async function searchItems(event) {

    event.preventDefault();

    if (!validateSearch()) {

        return;
    }

    var form =
        document.getElementById("searchForm");

    var button =
        document.getElementById("searchBtn");

    var error =
        document.getElementById("searchError");

    var input =
        document.getElementById("searchBox");

    var params = new URLSearchParams(
        new FormData(form)
    );

    params.set("ajax", "1");

    button.disabled = true;

    button.textContent = "Searching...";

    try {

        var result = await callApi(

            "index.php?" + params.toString(),

            "GET"

        );

        var data = result.data || {};

        if (
            result.status === 200 &&
            data.success === true &&
            typeof data.redirect === "string" &&
            data.redirect.startsWith(
                "index.php?action=shop&"
            )
        ) {

            window.location.href = data.redirect;

        } else {

            error.textContent =
                data.error ||
                "Search failed. Please try again.";

            input.setAttribute(
                "aria-invalid",
                "true"
            );
        }

    } catch (err) {

        error.textContent =
            "Network error. Please try again.";

    } finally {

        button.disabled = false;

        button.textContent = "Search";
    }
}


document.addEventListener(

    "DOMContentLoaded",

    function () {

        var form =
            document.getElementById("searchForm");

        var input =
            document.getElementById("searchBox");

        form.addEventListener(

            "submit",

            searchItems

        );

        input.addEventListener(

            "input",

            function () {

                document.getElementById("searchError")
                    .textContent = "";

                input.removeAttribute(
                    "aria-invalid"
                );
            }

        );

        loadFeatured();

    }

);