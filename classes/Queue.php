<?php
// ── Queue Class ──────────────────────────────────────────────
class Queue
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function __destruct() {}

    public function getAll(): array
    {
        $res  = mysqli_query($this->conn, "SELECT * FROM orders_temp ORDER BY created_at ASC");
        $rows = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $items = $this->getItemsForInvoice($row['invoice_no']);
            $row['items']       = $items;
            $row['grand_total'] = array_sum(array_column($items, 'item_total'));
            $rows[]             = $row;
        }
        return $rows;
    }

    public function getItemsForInvoice(string $invoiceNo): array
    {
        $inv  = esc($this->conn, $invoiceNo);
        $res  = mysqli_query($this->conn, "SELECT * FROM order_items WHERE invoice_no = '$inv'");
        $rows = [];
        while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
        return $rows;
    }

    public function updateStatus(string $invoiceNo, string $status): bool
    {
        $allowed = ['Pending', 'Making', 'Ready', 'Served', 'Cancelled'];
        if (!in_array($status, $allowed, true)) return false;

        $inv = esc($this->conn, $invoiceNo);
        $st  = esc($this->conn, $status);
        return (bool)mysqli_query(
            $this->conn,
            "UPDATE orders_temp SET status='$st' WHERE invoice_no='$inv'"
        );
    }

    public function archiveToLog(string $invoiceNo, string $finalStatus): bool
    {
        $inv  = esc($this->conn, $invoiceNo);
        $fs   = esc($this->conn, $finalStatus);

        // Fetch queue row
        $res  = mysqli_query($this->conn, "SELECT * FROM orders_temp WHERE invoice_no='$inv' LIMIT 1");
        $queue = mysqli_fetch_assoc($res);
        if (!$queue) return false;

        $name    = esc($this->conn, $queue['customer_name']);
        $created = esc($this->conn, $queue['created_at']);

        // Compute grand total + summary
        $items   = $this->getItemsForInvoice($invoiceNo);
        $total   = array_sum(array_column($items, 'item_total'));
        $parts   = [];
        foreach ($items as $it) {
            $parts[] = $it['quantity'] . 'x ' . $it['item_name'];
        }
        $summary = esc($this->conn, implode(', ', $parts));

        // Insert into order_logs
        $sql = "INSERT INTO order_logs
                    (invoice_no, customer_name, grand_total, final_status, items_summary, created_at)
                VALUES
                    ('$inv','$name',$total,'$fs','$summary','$created')";

        if (!mysqli_query($this->conn, $sql)) return false;

        // Remove from queue
        return (bool)mysqli_query(
            $this->conn,
            "DELETE FROM orders_temp WHERE invoice_no='$inv'"
        );
    }

    public function getStatusCounts(): array
    {
        $res    = mysqli_query($this->conn, "SELECT status, COUNT(*) as cnt FROM orders_temp GROUP BY status");
        $counts = ['Pending' => 0, 'Making' => 0, 'Ready' => 0, 'Served' => 0, 'Cancelled' => 0];
        while ($r = mysqli_fetch_assoc($res)) {
            $counts[$r['status']] = (int)$r['cnt'];
        }
        return $counts;
    }
}
