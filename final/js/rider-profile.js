// rider-profile.js - saves the rider profile with AJAX (no page reload)

var saveBtn = document.getElementById('save-btn');
var saveMsg = document.getElementById('save-msg');

async function saveProfile() {
  var fullName = document.getElementById('full-name').value.trim();
  var phone = document.getElementById('phone').value.trim();
  var vehicle = document.querySelector('input[name="vehicle"]:checked');

  // quick check in the browser; the server checks again
  if (fullName === '' || phone === '') {
    saveMsg.textContent = 'Please fill in your name and phone';
    return;
  }

  var body = {
    name: fullName,
    phone: phone,
    area: document.getElementById('area').value,
    vehicle: vehicle ? vehicle.value : ''
  };

  var result = await callApi('api.php?action=rider-profile-save', 'POST', body);
  if (result.status === 200) {
    saveMsg.textContent = 'Profile saved';
  } else if (result.data.errors) {
    // show the first message the server sent
    for (var key in result.data.errors) {
      saveMsg.textContent = result.data.errors[key];
      break;
    }
  } else {
    saveMsg.textContent = result.data.error;
  }
}

saveBtn.addEventListener('click', saveProfile);
