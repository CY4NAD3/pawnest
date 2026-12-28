const form = document.getElementById("registerForm");
form.addEventListener("submit", function(event){
    event.preventDefault();
    clearErrors();

    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirmPassword");
    let address = document.getElementById("address");
    let gender = document.querySelector('input[name="gender"]:checked');
    let role = document.querySelector('input[name="role"]:checked');

    let valid = true;

    //Name Validation
    if(name.value.trim() === ""){
        showError(name, "nameError", "Name is required");
        valid = false;
    }
    else if(!/^[A-Za-z ]+$/.test(name.value.trim())){
        showError(name, "nameError", "Only letters are allowed.");
        valid = false;
    }
    else{
        showSuccess(name);
    }

    //Email Validation
    if(email.value.trim() === ""){
        showError(email, "emailError", "Email is required.");
        valid = false;
    }
    else if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())){
        showError(email, "emailError", "Invalid email address.");
        valid = false;
    }
    else{
        showSuccess(email);
    }

    //Password Validation
    if(password.value === ""){
        showError(password, "passwordError", "Password is required.");
        valid = false;
    }
    else if(password.value.length < 6){
        showError(password, "passwordError", "Password must be at least 6 characters.");
        valid = false;
    }
    else{
        showSuccess(password);
    }

    //Confirm Password Validation
    if(confirmPassword.value === ""){
        showError(confirmPassword, "confirmPasswordError", "Please confirm your password.");
        valid = false;
    }
    else if(confirmPassword.value !== password.value){
        showError(confirmPassword, "confirmPasswordError", "Passwords do not match.");
        valid = false;
    }
    else{
        showSuccess(confirmPassword);
    }

    //Role Validation
    if(role === null){
        document.getElementById("roleError").textContent = "Please select your role.";
        valid = false;
    }

    //Gender Validation
    if(gender === null){
        document.getElementById("genderError").textContent = "Please select your gender.";
        valid = false;
    }

    //Address Validation
    if(address.value.trim() === ""){
        showError(address, "addressError", "Address is required.");
        valid = false;
    }
    else if(address.value.trim().length < 10){
        showError(address, "addressError", "Address must be at least 10 characters.");
        valid = false;
    }
    else{
        showSuccess(address);
    }

    if(valid){
        form.submit();
    }
});

function showError(input, errorId, message) {
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
    document.getElementById(errorId).textContent = message;
}

function showSuccess(input) {
    input.classList.remove("errorBorder");
    input.classList.add("successBorder");
}

function clearErrors() {
    let errors = document.querySelectorAll(".error");

    errors.forEach(function(item) {
        item.textContent = "";
    });

    let fields = document.querySelectorAll("input, textarea");

    fields.forEach(function(field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
}