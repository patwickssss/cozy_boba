<?php
// nav.php — Shared navigation partial
// Usage: include 'nav.php'; — pass $activePage before including
$activePage = $activePage ?? '';
?>
<nav>
  <a class="nav-brand" href="menu.php"><img src="img/TEST.png" alt="Cozy Boba" style="height:70px;width:auto;vertical-align:middle;display:inline-block;"></a>
  <a href="menu.php" <?= $activePage === 'menu'      ? 'class="active"' : '' ?>>Menu</a>
  <a href="orders.php" <?= $activePage === 'orders'    ? 'class="active"' : '' ?>>Orders</a>
  <a href="queue.php" <?= $activePage === 'queue'     ? 'class="active"' : '' ?>>Queue</a>
  <a href="order_log.php" <?= $activePage === 'log'       ? 'class="active"' : '' ?>>Order Log</a>
  <a href="inventory.php" <?= $activePage === 'inventory' ? 'class="active"' : '' ?>>Inventory</a>
</nav>