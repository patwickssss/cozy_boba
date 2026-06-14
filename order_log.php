<?php
// order_log.php — Cozy Boba | Order Logs (archived completed orders)
require_once 'db.php';

$search = trim($_GET['search'] ?? '');
$where  = '';

if (!empty($search)) {
  $s     = esc($conn, $search);
  $where = "WHERE invoice_no LIKE '%$s%'
              OR customer_name LIKE '%$s%'
              OR final_status LIKE '%$s%'
              OR items_summary LIKE '%$s%'";
}

$result = mysqli_query($conn, "SELECT * FROM order_logs $where ORDER BY completed_at DESC");
$logs   = [];
while ($row = mysqli_fetch_assoc($result)) {
  // Fetch associated items
  $inv  = esc($conn, $row['invoice_no']);
  $ires = mysqli_query($conn, "SELECT * FROM order_items WHERE invoice_no = '$inv'");
  $row['items'] = [];
  while ($item = mysqli_fetch_assoc($ires)) $row['items'][] = $item;
  $logs[] = $row;
}

$totalLogs      = count($logs);
$totalServed    = count(array_filter($logs, fn($r) => $r['final_status'] === 'Served'));
$totalCancelled = count(array_filter($logs, fn($r) => $r['final_status'] === 'Cancelled'));
// Revenue: only count Served orders — cancelled orders are excluded
$grandTotal = array_sum(
  array_column(
    array_filter($logs, fn($r) => $r['final_status'] === 'Served'),
    'grand_total'
  )
);

$activePage = 'log';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cozy Boba — Order Log</title>
  <?php include 'style.php'; ?>
  <style>
    .log-wrap {
      max-width: 1280px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
    }

    .toolbar {
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
    }

    .search-wrap {
      display: flex;
      gap: .5rem;
      flex: 1;
      min-width: 240px;
    }

    .search-wrap input {
      border-radius: 50px;
      padding: .65rem 1.2rem;
    }

    .search-wrap input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(98, 167, 154, .2);
    }

    /* Log entry card */
    .log-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 3px 14px rgba(0, 0, 0, .06);
      margin-bottom: 1.2rem;
      overflow: hidden;
      width: 1200px;
    }

    .log-card-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 1rem;
      padding: .9rem 1.4rem;
      border-bottom: 1px solid var(--border);
      background: linear-gradient(135deg, var(--warm), #ede0d4);
    }

    .log-invoice {
      font-family: monospace;
      font-weight: 700;
      font-size: .88rem;
      color: var(--brown);
    }

    .log-customer {
      font-family: 'DM Serif Display', serif;
      font-size: 1.1rem;
    }

    .log-date {
      font-size: .75rem;
      color: var(--muted);
      margin-left: auto;
    }

    .log-card-body {
      padding: 1rem 1.4rem 1.2rem;
    }

    .items-mini {
      list-style: none;
      margin: .5rem 0 1rem;
    }

    .items-mini li {
      display: flex;
      justify-content: space-between;
      padding: .4rem 0;
      border-bottom: 1px dotted var(--border);
      font-size: .86rem;
    }

    .items-mini li:last-child {
      border-bottom: none;
    }

    .im-name {
      color: var(--text);
    }

    .im-meta {
      font-size: .75rem;
      color: var(--muted);
    }

    .im-price {
      font-weight: 700;
      color: var(--primary-d);
      white-space: nowrap;
    }

    .log-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: .8rem 1.4rem;
      background: var(--primary-pale);
      border-top: 1px solid var(--border);
    }

    .log-total-lbl {
      font-size: .8rem;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .07em;
    }

    .log-total-amt {
      font-family: 'DM Serif Display', serif;
      font-size: 1.3rem;
      color: var(--primary-d);
    }
  </style>
</head>

<body>
  <?php include 'nav.php'; ?>

  <div class="page-header">
    <div class="page-header-inner">
      <div>
        <h1>📋 Order Log</h1>
        <p>All completed and cancelled transactions.</p>
      </div>
      <div class="stats">
        <div class="stat-chip">
          <div class="sc-val"><?= $totalLogs ?></div>
          <div class="sc-lbl">Total</div>
        </div>
        <div class="stat-chip">
          <div class="sc-val"><?= $totalServed ?></div>
          <div class="sc-lbl">✅ Served</div>
        </div>
        <div class="stat-chip">
          <div class="sc-val"><?= $totalCancelled ?></div>
          <div class="sc-lbl">❌ Cancelled</div>
        </div>
        <div class="stat-chip">
          <div class="sc-val">₱<?= number_format($grandTotal, 0) ?></div>
          <div class="sc-lbl">Revenue</div>
        </div>
      </div>
    </div>
  </div>

  <div class="log-wrap">

    <!-- SEARCH -->
    <div class="toolbar">
      <form class="search-wrap" method="GET">
        <input type="text" name="search"
          placeholder="Search invoice, customer, status…"
          value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary btn-sm" type="submit">Search</button>
        <?php if ($search): ?>
          <a href="order_log.php" class="btn btn-ghost btn-sm">✕ Clear</a>
        <?php endif; ?>
      </form>
      <?php if ($search): ?>
        <span style="font-size:.85rem;color:var(--muted)"><?= $totalLogs ?> result(s) for "<?= htmlspecialchars($search) ?>"</span>
      <?php endif; ?>
    </div>

    <?php if (empty($logs)): ?>
      <div class="empty-state">
        <div class="ei">📭</div>
        <p><?= $search ? 'No orders match your search.' : 'No completed orders yet. <a href="orders.php" style="color:var(--primary)">Place the first one!</a>' ?></p>
      </div>
    <?php else: ?>
      <?php foreach ($logs as $log):
        $statusClass = strtolower($log['final_status']);
      ?>
        <div class="log-card">
          <div class="log-card-header">
            <span class="log-invoice"><?= htmlspecialchars($log['invoice_no']) ?></span>
            <span class="log-customer"><?= htmlspecialchars($log['customer_name']) ?></span>
            <span class="badge badge-<?= $statusClass ?>"><?= htmlspecialchars($log['final_status']) ?></span>
            <span class="log-date">
              🕐 <?= date('F d, Y  H:i A', strtotime($log['completed_at'])) ?>
            </span>
          </div>
          <div class="log-card-body">
            <?php if (!empty($log['items'])): ?>
              <ul class="items-mini">
                <?php foreach ($log['items'] as $it): ?>
                  <li>
                    <div>
                      <div class="im-name"><?= (int)$it['quantity'] ?>× <?= htmlspecialchars($it['item_name']) ?><?= $it['size'] ? ' (' . $it['size'] . ')' : '' ?></div>
                      <div class="im-meta">
                        <?php
                        $extras = [];
                        if ($it['toppings'] && $it['toppings'] !== 'None') $extras[] = $it['toppings'];
                        if ($it['addons']   && $it['addons']   !== 'None') $extras[] = $it['addons'];
                        echo $extras ? implode(' · ', $extras) : 'No extras';
                        ?>
                      </div>
                    </div>
                    <span class="im-price">₱<?= number_format($it['item_total'], 2) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p style="color:var(--muted);font-size:.85rem;margin:.5rem 0 1rem"><?= htmlspecialchars($log['items_summary'] ?: '—') ?></p>
            <?php endif; ?>
          </div>
          <div class="log-footer">
            <span class="log-total-lbl">Grand Total</span>
            <span class="log-total-amt">₱<?= number_format($log['grand_total'], 2) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

  </div>

  <footer>© <?= date('Y') ?> Cozy Boba — All rights reserved.</footer>

  <script>
    // Client-side live filter
    const logCards = document.querySelectorAll('.log-card');
    document.querySelector('input[name="search"]')?.addEventListener('input', function() {
      const q = this.value.toLowerCase();
      logCards.forEach(card => {
        card.style.display = !q || card.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  </script>
</body>

</html>