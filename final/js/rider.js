// rider.js - updates the logged-in rider's delivery through AJAX.

var deliveryButtons = document.querySelectorAll(".mark-btn");
var riderMessage = document.getElementById("rider-message");

async function updateDelivery(button) {
    var orderId = Number(button.dataset.orderId);
    button.disabled = true;
    riderMessage.textContent = "";

    try {
        var result = await callAjax("index.php?action=ajax-rider-next", "POST", {
            order_id: orderId
        });

        if (result.status === 200) {
            // Reload the page so the status and all three numbers come from MySQL again.
            window.location.reload();
            return;
        }

        if (result.status === 401) {
            goToLogin();
            return;
        }
        riderMessage.textContent = result.data.error || "Could not update this delivery.";
    } catch (error) {
        riderMessage.textContent = "Could not update this delivery. Please try again.";
    }

    button.disabled = false;
}

for (var i = 0; i < deliveryButtons.length; i++) {
    deliveryButtons[i].addEventListener("click", function () {
        updateDelivery(this);
    });
}
