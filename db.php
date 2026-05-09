<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cozyboba');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
        <strong>Database connection failed:</strong> ' . mysqli_connect_error() . '
        <br><br>Make sure MySQL is running and the database <code>cozyboba</code> exists.
        <br>Run the SQL setup script first: <code>setup.sql</code>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');

// ── Helper: Auto-generate Invoice Number ─────────────────────
// Checks BOTH orders_temp and order_logs so the counter never
// resets when orders are archived or the page is refreshed.
function generateInvoice(mysqli $conn): string {
    $prefix  = 'CB-' . date('Ymd') . '-';
    $escaped = mysqli_real_escape_string($conn, $prefix);

    $maxSeq = 0;

    // Check active queue
    $res = mysqli_query($conn, "SELECT MAX(invoice_no) AS last_inv FROM orders_temp WHERE invoice_no LIKE '{$escaped}%'");
    $row = mysqli_fetch_assoc($res);
    if (!empty($row['last_inv'])) {
        $parts  = explode('-', $row['last_inv']);
        $maxSeq = max($maxSeq, (int) end($parts));
    }

    // Check archived logs (orders removed from queue still count)
    $res2 = mysqli_query($conn, "SELECT MAX(invoice_no) AS last_inv FROM order_logs WHERE invoice_no LIKE '{$escaped}%'");
    $row2 = mysqli_fetch_assoc($res2);
    if (!empty($row2['last_inv'])) {
        $parts  = explode('-', $row2['last_inv']);
        $maxSeq = max($maxSeq, (int) end($parts));
    }

    return $prefix . str_pad($maxSeq + 1, 4, '0', STR_PAD_LEFT);
}

// ── Helper: Escape string safely ─────────────────────────────
function esc(mysqli $conn, string $val): string {
    return mysqli_real_escape_string($conn, trim($val));
}
