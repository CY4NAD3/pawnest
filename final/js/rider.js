// rider.js - My deliveries. The list comes from the database as JSON (AJAX).
// One button moves a delivery one step: picked up -> out for delivery -> delivered.

var deliveryList = document.getElementById('delivery-list');

// what the colour tag says, and which css class it uses
var tags = {
  pending:          { text: 'Assigned',         css: 'assigned' },
  processing:       { text: 'Assigned',         css: 'assigned' },
  ready:            { text: 'Ready to pick up', css: 'assigned' },
  picked_up:        { text: 'Picked up',        css: 'picked' },
  out_for_delivery: { text: 'Out for delivery', css: 'out' }
};

// the text of the button for each status ("" = not ready yet, so no button)
var buttonText = {
  ready: 'Mark picked up',
  picked_up: 'Mark out for delivery',
  out_for_delivery: 'Mark delivered'
};

async function loadDeliveries() {
  try {
    var result = await callApi('api.php?action=rider-deliveries', 'GET');
    if (result.status === 401 || result.status === 403) {
      window.location.href = 'index.php?action=login';
      return;
    }
    showStats(result.data.stats);
    showDeliveries(result.data.deliveries);
  } catch (err) {
    deliveryList.textContent = 'Could not load your deliveries. Please reload the page.';
  }
}

function showStats(stats) {
  document.getElementById('assigned-count').textContent = stats.assigned;
  document.getElementById('delivered-count').textContent = stats.today;
  document.getElementById('pending-count').textContent = stats.pending;
}

function showDeliveries(deliveries) {
  deliveryList.innerHTML = '';
  document.getElementById('no-deliveries').style.display = deliveries.length === 0 ? 'block' : 'none';

  for (var i = 0; i < deliveries.length; i++) {
    deliveryList.appendChild(makeDelivery(deliveries[i]));
  }
}

function makeDelivery(d) {
  var box = makeEl('div', 'delivery');

  var info = makeEl('div', 'delivery-info');
  info.appendChild(makeEl('h3', '', '#' + d.order_id + ' · ' + d.delivery_address));
  info.appendChild(makeEl('p', '', d.items));
  info.appendChild(makeEl('p', '', d.customer + ' · ' + d.phone));
  if (Number(d.has_pet) === 1) {
    info.appendChild(makeEl('span', 'pill live-note', 'Live pet · handle with care'));
  }

  var tag = tags[d.status];
  var statusBox = makeEl('div', 'delivery-status');
  statusBox.appendChild(makeEl('span', 'pill ' + tag.css, tag.text));

  var button;
  if (buttonText[d.status]) {
    button = makeEl('button', d.status === 'out_for_delivery' ? 'mark-btn main' : 'mark-btn', buttonText[d.status]);
    button.addEventListener('click', function () {
      nextStep(d.order_id);
    });
  } else {
    button = makeEl('button', 'mark-btn', 'Waiting for seller');
    button.disabled = true;
  }

  box.appendChild(info);
  box.appendChild(statusBox);
  box.appendChild(button);
  return box;
}

async function nextStep(orderId) {
  var result = await callApi('api.php?action=rider-next', 'POST', { order_id: orderId });
  if (result.status !== 200) {
    alert(result.data.error);
  }
  loadDeliveries();
}

loadDeliveries();
