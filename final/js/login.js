const form = document.getElementById("login_form");
const email = document.getElementById("email");
const password = document.getElementById("password");

const roleError = document.getElementById("roleError");
const emailError = document.getElementById("emailError");
const passwordError = document.getElementById("passwordError");

form.addEventListener("submit", function(event) {
    event.preventDefault();
    clearErrors();
    let valid = true;

    const selectedRole = document.querySelector(
        'input[name="role"]:checked'
    );

    //Email validation
    if (email.value.trim() === "") {
        showError(email, emailError, "Email is required.");
        valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        showError(email, emailError, "Invalid email address.");
        valid = false;
    }

    //Password validation
    if (password.value === "") {
        showError(password, passwordError, "Password is required.");
        valid = false;
    }

    // Role validation
    if (selectedRole === null) {
        roleError.textContent = "Please select your role.";
        valid = false;
    }

    // Submit form to PHP
    if (valid) {
        form.submit();
    }
});

function showError(input, errorElement, message) {
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
    errorElement.textContent = message;
}

function clearErrors() {
    const errors = document.querySelectorAll(".error");
    errors.forEach(function(item) {
        item.textContent = "";
    });
    const fields = document.querySelectorAll("input");
    fields.forEach(function(field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
}