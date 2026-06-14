<?php
// inventory.php — Cozy Boba | Inventory Management
// Demonstrates: OOP Inventory class, CRUD operations, stock tracking

require_once 'db.php';
require_once 'classes/Inventory.php';

$inv     = new Inventory($conn);
$message = '';
$msgType = 'success';

// ── Handle restock / edit ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  $id     = (int)($_POST['id'] ?? 0);

  if ($action === 'restock' && $id > 0) {
    $amount = (float)($_POST['amount'] ?? 0);
    if ($amount > 0) {
      $inv->restock($id, $amount);
      $message = "Stock restocked successfully by " . number_format($amount, 2) . ".";
    } else {
      $message = 'Enter a valid restock amount.';
      $msgType = 'error';
    }
  } elseif ($action === 'update' && $id > 0) {
    $stock = (float)($_POST['stock_level'] ?? 0);
    $inv->updateStock($id, $stock);
    $message = "Stock level updated.";
  }
}

$items    = $inv->getAll();
$lowItems = $inv->getLowStock();
$totalVal = $inv->getTotalValue();
$activePage = 'inventory';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cozy Boba — Inventory</title>
  <?php include 'style.php'; ?>
  <style>
    .inv-wrap {
      max-width: 1280px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
    }

    /* Stock bar */
    .stock-bar-wrap {
      height: 8px;
      background: #e8e0d8;
      border-radius: 4px;
      margin-top: 4px;
      overflow: hidden;
    }

    .stock-bar {
      height: 100%;
      border-radius: 4px;
      transition: width .4s ease;
    }

    .stock-ok .stock-bar {
      background: var(--primary);
    }

    .stock-warning .stock-bar {
      background: var(--warning);
    }

    .stock-low .stock-bar {
      background: var(--danger);
    }

    .stock-empty .stock-bar {
      background: #ccc;
    }

    /* Low stock alert box */
    .low-stock-banner {
      background: var(--warning-l);
      border: 1.5px solid #f0c060;
      border-radius: 14px;
      padding: 1rem 1.4rem;
      margin-bottom: 1.5rem;
      display: flex;
      align-items: flex-start;
      gap: .8rem;
    }

    .low-stock-banner ul {
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-top: .4rem;
    }

    .low-stock-banner li {
      background: var(--warning);
      color: #fff;
      padding: .2rem .7rem;
      border-radius: 20px;
      font-size: .78rem;
      font-weight: 600;
    }

    /* Table extras */
    td.stock-cell {
      min-width: 140px;
    }

    .stock-ok {
      color: var(--primary-d);
      font-weight: 600;
    }

    .stock-warning {
      color: var(--warning);
      font-weight: 600;
    }

    .stock-low {
      color: var(--danger);
      font-weight: 700;
    }

    .stock-empty {
      color: #aaa;
      font-style: italic;
    }

    /* Restock modal trigger */
    .restock-form {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
    }

    .restock-form input[type=number] {
      width: 80px;
      padding: .35rem .6rem;
      font-size: .82rem;
      border-radius: 8px;
    }

    /* Category pills */
    .cat-pills {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
      margin-bottom: 1.5rem;
    }

    .cat-pill {
      padding: .35rem .9rem;
      border-radius: 20px;
      background: var(--warm);
      color: var(--brown-l);
      font-size: .78rem;
      font-weight: 600;
      cursor: pointer;
      border: 1.5px solid var(--border);
      transition: background .2s;
    }

    .cat-pill:hover,
    .cat-pill.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }
  </style>
</head>

<body>
  <?php include 'nav.php'; ?>

  <div class="page-header">
    <div class="page-header-inner">
      <div>
        <h1>📦 Inventory</h1>
        <p>Track ingredients and stock levels. Auto-deducted when orders are placed.</p>
      </div>
      <div class="stats">
        <div class="stat-chip">
          <div class="sc-val"><?= count($items) ?></div>
          <div class="sc-lbl">Ingredients</div>
        </div>
        <div class="stat-chip">
          <div class="sc-val"><?= count($lowItems) ?></div>
          <div class="sc-lbl">⚠️ Low Stock</div>
        </div>
        <div class="stat-chip">
          <div class="sc-val">₱<?= number_format($totalVal, 0) ?></div>
          <div class="sc-lbl">Stock Value</div>
        </div>
      </div>
    </div>
  </div>

  <div class="inv-wrap">

    <?php if ($message): ?>
      <div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Low Stock Warning -->
    <?php if (!empty($lowItems)): ?>
      <div class="low-stock-banner">
        <span style="font-size:1.5rem">⚠️</span>
        <div>
          <strong style="color:var(--warning)">Low Stock Alert</strong>
          <p style="font-size:.85rem;color:var(--muted);margin:.2rem 0 .4rem">These ingredients need restocking:</p>
          <ul>
            <?php foreach ($lowItems as $li): ?>
              <li><?= htmlspecialchars($li['ingredient']) ?> (<?= number_format($li['stock_level'], 1) ?> <?= htmlspecialchars($li['unit']) ?>)</li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Ingredient</th>
            <th>Unit</th>
            <th>Stock Level</th>
            <th>Min Stock</th>
            <th>Cost/Unit</th>
            <th>Total Value</th>
            <th>Status</th>
            <th>Last Updated</th>
            <th>Restock</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $i => $item):
            $status    = $inv->getStockStatus((float)$item['stock_level'], (float)$item['min_stock']);
            $pct       = $item['min_stock'] > 0
              ? min(100, round($item['stock_level'] / ($item['min_stock'] * 3) * 100))
              : 0;
            $val       = (float)$item['stock_level'] * (float)$item['cost_per_unit'];
            $statusLabel = ['ok' => '✅ OK', 'warning' => '⚠️ Warning', 'low' => '🔴 Low', 'empty' => '⛔ Empty'];
          ?>
            <tr>
              <td style="color:var(--muted);font-size:.8rem"><?= $i + 1 ?></td>
              <td style="font-weight:600"><?= htmlspecialchars($item['ingredient']) ?></td>
              <td style="color:var(--muted)"><?= htmlspecialchars($item['unit']) ?></td>
              <td class="stock-cell stock-<?= $status ?>">
                <span><?= number_format((float)$item['stock_level'], 2) ?></span>
                <div class="stock-bar-wrap stock-<?= $status ?>">
                  <div class="stock-bar" style="width:<?= $pct ?>%"></div>
                </div>
              </td>
              <td><?= number_format((float)$item['min_stock'], 2) ?></td>
              <td>₱<?= number_format((float)$item['cost_per_unit'], 2) ?></td>
              <td style="font-weight:600;color:var(--primary-d)">₱<?= number_format($val, 2) ?></td>
              <td><?= $statusLabel[$status] ?? $status ?></td>
              <td style="font-size:.75rem;color:var(--muted)"><?= date('M d, H:i', strtotime($item['last_updated'])) ?></td>
              <td>
                <form method="POST" class="restock-form">
                  <input type="hidden" name="action" value="restock">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <input type="number" name="amount" min="0.1" step="0.1" placeholder="Qty" required>
                  <button class="btn btn-primary btn-sm" type="submit">+ Add</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="6" style="text-align:right;color:var(--muted);font-size:.8rem;text-transform:uppercase;letter-spacing:.06em">
              Total Inventory Value
            </td>
            <td style="font-family:'DM Serif Display',serif;font-size:1.1rem;color:var(--brown)">
              ₱<?= number_format($totalVal, 2) ?>
            </td>
            <td colspan="3"></td>
          </tr>
        </tfoot>
      </table>
    </div>

  </div>

  <footer>© <?= date('Y') ?> Cozy Boba — All rights reserved.</footer>
</body>

</html>