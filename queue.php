<?php
// queue.php — Cozy Boba | Order Queue
// Demonstrates: OOP Queue class, status updates, event-driven PHP

require_once 'db.php';
require_once 'classes/Queue.php';

$queue   = new Queue($conn);
$message = '';
$msgType = 'success';

// ── Handle Status Updates ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action    = $_POST['action']     ?? '';
  $invoiceNo = trim($_POST['invoice_no'] ?? '');

  switch ($action) {
    case 'mark_making':
      $queue->updateStatus($invoiceNo, 'Making');
      $message = "Order <strong>$invoiceNo</strong> marked as Making.";
      break;

    case 'mark_ready':
      $queue->updateStatus($invoiceNo, 'Ready');
      $message = "Order <strong>$invoiceNo</strong> is Ready to Serve!";
      break;

    case 'mark_served':
      $queue->updateStatus($invoiceNo, 'Served');
      $queue->archiveToLog($invoiceNo, 'Served');
      $message = "Order <strong>$invoiceNo</strong> has been served and archived.";
      break;

    case 'cancel':
      $queue->updateStatus($invoiceNo, 'Cancelled');
      $queue->archiveToLog($invoiceNo, 'Cancelled');
      $message  = "Order <strong>$invoiceNo</strong> was cancelled and archived.";
      $msgType  = 'warning';
      break;

    default:
      $message = 'Unknown action.';
      $msgType = 'error';
  }
}

// ── Fetch queue data ──────────────────────────────────────────
$orders = $queue->getAll();
$counts = $queue->getStatusCounts();
$activePage = 'queue';

// ── Status colour / next action mapping ──────────────────────
function statusBadge(string $status): string
{
  $map = [
    'Pending'   => 'badge-pending',
    'Making'    => 'badge-making',
    'Ready'     => 'badge-ready',
    'Served'    => 'badge-served',
    'Cancelled' => 'badge-cancelled',
  ];
  $cls = $map[$status] ?? 'badge-pending';
  return "<span class='badge {$cls}'>{$status}</span>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cozy Boba — Queue</title>
  <?php include 'style.php'; ?>
  <style>
    .queue-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 1.4rem;
      padding: 2rem 1.5rem 3rem;
      max-width: 1280px;
      margin: 0 auto;

    }

    .queue-card {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, .07);
      overflow: hidden;
      transition: transform .2s, box-shadow .2s;
    }

    .queue-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 28px rgba(0, 0, 0, .1);
    }

    .qc-header {
      padding: .9rem 1.3rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--border);
    }

    .qc-header.pending {
      background: #fff8e1;
    }

    .qc-header.making {
      background: #e3f2fd;
    }

    .qc-header.ready {
      background: var(--success-l);
    }

    .qc-header.served {
      background: var(--primary-pale);
    }

    .qc-header.cancelled {
      background: var(--danger-l);
    }

    .qc-invoice {
      font-family: monospace;
      font-size: .85rem;
      font-weight: 700;
      color: var(--brown);
    }

    .qc-customer {
      font-family: 'DM Serif Display', serif;
      font-size: 1.1rem;
      color: var(--text);
      margin-top: .1rem;
    }

    .qc-time {
      font-size: .72rem;
      color: var(--muted);
      margin-top: .15rem;
    }

    .qc-body {
      padding: 1.1rem 1.3rem;
    }

    /* Items list */
    .items-list {
      list-style: none;
      margin: .6rem 0 1rem;
    }

    .items-list li {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: .5rem 0;
      border-bottom: 1px solid var(--warm);
      gap: 1rem;
      font-size: .88rem;
    }

    .items-list li:last-child {
      border-bottom: none;
    }

    .item-name {
      font-weight: 600;
    }

    .item-meta {
      font-size: .75rem;
      color: var(--muted);
      margin-top: .15rem;
    }

    .item-price {
      font-family: 'DM Serif Display', serif;
      color: var(--primary-d);
      white-space: nowrap;
    }

    /* Grand total row */
    .qc-total {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--primary-pale);
      border-radius: 10px;
      padding: .6rem 1rem;
      margin-bottom: 1rem;
      font-size: .88rem;
    }

    .qc-total strong {
      font-family: 'DM Serif Display', serif;
      font-size: 1.15rem;
      color: var(--primary-d);
    }

    /* Action buttons */
    .qc-actions {
      display: flex;
      flex-wrap: wrap;
      gap: .5rem;
    }

    .qc-actions form {
      display: inline;
    }
  </style>
</head>

<body>
  <?php include 'nav.php'; ?>

  <div class="page-header">
    <div class="page-header-inner">
      <div>
        <h1>🏷️ Order Queue</h1>
        <p>Manage ongoing orders and update their status.</p>
      </div>
      <div class="stats">
        <?php foreach (['Pending' => '⏳', 'Making' => '👨‍🍳', 'Ready' => '✅', 'Cancelled' => '❌'] as $st => $icon): ?>
          <div class="stat-chip">
            <div class="sc-val"><?= $counts[$st] ?></div>
            <div class="sc-lbl"><?= $icon ?> <?= $st ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <?php if ($message): ?>
    <div class="container" style="padding-top:1.5rem">
      <div class="alert alert-<?= $msgType ?>"><?= $message ?></div>
    </div>
  <?php endif; ?>

  <?php if (empty($orders)): ?>
    <div class="empty-state" style="padding-top:5rem">
      <div class="ei">🧋</div>
      <p>No orders in the queue yet. <a href="orders.php" style="color:var(--primary)">Place the first one!</a></p>
    </div>
  <?php else: ?>

    <div class="queue-grid">
      <?php foreach ($orders as $ord):
        $statusClass = strtolower($ord['status']);
        $items       = $ord['items'];
        $grandTotal  = $ord['grand_total'];
        $timeAgo     = date('M d, H:i', strtotime($ord['created_at']));
      ?>
        <div class="queue-card">
          <div class="qc-header <?= $statusClass ?>">
            <div>
              <div class="qc-invoice"><?= htmlspecialchars($ord['invoice_no']) ?></div>
              <div class="qc-customer"><?= htmlspecialchars($ord['customer_name']) ?></div>
              <div class="qc-time">🕐 <?= $timeAgo ?></div>
            </div>
            <?= statusBadge($ord['status']) ?>
          </div>
          <div class="qc-body">

            <!-- Items List -->
            <ul class="items-list">
              <?php foreach ($items as $it): ?>
                <li>
                  <div>
                    <div class="item-name">
                      <?= (int)$it['quantity'] ?>× <?= htmlspecialchars($it['item_name']) ?>
                      <?php if (!empty($it['size'])): ?>
                        <span style="font-weight:400;color:var(--muted);font-size:.8rem">(<?= htmlspecialchars($it['size']) ?>)</span>
                      <?php endif; ?>
                    </div>
                    <div class="item-meta">
                      <?php
                      $extras = [];
                      if (!empty($it['toppings']) && $it['toppings'] !== 'None') $extras[] = '🧋 ' . $it['toppings'];
                      if (!empty($it['addons'])   && $it['addons']   !== 'None') $extras[] = '➕ ' . $it['addons'];
                      echo $extras ? implode(' · ', $extras) : '<em>No extras</em>';
                      ?>
                    </div>
                  </div>
                  <div class="item-price">₱<?= number_format($it['item_total'], 2) ?></div>
                </li>
              <?php endforeach; ?>
            </ul>

            <!-- Total -->
            <div class="qc-total">
              <span>Grand Total</span>
              <strong>₱<?= number_format($grandTotal, 2) ?></strong>
            </div>

            <!-- Action Buttons -->
            <div class="qc-actions">
              <?php if ($ord['status'] === 'Pending'): ?>
                <form method="POST">
                  <input type="hidden" name="invoice_no" value="<?= htmlspecialchars($ord['invoice_no']) ?>">
                  <input type="hidden" name="action" value="mark_making">
                  <button class="btn btn-warning btn-sm" type="submit">👨‍🍳 Start Making</button>
                </form>
              <?php endif; ?>

              <?php if (in_array($ord['status'], ['Pending', 'Making'])): ?>
                <form method="POST">
                  <input type="hidden" name="invoice_no" value="<?= htmlspecialchars($ord['invoice_no']) ?>">
                  <input type="hidden" name="action" value="mark_ready">
                  <button class="btn btn-success btn-sm" type="submit">✅ Ready to Serve</button>
                </form>
              <?php endif; ?>

              <?php if ($ord['status'] === 'Ready'): ?>
                <form method="POST">
                  <input type="hidden" name="invoice_no" value="<?= htmlspecialchars($ord['invoice_no']) ?>">
                  <input type="hidden" name="action" value="mark_served">
                  <button class="btn btn-primary btn-sm" type="submit">🤝 Picked Up</button>
                </form>
              <?php endif; ?>

              <?php if (!in_array($ord['status'], ['Served', 'Cancelled'])): ?>
                <form method="POST" onsubmit="return confirm('Cancel this order?')">
                  <input type="hidden" name="invoice_no" value="<?= htmlspecialchars($ord['invoice_no']) ?>">
                  <input type="hidden" name="action" value="cancel">
                  <button class="btn btn-danger btn-sm" type="submit">✕ Cancel</button>
                </form>
              <?php endif; ?>
            </div>

          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <footer>© <?= date('Y') ?> Cozy Boba — All rights reserved.</footer>

  <script>
    // Auto-refresh every 30 seconds to catch new orders
    setTimeout(() => location.reload(), 30000);
  </script>
</body>

</html>