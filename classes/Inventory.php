<?php
// ── Inventory Class ──────────────────────────────────────────
class Inventory
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function __destruct() {}

    public function getAll(): array
    {
        $res  = mysqli_query($this->conn, "SELECT * FROM inventory ORDER BY ingredient ASC");
        $rows = [];
        while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
        return $rows;
    }

    public function getLowStock(): array
    {
        $res  = mysqli_query($this->conn, "SELECT * FROM inventory WHERE stock_level <= min_stock ORDER BY stock_level ASC");
        $rows = [];
        while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
        return $rows;
    }

    public function restock(int $id, float $amount): bool
    {
        return (bool)mysqli_query(
            $this->conn,
            "UPDATE inventory SET stock_level = stock_level + $amount WHERE id = $id"
        );
    }

    public function updateStock(int $id, float $stock): bool
    {
        return (bool)mysqli_query(
            $this->conn,
            "UPDATE inventory SET stock_level = $stock WHERE id = $id"
        );
    }

    public function getStockStatus(float $stock, float $min): string
    {
        if ($stock <= 0)        return 'empty';
        if ($stock <= $min)     return 'low';
        if ($stock <= $min * 2) return 'warning';
        return 'ok';
    }

    public function getTotalValue(): float
    {
        $res = mysqli_query($this->conn, "SELECT SUM(stock_level * cost_per_unit) AS val FROM inventory");
        $r   = mysqli_fetch_assoc($res);
        return (float)($r['val'] ?? 0);
    }

    /*
    Returns a map of ingredient name => stock_level for fast lookups.
    */
    public function getStockMap(): array
    {
        $res = mysqli_query($this->conn, "SELECT ingredient, stock_level FROM inventory");
        $map = [];
        while ($r = mysqli_fetch_assoc($res)) {
            $map[$r['ingredient']] = (float)$r['stock_level'];
        }
        return $map;
    }
}
