<?php
// orders.php — Cozy Boba | Place Order (multi-item, queue-first)
// Demonstrates: POST handling, OOP, JS dynamic form, invoice generation

require_once 'db.php';
require_once 'classes/Product.php';
require_once 'classes/Order.php';

$success = isset($_GET['success']) ? urldecode($_GET['msg'] ?? '') : '';
$error   = '';

// ── Handle POST ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $customerName = trim($_POST['customer_name'] ?? '');
  $items        = $_POST['items'] ?? [];

  if (empty($customerName)) {
    $error = 'Please enter a customer name.';
  } elseif (empty($items)) {
    $error = 'Please add at least one item to the order.';
  } else {
    $invoiceNo = generateInvoice($conn);
    $order     = new Order($invoiceNo, $customerName);
    $valid     = true;

    foreach ($items as $item) {
      $category  = trim($item['category'] ?? 'Milk Tea');
      $itemName  = trim($item['item_name'] ?? '');
      $size      = trim($item['size'] ?? '');
      $toppings  = trim($item['toppings'] ?? 'None');
      $addons    = trim($item['addons'] ?? 'None');
      $unitPrice = (float)($item['unit_price'] ?? 0);
      $quantity  = (int)($item['quantity'] ?? 1);

      if (!$itemName || $unitPrice <= 0 || $quantity < 1) {
        $valid = false;
        $error = 'One or more items are incomplete. Please check your order.';
        break;
      }

      $order->addItem([
        'category'   => $category,
        'item_name'  => $itemName,
        'size'       => $size,
        'toppings'   => $toppings,
        'addons'     => $addons,
        'unit_price' => $unitPrice,
        'quantity'   => $quantity,
      ]);
    }

    if ($valid) {
      // ── Inventory check before placing order ───────────
      $shortages = $order->checkIngredients($conn);
      if (!empty($shortages)) {
        $valid = false;
        $error = '⚠️ Cannot place order — insufficient ingredients:<br>'
          . '<ul style="margin:.5rem 0 0 1.2rem">'
          . implode('', array_map(fn($s) => "<li>{$s}</li>", $shortages))
          . '</ul>';
      }
    }

    if ($valid) {
      if ($order->saveToQueue($conn)) {
        $total = $order->getGrandTotal();
        // POST/Redirect/GET — redirect with success param to prevent re-submission on refresh
        $msg = urlencode("Order queued! Invoice: <strong>{$invoiceNo}</strong> — Total: <strong>₱" . number_format($total, 2) . "</strong>. Check the <a href='queue.php'>Queue</a> to update status.");
        header("Location: orders.php?success=1&msg={$msg}");
        exit;
      } else {
        $error = 'Database error: ' . mysqli_error($conn);
      }
    }
  }
}

// ── Menu data ─────────────────────────────────────────────────
$allItems = [
  'Milk Tea' => [
    'Chocolate'      => ['Small' => 89,  'Medium' => 109, 'Large' => 129],
    'Strawberry'     => ['Small' => 89,  'Medium' => 109, 'Large' => 129],
    'Mango'          => ['Small' => 89,  'Medium' => 109, 'Large' => 129],
    'Taro'           => ['Small' => 89,  'Medium' => 109, 'Large' => 129],
    'Dark Chocolate' => ['Small' => 89,  'Medium' => 109, 'Large' => 129],
    'Mocha'          => ['Small' => 89,  'Medium' => 109, 'Large' => 129],
    'Salted Caramel' => ['Small' => 119, 'Medium' => 149, 'Large' => 179],
    'Matcha'         => ['Small' => 119, 'Medium' => 149, 'Large' => 179],
    'Cheesecake'     => ['Small' => 119, 'Medium' => 149, 'Large' => 179],
  ],
  'Pizza' => [
    'Cheese Pizza'    => 149,
    'Pepperoni Pizza' => 169,
    'Hawaiian Pizza'  => 169,
  ],
  'Nachos' => [
    'Classic Nachos' => 99,
    'Loaded Nachos'  => 129,
  ],
  'Donuts' => [
    'Glazed Donut'        => 45,
    'Chocolate Donut'     => 49,
    'Strawberry Frosted'  => 49,
  ],
];

$toppingsList = ['None', 'Tapioca Pearls', 'Coconut Jelly', 'Pudding', 'Cheese Foam', 'Grass Jelly', 'Lychee Popping Boba'];
$addonsList   = ['None' => 0, 'Tapioca Pearls' => 15, 'Coconut Jelly' => 15, 'Pudding' => 20, 'Cheese Foam' => 25, 'Grass Jelly' => 15, 'Lychee Popping Boba' => 20];

$activePage = 'orders';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cozy Boba — Place Order</title>
  <?php include 'style.php'; ?>
  <style>
    .order-wrap {
      max-width: 900px;
      margin: 2rem auto 4rem;
      padding: 0 1.5rem;
    }

    /* ORDER ITEM ROW */
    .order-item-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 3px 14px rgba(0, 0, 0, .06);
      margin-bottom: 1.2rem;
      overflow: hidden;
      animation: slideIn .3s ease;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    .oic-header {
      background: linear-gradient(135deg, var(--primary-pale), #ddf0ed);
      padding: .75rem 1.2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--border);
    }

    .oic-label {
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--primary-d);
    }

    .oic-body {
      padding: 1.2rem;
    }

    .form-row {
      display: grid;
      gap: 1rem;
      margin-bottom: 1rem;
    }

    .form-row-2 {
      grid-template-columns: 1fr 1fr;
    }

    .form-row-3 {
      grid-template-columns: 1fr 1fr 1fr;
    }

    .form-row-4 {
      grid-template-columns: 2fr 1fr 1fr 1fr;
    }

    /* ADD ITEM BTN */
    .add-item-btn {
      width: 100%;
      padding: .85rem;
      background: var(--primary-pale);
      border: 2px dashed var(--primary);
      border-radius: 14px;
      color: var(--primary-d);
      font-size: .9rem;
      font-weight: 600;
      cursor: pointer;
      transition: background .2s;
      margin-bottom: 1.5rem;
      font-family: 'DM Sans', sans-serif;
    }

    .add-item-btn:hover {
      background: #cce9e5;
    }

    /* GRAND TOTAL */
    .grand-total-card {
      background: linear-gradient(135deg, var(--brown), #6b4226);
      border-radius: 16px;
      padding: 1.4rem 1.6rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
    }

    .grand-total-card .gt-label {
      color: rgba(255, 255, 255, .7);
      font-size: .85rem;
      text-transform: uppercase;
      letter-spacing: .08em;
    }

    .grand-total-card .gt-amount {
      font-family: 'DM Serif Display', serif;
      font-size: 2.2rem;
      color: #fff;
    }

    .items-container {
      margin-bottom: .5rem;
    }

    @media (max-width: 640px) {

      .form-row-3,
      .form-row-4 {
        grid-template-columns: 1fr 1fr;
      }

      .form-row-2 {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <?php include 'nav.php'; ?>

  <div class="page-header">
    <div class="page-header-inner">
      <div>
        <h1>🧋 Place an Order</h1>
        <p>Add multiple items and submit as one invoice.</p>
      </div>
    </div>
  </div>

  <div class="order-wrap">

    <?php if ($success): ?>
      <div class="alert alert-success">✅ <?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" id="orderForm">

      <!-- Customer -->
      <div class="card" style="margin-bottom:1.5rem">
        <div class="card-header">Customer Details</div>
        <div class="card-body">
          <label>Customer Name <span class="req">*</span></label>
          <input type="text" name="customer_name" id="customer_name"
            placeholder="e.g. Maria Santos"
            value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" required>
        </div>
      </div>

      <!-- Items -->
      <div class="card" style="margin-bottom:1.5rem">
        <div class="card-header">Order Items</div>
        <div class="card-body">
          <div class="items-container" id="itemsContainer">
            <!-- JS will inject items here -->
          </div>
          <button type="button" class="add-item-btn" onclick="addItem()">+ Add Another Item</button>
        </div>
      </div>

      <!-- Grand Total -->
      <div class="grand-total-card">
        <div class="gt-label">Grand Total</div>
        <div class="gt-amount" id="grandTotalDisplay">₱0.00</div>
      </div>

      <button type="submit" class="btn btn-primary btn-full" style="padding:1rem;font-size:1rem">
        🛒 Place Order (Send to Queue)
      </button>

    </form>
  </div>

  <footer>© <?= date('Y') ?> Cozy Boba — All rights reserved.</footer>

  <script>
    // ── Price data ────────────────────────────────────────────────
    const menuData = <?= json_encode($allItems) ?>;
    const toppingsList = <?= json_encode($toppingsList) ?>;
    const addonsList = <?= json_encode($addonsList) ?>;

    let itemCount = 0;
    let stockAvailable = {}; // populated on load from check_stock.php

    // Fetch stock availability once on page load
    async function loadStockAvailability() {
      try {
        const res = await fetch('check_stock.php');
        const data = await res.json();
        stockAvailable = data.available || {};
        // Re-apply availability to any already-rendered item rows
        document.querySelectorAll('[id^="item-name-"]').forEach(sel => {
          const idx = sel.id.replace('item-name-', '');
          const cat = document.getElementById(`cat-${idx}`)?.value;
          if (cat) applyStockToItemSelect(idx, cat);
        });
      } catch (e) {
        /* silently ignore if endpoint is unreachable */ }
    }

    function applyStockToItemSelect(idx, cat) {
      const sel = document.getElementById(`item-name-${idx}`);
      if (!sel || !stockAvailable[cat]) return;
      Array.from(sel.options).forEach(opt => {
        const avail = stockAvailable[cat][opt.value];
        if (avail === false) {
          opt.text = opt.value + ' (out of stock)';
          opt.disabled = true;
          opt.style.color = '#aaa';
        } else {
          opt.text = opt.value;
          opt.disabled = false;
          opt.style.color = '';
        }
      });
      // If the currently selected option is disabled, pick first available
      if (sel.options[sel.selectedIndex]?.disabled) {
        const firstOk = Array.from(sel.options).find(o => !o.disabled);
        if (firstOk) sel.value = firstOk.value;
        onItemChange(idx);
      }
    }

    function getCategoryEmoji(cat) {
      const map = {
        'Milk Tea': '🧋',
        'Pizza': '🍕',
        'Nachos': '🧀',
        'Donuts': '🍩'
      };
      return map[cat] || '🍽';
    }

    function buildToppingsOptions() {
      return toppingsList.map(t => `<option value="${t}">${t}</option>`).join('');
    }

    function buildAddonsOptions() {
      return Object.entries(addonsList).map(([name, price]) =>
        `<option value="${name}" data-price="${price}">${name}${price > 0 ? ' (+₱'+price+')' : ''}</option>`
      ).join('');
    }

    function buildItemOptions(cat) {
      const items = menuData[cat] || {};
      if (cat === 'Milk Tea') {
        return Object.keys(items).map(n => `<option value="${n}">${n}</option>`).join('');
      }
      return Object.keys(items).map(n => `<option value="${n}">${n}</option>`).join('');
    }

    function addItem() {
      const idx = itemCount++;
      const container = document.getElementById('itemsContainer');
      const div = document.createElement('div');
      div.className = 'order-item-card';
      div.id = `item-${idx}`;

      const cats = Object.keys(menuData);
      const catOptions = cats.map(c => `<option value="${c}">${getCategoryEmoji(c)} ${c}</option>`).join('');

      div.innerHTML = `
    <div class="oic-header">
      <span class="oic-label">Item ${idx + 1}</span>
      <button type="button" onclick="removeItem(${idx})" class="btn btn-danger btn-sm">✕ Remove</button>
    </div>
    <div class="oic-body">
      <div class="form-row form-row-2" style="margin-bottom:.9rem">
        <div>
          <label>Category</label>
          <select name="items[${idx}][category]" id="cat-${idx}" onchange="onCatChange(${idx})">
            ${catOptions}
          </select>
        </div>
        <div>
          <label>Item <span class="req">*</span></label>
          <select name="items[${idx}][item_name]" id="item-name-${idx}" onchange="onItemChange(${idx})">
            ${buildItemOptions('Milk Tea')}
          </select>
        </div>
      </div>
      <div class="form-row form-row-4">
        <div id="size-wrap-${idx}">
          <label>Size <span class="req">*</span></label>
          <select name="items[${idx}][size]" id="size-${idx}" onchange="onSizeChange(${idx})">
            <option value="Small">Small</option>
            <option value="Medium">Medium</option>
            <option value="Large">Large</option>
          </select>
        </div>
        <div>
          <label>Unit Price</label>
          <input type="number" name="items[${idx}][unit_price]" id="uprice-${idx}" step="0.01" readonly placeholder="₱0.00">
        </div>
        <div>
          <label>Qty <span class="req">*</span></label>
          <input type="number" name="items[${idx}][quantity]" id="qty-${idx}" min="1" value="1" oninput="calcItemTotal(${idx})">
        </div>
        <div>
          <label>Item Total</label>
          <input type="number" id="itotal-${idx}" readonly step="0.01" placeholder="₱0.00">
        </div>
      </div>
      <div class="form-row form-row-2" style="margin-bottom:0">
        <div>
          <label>Toppings</label>
          <select name="items[${idx}][toppings]">${buildToppingsOptions()}</select>
        </div>
        <div>
          <label>Add-ons</label>
          <select name="items[${idx}][addons]">${buildAddonsOptions()}</select>
        </div>
      </div>
    </div>
  `;
      container.appendChild(div);
      onCatChange(idx);
      applyStockToItemSelect(idx, document.getElementById(`cat-${idx}`).value);
    }

    function removeItem(idx) {
      const el = document.getElementById(`item-${idx}`);
      if (el) el.remove();
      updateGrandTotal();
    }

    function onCatChange(idx) {
      const cat = document.getElementById(`cat-${idx}`).value;
      const itemSel = document.getElementById(`item-name-${idx}`);
      const sizeWrap = document.getElementById(`size-wrap-${idx}`);
      const sizeSel = document.getElementById(`size-${idx}`);

      // Rebuild item options
      const items = menuData[cat] || {};
      itemSel.innerHTML = Object.keys(items).map(n => `<option value="${n}">${n}</option>`).join('');

      // Show/hide size for Milk Tea only
      if (cat === 'Milk Tea') {
        sizeWrap.style.display = '';
      } else {
        sizeWrap.style.display = 'none';
        sizeSel.value = '';
      }
      applyStockToItemSelect(idx, cat);
      onItemChange(idx);
    }

    function onItemChange(idx) {
      const cat = document.getElementById(`cat-${idx}`).value;
      const name = document.getElementById(`item-name-${idx}`).value;
      const size = document.getElementById(`size-${idx}`)?.value || '';
      const items = menuData[cat] || {};

      let price = 0;
      if (cat === 'Milk Tea') {
        price = (items[name] && items[name][size]) ? items[name][size] : 0;
      } else {
        price = items[name] || 0;
      }

      document.getElementById(`uprice-${idx}`).value = price.toFixed(2);
      calcItemTotal(idx);
    }

    function onSizeChange(idx) {
      onItemChange(idx);
    }

    function calcItemTotal(idx) {
      const up = parseFloat(document.getElementById(`uprice-${idx}`)?.value) || 0;
      const qty = parseInt(document.getElementById(`qty-${idx}`)?.value) || 0;
      const tot = up * qty;
      const totEl = document.getElementById(`itotal-${idx}`);
      if (totEl) totEl.value = tot.toFixed(2);
      updateGrandTotal();
    }

    function updateGrandTotal() {
      let grand = 0;
      document.querySelectorAll('[id^="itotal-"]').forEach(el => {
        grand += parseFloat(el.value) || 0;
      });
      document.getElementById('grandTotalDisplay').textContent = '₱' + grand.toFixed(2);
    }

    // Init with one item, then load stock availability
    addItem();
    loadStockAvailability();
  </script>
</body>

</html>