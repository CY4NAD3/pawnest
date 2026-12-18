const navLinks = document.querySelectorAll(".nav-link");
const dashboardPage = document.getElementById("dashboardPage");
const listingsPage = document.getElementById("listingsPage");
const ordersPage = document.getElementById("ordersPage");
const pageTitle = document.getElementById("pageTitle");

const addBtn = document.getElementById("addBtn");
const listingModal = document.getElementById("listingModal");
const closeModal = document.getElementById("closeModal");

const listingForm = document.getElementById("listingForm");

const productName = document.getElementById("productName");
const category = document.getElementById("category");
const price = document.getElementById("price");
const animalImage = document.getElementById("animalImage");
const imagePreview = document.getElementById("imagePreview");
const previewImage = document.getElementById("previewImage");

//Sidebar navigation
navLinks.forEach(function(link) {
    link.addEventListener("click", function(event) {
        event.preventDefault();

        navLinks.forEach(function(item) {
            item.classList.remove("active");
        });

        link.classList.add("active");

        listingModal.classList.remove("show");
        dashboardPage.style.display = "none";
        listingsPage.style.display = "none";
        ordersPage.style.display = "none";

        if (link.dataset.page === "dashboard") {

            dashboardPage.style.display = "block";
            pageTitle.textContent = "Seller Dashboard";

        }

        else if (link.dataset.page === "listings") {

            listingsPage.style.display = "block";
            pageTitle.textContent = "My Listings";

        }

        else if (link.dataset.page === "add") {

            listingsPage.style.display = "block";
            pageTitle.textContent = "My Listings";
            openModal();
        }

        else if (link.dataset.page === "orders") {
            ordersPage.style.display = "block";
            pageTitle.textContent = "Orders";
        }
    });
});

//Add listing button
addBtn.addEventListener("click", function() {
    openModal();
});

//Open modal
function openModal() {
    listingForm.reset();
    clearErrors();

    imagePreview.style.display = "none";
    previewImage.src = "";
    listingModal.classList.add("show");
}

//Close modal button
closeModal.addEventListener("click", function() {
    listingModal.classList.remove("show");
    listingForm.reset();
    clearErrors();
    imagePreview.style.display = "none";
    previewImage.src = "";
});

//Close modal by clicking outside
listingModal.addEventListener("click", function(event) {
    if (event.target === listingModal) {

        listingModal.classList.remove("show");
        listingForm.reset();
        clearErrors();

        imagePreview.style.display = "none";
        previewImage.src = "";
    }
});

//Image preview
animalImage.addEventListener("change", function() {

    const file = animalImage.files[0];
    clearFieldError("imageError", animalImage);
    if (!file) {

        imagePreview.style.display = "none";
        previewImage.src = "";
        return;
    }

    const allowedTypes = [
        "image/jpeg",
        "image/png",
        "image/gif",
        "image/webp"
    ];

    //Check image type
    if (!allowedTypes.includes(file.type)) {
        showError(
            animalImage,
            "imageError",
            "Only JPG, PNG, GIF and WEBP are allowed."
        );

        animalImage.value = "";
        imagePreview.style.display = "none";
        return;
    }

    //Check image size
    if (file.size > 5 * 1024 * 1024) {

        showError(
            animalImage,
            "imageError",
            "Image size must not exceed 5 MB."
        );

        animalImage.value = "";
        imagePreview.style.display = "none";
        return;
    }

    //Display image preview
    const reader = new FileReader();
    reader.onload = function(event) {

        previewImage.src = event.target.result;
        imagePreview.style.display = "block";
    };
    reader.readAsDataURL(file);
});

//Form validation
listingForm.addEventListener("submit", function(event) {
    event.preventDefault();
    clearErrors();
    let valid = true;

    //Product name validation
    if (productName.value.trim() === "") {
        showError( productName,"nameError","Product name is required.");
        valid = false;
    }

    else if (productName.value.trim().length > 60) {
        showError(
            productName,
            "nameError",
            "Name cannot exceed 60 characters."
        );
        valid = false;
    }

    //Category validation
    if (category.value === "") {
        showError(
            category,
            "categoryError",
            "Please select a category."
        );
        valid = false;
    }

    //Image validation
    if (animalImage.files.length === 0) {
        showError(
            animalImage,
            "imageError",
            "Please select an image."
        );
        valid = false;
    }

    else {
        const file = animalImage.files[0];
        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/gif",
            "image/webp"
        ];
        if (!allowedTypes.includes(file.type)) {
            showError(
                animalImage,
                "imageError",
                "Only JPG, PNG, GIF and WEBP are allowed."
            );
            valid = false;
        }

        if (file.size > 5 * 1024 * 1024) {
            showError(
                animalImage,
                "imageError",
                "Image size must not exceed 5 MB."
            );
            valid = false;
        }
    }

    //Price validation
    if (
        price.value === "" ||
        !Number.isFinite(Number(price.value)) ||
        Number(price.value) <= 0
    ) {

        showError(
            price,
            "priceError",
            "Enter a valid positive price."
        );
        valid = false;
    }

    //Submit form to PHP
    if (valid) {
        listingForm.submit();
    }
});

function showError(input, errorId, message) {
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
    document.getElementById(errorId).textContent = message;
}

function clearFieldError(errorId, input) {
    document.getElementById(errorId).textContent = "";
    input.classList.remove("errorBorder");
    input.classList.remove("successBorder");
}

function clearErrors() {
    const errors = document.querySelectorAll(".error");
    errors.forEach(function(item) {
        item.textContent = "";
    });

    const fields = listingForm.querySelectorAll("input, select");
    fields.forEach(function(field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
}