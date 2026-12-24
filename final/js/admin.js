// admin.js - the admin dashboard. All data comes from index.php through AJAX.
// After every change the page asks the server for the fresh data and draws it again.

var data = null;

var statusText = {
  pending: 'Pending', approved: 'Approved', rejected: 'Rejected', active: 'Active', blocked: 'Blocked',
  processing: 'Processing', ready: 'Ready', picked_up: 'Picked up',
  out_for_delivery: 'Out for delivery', delivered: 'Delivered', cancelled: 'Cancelled'
};
var orderStatuses = ['pending', 'processing', 'ready', 'picked_up', 'out_for_delivery', 'delivered', 'cancelled'];
var titles = {
  dashboard: 'Dashboard Overview', listings: 'Listing Management', users: 'User Management',
  categories: 'Category Management', orders: 'Order Management', riders: 'Rider Assignment'
};

// ---------- small helpers ----------
function statusTag(status) {
  return makeEl('span', 'status ' + status, statusText[status] || status);
}

function textCell(text) {
  return makeEl('td', '', text);
}

function emptyRow(tbody, columns, text) {
  var row = document.createElement('tr');
  var cell = makeEl('td', 'empty-row', text);
  cell.colSpan = columns;
  row.appendChild(cell);
  tbody.appendChild(row);
}

function actionButton(text, className, onClick) {
  var button = makeEl('button', 'action-btn ' + className, text);
  button.type = 'button';
  button.addEventListener('click', onClick);
  return button;
}

var toastTimer = null;
function showMessage(text) {
  var box = document.getElementById('admin-message');
  box.textContent = text;
  box.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(function () {
    box.classList.remove('show');
  }, 2500);
}

// send a change to the server, then load everything again
async function sendChange(action, body, okText) {
  var result = await callAjax('index.php?action=ajax-' + action, 'POST', body);
  if (result.status === 200 || result.status === 201) {
    showMessage(okText);
  } else {
    showMessage(result.data.error);
  }
  loadData();
}

// ---------- load and draw ----------
async function loadData() {
  try {
    var result = await callAjax('index.php?action=ajax-admin-data', 'GET');
    if (result.status === 401 || result.status === 403) {
      window.location.href = 'index.php?action=login';
      return;
    }
    data = result.data;
    renderAll();
  } catch (err) {
    showMessage('Could not load the data. Please reload the page.');
  }
}

function renderAll() {
  renderStats();
  renderRecentOrders();
  renderPendingPreview();
  renderListings();
  renderUsers();
  renderCategories();
  renderOrders();
  renderRiders();
}

function renderStats() {
  document.getElementById('stat-users').textContent = data.stats.users;
  document.getElementById('stat-pending').textContent = data.stats.pending;
  document.getElementById('stat-orders').textContent = data.stats.orders;
  document.getElementById('stat-revenue').textContent = money(data.stats.revenue);
}

function renderRecentOrders() {
  var tbody = document.getElementById('recent-orders');
  tbody.innerHTML = '';
  for (var i = 0; i < data.orders.length && i < 4; i++) {
    var o = data.orders[i];
    var row = document.createElement('tr');
    row.appendChild(textCell('#' + o.order_id));
    row.appendChild(textCell(o.customer));
    row.appendChild(textCell(o.created_at.substring(0, 10)));
    row.appendChild(textCell(money(o.total_amount)));
    var cell = document.createElement('td');
    cell.appendChild(statusTag(o.status));
    row.appendChild(cell);
    tbody.appendChild(row);
  }
  if (data.orders.length === 0) {
    emptyRow(tbody, 5, 'No orders yet.');
  }
}

function renderPendingPreview() {
  var box = document.getElementById('pending-preview');
  box.innerHTML = '';
  var found = 0;
  for (var i = 0; i < data.listings.length; i++) {
    var l = data.listings[i];
    if (l.status === 'pending') {
      box.appendChild(makeEl('p', '', l.name + ' · ' + l.seller + ' · ' + money(l.price)));
      found++;
    }
  }
  if (found === 0) {
    box.appendChild(makeEl('p', '', 'No pending listings.'));
  }
}

function renderListings() {
  var tbody = document.getElementById('listings-table');
  tbody.innerHTML = '';
  for (var i = 0; i < data.listings.length; i++) {
    tbody.appendChild(makeListingRow(data.listings[i]));
  }
  if (data.listings.length === 0) {
    emptyRow(tbody, 6, 'No listings yet.');
  }
}

function makeListingRow(l) {
  var row = document.createElement('tr');
  var nameCell = document.createElement('td');
  nameCell.appendChild(makeEl('strong', '', l.name));
  var statusCell = document.createElement('td');
  statusCell.appendChild(statusTag(l.status));
  var actionCell = document.createElement('td');

  if (l.status === 'pending') {
    actionCell.appendChild(actionButton('Approve', 'approve', function () {
      sendChange('admin-listing', { id: l.product_id, status: 'approved' }, 'Listing approved.');
    }));
    actionCell.appendChild(actionButton('Reject', 'reject', function () {
      sendChange('admin-listing', { id: l.product_id, status: 'rejected' }, 'Listing rejected.');
    }));
  } else {
    actionCell.textContent = '—';
  }

  row.appendChild(nameCell);
  row.appendChild(textCell(l.seller));
  row.appendChild(textCell(l.category));
  row.appendChild(textCell(money(l.price)));
  row.appendChild(statusCell);
  row.appendChild(actionCell);
  return row;
}

function renderUsers() {
  var tbody = document.getElementById('users-table');
  tbody.innerHTML = '';
  for (var i = 0; i < data.users.length; i++) {
    tbody.appendChild(makeUserRow(data.users[i]));
  }
}

function makeUserRow(u) {
  var row = document.createElement('tr');
  var nameCell = document.createElement('td');
  nameCell.appendChild(makeEl('strong', '', u.name));
  var statusCell = document.createElement('td');
  statusCell.appendChild(statusTag(u.status));
  var actionCell = document.createElement('td');

  if (u.role === 'admin') {
    actionCell.textContent = '—';
  } else if (u.status === 'active') {
    actionCell.appendChild(actionButton('Block', 'danger', function () {
      sendChange('admin-user', { id: u.user_id, status: 'blocked' }, 'User blocked.');
    }));
  } else {
    actionCell.appendChild(actionButton('Activate', 'approve', function () {
      sendChange('admin-user', { id: u.user_id, status: 'active' }, 'User activated.');
    }));
  }

  row.appendChild(nameCell);
  row.appendChild(textCell(u.email));
  row.appendChild(textCell(u.role));
  row.appendChild(statusCell);
  row.appendChild(actionCell);
  return row;
}

function renderCategories() {
  var list = document.getElementById('category-list');
  list.innerHTML = '';
  for (var i = 0; i < data.categories.length; i++) {
    list.appendChild(makeChip(data.categories[i]));
  }
}

function makeChip(c) {
  var chip = makeEl('span', 'category-chip', c.name + ' (' + (c.type === 'pet' ? 'pets' : 'supplies') + ')');
  var button = makeEl('button', '', '×');
  button.type = 'button';
  button.addEventListener('click', function () {
    if (confirm('Remove the category "' + c.name + '"?')) {
      sendChange('admin-category-remove', { id: c.category_id }, 'Category removed.');
    }
  });
  chip.appendChild(button);
  return chip;
}

function renderOrders() {
  var tbody = document.getElementById('orders-table');
  tbody.innerHTML = '';
  for (var i = 0; i < data.orders.length; i++) {
    tbody.appendChild(makeOrderRow(data.orders[i]));
  }
  if (data.orders.length === 0) {
    emptyRow(tbody, 6, 'No orders yet.');
  }
}

function makeOrderRow(o) {
  var row = document.createElement('tr');
  var statusCell = document.createElement('td');
  statusCell.appendChild(statusTag(o.status));

  var select = document.createElement('select');
  for (var i = 0; i < orderStatuses.length; i++) {
    var option = makeEl('option', '', statusText[orderStatuses[i]]);
    option.value = orderStatuses[i];
    option.selected = orderStatuses[i] === o.status;
    select.appendChild(option);
  }
  select.addEventListener('change', function () {
    sendChange('admin-order-status', { id: o.order_id, status: select.value }, 'Order status updated.');
  });
  var selectCell = document.createElement('td');
  selectCell.appendChild(select);

  row.appendChild(textCell('#' + o.order_id));
  row.appendChild(textCell(o.customer));
  row.appendChild(textCell(o.items));
  row.appendChild(textCell(money(o.total_amount)));
  row.appendChild(statusCell);
  row.appendChild(selectCell);
  return row;
}

function renderRiders() {
  var tbody = document.getElementById('riders-table');
  tbody.innerHTML = '';
  for (var i = 0; i < data.orders.length; i++) {
    var o = data.orders[i];
    // a finished or cancelled order cannot get a new rider
    if (o.status !== 'delivered' && o.status !== 'cancelled') {
      tbody.appendChild(makeRiderRow(o));
    }
  }
  if (tbody.children.length === 0) {
    emptyRow(tbody, 5, 'No orders waiting for a rider.');
  }
}

function makeRiderRow(o) {
  var row = document.createElement('tr');
  var select = document.createElement('select');
  var none = makeEl('option', '', 'Not assigned');
  none.value = 0;
  select.appendChild(none);
  for (var i = 0; i < data.riders.length; i++) {
    var option = makeEl('option', '', data.riders[i].name);
    option.value = data.riders[i].user_id;
    option.selected = data.riders[i].user_id === o.rider_id;
    select.appendChild(option);
  }
  var selectCell = document.createElement('td');
  selectCell.appendChild(select);

  var actionCell = document.createElement('td');
  actionCell.appendChild(actionButton('Assign', 'neutral', function () {
    sendChange('admin-assign-rider', { order_id: o.order_id, rider_id: Number(select.value) }, 'Rider updated.');
  }));

  row.appendChild(textCell('#' + o.order_id));
  row.appendChild(textCell(o.customer));
  row.appendChild(textCell(o.delivery_type === 'home' ? o.delivery_address : 'Shop pickup'));
  row.appendChild(selectCell);
  row.appendChild(actionCell);
  return row;
}

// ---------- menu and category form ----------
function showView(view) {
  var views = document.getElementsByClassName('view');
  var links = document.getElementsByClassName('side-link');
  for (var i = 0; i < views.length; i++) {
    views[i].classList.remove('active');
  }
  for (var j = 0; j < links.length; j++) {
    links[j].classList.toggle('active', links[j].dataset.view === view);
  }
  document.getElementById('view-' + view).classList.add('active');
  document.getElementById('page-title').textContent = titles[view];

  // COOKIE: remember the open tab for 30 days. AdminController.php reads it
  document.cookie = 'pn_admin_tab=' + view + '; max-age=2592000; path=/; SameSite=Lax';
}

var sideLinks = document.getElementsByClassName('side-link');
for (var i = 0; i < sideLinks.length; i++) {
  sideLinks[i].addEventListener('click', function () {
    showView(this.dataset.view);
  });
}
var goButtons = document.querySelectorAll('[data-go]');
for (var j = 0; j < goButtons.length; j++) {
  goButtons[j].addEventListener('click', function () {
    showView(this.dataset.go);
  });
}

document.getElementById('category-form').addEventListener('submit', function (event) {
  event.preventDefault();
  var name = document.getElementById('category-name');
  if (name.value.trim() === '') {
    showMessage('Please type a category name.');
    return;
  }
  sendChange('admin-category-add', { name: name.value.trim(), type: document.getElementById('category-type').value }, 'Category added.');
  name.value = '';
});

showView(document.getElementById('admin-main').dataset.tab);   // open the tab from the cookie

loadData();
