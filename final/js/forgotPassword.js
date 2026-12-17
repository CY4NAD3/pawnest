const form = document.getElementById("forgotPasswordForm");
const email = document.getElementById("email");
const newPassword = document.getElementById("newPassword");
const confirmPassword = document.getElementById("confirmPassword");
const showPassword = document.getElementById("showPassword");

form.addEventListener("submit", function(event) {
    event.preventDefault();
    clearErrors();

    let valid = true;

    //Validate Email
    if (email.value.trim() === "") {
        showError(email, "emailError", "Email is required.");
        valid = false;
    }
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        showError(email, "emailError", "Enter a valid email address.");
        valid = false;
    }
    else {
        showSuccess(email);
    }

    //Validate New Password
    if (newPassword.value.trim() === "") {
        showError(newPassword, "newPasswordError", "New password is required.");
        valid = false;
    }
    else if (newPassword.value.length < 8) {
        showError(newPassword, "newPasswordError", "Password must be at least 8 characters.");
        valid = false;
    }
    else {
        showSuccess(newPassword);
    }

    //Validate Confirm Password
    if (confirmPassword.value.trim() === "") {
        showError(confirmPassword, "confirmPasswordError", "Please confirm your password.");
        valid = false;
    }
    else if (confirmPassword.value !== newPassword.value) {
        showError(confirmPassword, "confirmPasswordError", "Passwords do not match.");
        valid = false;
    }
    else {
        showSuccess(confirmPassword);
    }

    if (valid) {
        form.submit();
    }

});


//Show or Hide Password
showPassword.addEventListener("change", function() {

    if (showPassword.checked) {
        newPassword.type = "text";
        confirmPassword.type = "text";
    }
    else {
        newPassword.type = "password";
        confirmPassword.type = "password";
    }

});

function showError(input, errorId, message) {

    input.classList.add("errorBorder");
    input.classList.remove("successBorder");

    document.getElementById(errorId).innerHTML = message;

}

function showSuccess(input) {

    input.classList.remove("errorBorder");
    input.classList.add("successBorder");
}

function clearErrors() {

    let errors = document.querySelectorAll(".error");
    
    errors.forEach(function(item) {
        item.innerHTML = "";
    });

    let fields = document.querySelectorAll("input");

    fields.forEach(function(field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });

}