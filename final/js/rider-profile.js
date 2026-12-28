// rider-profile.js - saves the rider profile in the users table with AJAX.

var profileForm = document.getElementById("rider-profile-form");
var saveMessage = document.getElementById("save-msg");
var fullName = document.getElementById("full-name");
var phone = document.getElementById("phone");
var area = document.getElementById("area");
var saveButton = document.getElementById("save-btn");

function showProfileErrors(errors) {
    var fields = ["name", "phone", "area", "vehicle"];
    for (var i = 0; i < fields.length; i++) {
        var errorBox = document.getElementById("error-" + fields[i]);
        if (errorBox) {
            errorBox.textContent = errors[fields[i]] || "";
        }
    }
}

async function saveProfile(event) {
    event.preventDefault();
    saveButton.disabled = true;
    saveMessage.textContent = "";
    showProfileErrors({});

    var vehicleInput = document.querySelector('input[name="vehicle"]:checked');
    var profile = {
        name: fullName.value.trim(),
        phone: phone.value.trim(),
        area: area.value,
        vehicle: vehicleInput ? vehicleInput.value : ""
    };

    try {
        var result = await callAjax("index.php?action=ajax-rider-profile-save", "POST", profile);
        if (result.status === 200) {
            saveMessage.textContent = "Profile saved.";
        } else if (result.status === 400) {
            showProfileErrors(result.data.errors || {});
            saveMessage.textContent = "Please correct the highlighted information.";
        } else if (result.status === 401) {
            goToLogin();
            return;
        } else {
            saveMessage.textContent = result.data.error || "Could not save the profile.";
        }
    } catch (error) {
        saveMessage.textContent = "Could not save the profile. Please try again.";
    }

    saveButton.disabled = false;
}

profileForm.addEventListener("submit", saveProfile);
