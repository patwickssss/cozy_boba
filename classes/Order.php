<?php
// ── Order Class ──────────────────────────────────────────────
class Order
{
    private string $invoiceNo;
    private string $customerName;
    private array  $items = [];
    private float  $grandTotal = 0;
    private string $createdAt;

    public function __construct(string $invoiceNo, string $customerName)
    {
        $this->invoiceNo    = $invoiceNo;
        $this->customerName = $customerName;
        $this->createdAt    = date('Y-m-d H:i:s');
    }

    public function __destruct() {}

    public function addItem(array $item): void
    {
        $itemTotal = ((float)$item['unit_price'] * (int)$item['quantity']);
        $item['item_total'] = $itemTotal;
        $this->items[]      = $item;
        $this->grandTotal  += $itemTotal;
    }

    public function computeTotal(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += (float)$item['item_total'];
        }
        return $total;
    }

    public function getInvoiceNo(): string
    {
        return $this->invoiceNo;
    }
    public function getCustomerName(): string
    {
        return $this->customerName;
    }
    public function getItems(): array
    {
        return $this->items;
    }
    public function getGrandTotal(): float
    {
        return $this->computeTotal();
    }
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function getItemsSummary(): string
    {
        $parts = [];
        foreach ($this->items as $item) {
            $parts[] = $item['quantity'] . 'x ' . $item['item_name'];
        }
        return implode(', ', $parts);
    }

    /**
     * Returns the ingredient requirements for a given item.
     * Each entry: [ 'ingredient' => string, 'amount' => float ]
     */
    private function getIngredientRequirements(string $category, string $itemName, string $toppings, string $addons, int $qty): array
    {
        $reqs = [];
        $cat  = strtolower($category);

        if ($cat === 'milk tea') {
            $reqs[] = ['ingredient' => 'Fresh Milk',    'amount' => $qty];
            $reqs[] = ['ingredient' => 'Black Tea Base', 'amount' => $qty];
            $reqs[] = ['ingredient' => 'Sugar',         'amount' => $qty * 0.1];
            $reqs[] = ['ingredient' => 'Ice',           'amount' => $qty * 0.2];

            // Flavour-specific powders
            $lower = strtolower($itemName);
            if (str_contains($lower, 'matcha'))         $reqs[] = ['ingredient' => 'Matcha Powder',     'amount' => $qty * 5];
            if (str_contains($lower, 'taro'))           $reqs[] = ['ingredient' => 'Taro Powder',       'amount' => $qty * 5];
            if (str_contains($lower, 'chocolate') || str_contains($lower, 'mocha'))
                $reqs[] = ['ingredient' => 'Chocolate Syrup',   'amount' => $qty * 0.1];
            if (str_contains($lower, 'strawberry'))     $reqs[] = ['ingredient' => 'Strawberry Syrup',  'amount' => $qty * 0.1];
            if (str_contains($lower, 'mango'))          $reqs[] = ['ingredient' => 'Mango Puree',       'amount' => $qty * 0.1];
            if (str_contains($lower, 'salted caramel')) $reqs[] = ['ingredient' => 'Caramel Syrup',     'amount' => $qty * 0.1];
            if (str_contains($lower, 'cheesecake'))     $reqs[] = ['ingredient' => 'Cheese Powder',     'amount' => $qty * 5];
        } elseif ($cat === 'pizza') {
            $reqs[] = ['ingredient' => 'Pizza Dough',      'amount' => $qty];
            $reqs[] = ['ingredient' => 'Pizza Sauce',      'amount' => $qty * 0.1];
            $reqs[] = ['ingredient' => 'Mozzarella Cheese', 'amount' => $qty * 0.15];
        } elseif ($cat === 'nachos') {
            $reqs[] = ['ingredient' => 'Tortilla Chips',     'amount' => $qty];
            $reqs[] = ['ingredient' => 'Nacho Cheese Sauce', 'amount' => $qty * 0.5];
        } elseif ($cat === 'donuts') {
            $reqs[] = ['ingredient' => 'Donut Mix',   'amount' => $qty * 0.1];
            $reqs[] = ['ingredient' => 'Donut Glaze', 'amount' => $qty * 0.05];
        }

        // Toppings / Add-ons
        foreach ([strtolower($toppings), strtolower($addons)] as $extra) {
            if (str_contains($extra, 'tapioca'))  $reqs[] = ['ingredient' => 'Tapioca Pearls',       'amount' => 0.5];
            if (str_contains($extra, 'coconut'))  $reqs[] = ['ingredient' => 'Coconut Jelly',         'amount' => 0.5];
            if (str_contains($extra, 'pudding'))  $reqs[] = ['ingredient' => 'Pudding Mix',            'amount' => 10];
            if (str_contains($extra, 'cheese'))   $reqs[] = ['ingredient' => 'Cheese Powder',          'amount' => 5];
            if (str_contains($extra, 'grass'))    $reqs[] = ['ingredient' => 'Grass Jelly',            'amount' => 0.5];
            if (str_contains($extra, 'lychee'))   $reqs[] = ['ingredient' => 'Lychee Popping Boba',   'amount' => 0.5];
        }

        return $reqs;
    }

    /**
     * Checks whether all ingredients required by every item in this order
     * are available in sufficient stock. Returns an array of shortage messages
     * (empty array = all good).
     */
    public function checkIngredients(mysqli $conn): array
    {
        // Aggregate total requirements across all items
        $needed = [];
        foreach ($this->items as $item) {
            $reqs = $this->getIngredientRequirements(
                $item['category'],
                $item['item_name'],
                $item['toppings'] ?? 'None',
                $item['addons']   ?? 'None',
                (int)$item['quantity']
            );
            foreach ($reqs as $req) {
                $ing = $req['ingredient'];
                $needed[$ing] = ($needed[$ing] ?? 0) + $req['amount'];
            }
        }

        $shortages = [];
        foreach ($needed as $ingredient => $required) {
            $esc = mysqli_real_escape_string($conn, $ingredient);
            $res = mysqli_query($conn, "SELECT stock_level, unit FROM inventory WHERE ingredient = '$esc' LIMIT 1");
            $row = mysqli_fetch_assoc($res);
            $stock = $row ? (float)$row['stock_level'] : 0;
            $unit  = $row ? $row['unit'] : '';
            if ($stock < $required) {
                $shortages[] = "<strong>{$ingredient}</strong>: need " . number_format($required, 2)
                    . " {$unit}, only " . number_format($stock, 2) . " {$unit} in stock.";
            }
        }
        return $shortages;
    }

    public function saveToQueue(mysqli $conn): bool
    {
        $inv  = esc($conn, $this->invoiceNo);
        $name = esc($conn, $this->customerName);

        $sql = "INSERT INTO orders_temp (invoice_no, customer_name, status)
                VALUES ('$inv', '$name', 'Pending')";

        if (!mysqli_query($conn, $sql)) return false;

        foreach ($this->items as $item) {
            $cat   = esc($conn, $item['category']   ?? 'Milk Tea');
            $iname = esc($conn, $item['item_name']  ?? '');
            $size  = esc($conn, $item['size']        ?? '');
            $top   = esc($conn, $item['toppings']    ?? 'None');
            $add   = esc($conn, $item['addons']      ?? 'None');
            $up    = (float)($item['unit_price']     ?? 0);
            $qty   = (int)($item['quantity']          ?? 1);
            $tot   = (float)($item['item_total']      ?? 0);

            $isql = "INSERT INTO order_items
                        (invoice_no, category, item_name, size, toppings, addons, unit_price, quantity, item_total)
                     VALUES
                        ('$inv','$cat','$iname','$size','$top','$add',$up,$qty,$tot)";
            if (!mysqli_query($conn, $isql)) return false;
        }

        // Deduct inventory
        $this->deductInventory($conn);
        return true;
    }

    private function deductInventory(mysqli $conn): void
    {
        foreach ($this->items as $item) {
            $qty = (int)$item['quantity'];
            $cat = strtolower($item['category'] ?? '');

            // Deduct base ingredients based on category
            if ($cat === 'milk tea') {
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - $qty) WHERE ingredient = 'Fresh Milk'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - $qty) WHERE ingredient = 'Black Tea Base'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.1) . ") WHERE ingredient = 'Sugar'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.2) . ") WHERE ingredient = 'Ice'");
            } elseif ($cat === 'pizza') {
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - $qty) WHERE ingredient = 'Pizza Dough'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.1) . ") WHERE ingredient = 'Pizza Sauce'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.15) . ") WHERE ingredient = 'Mozzarella Cheese'");
            } elseif ($cat === 'nachos') {
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - $qty) WHERE ingredient = 'Tortilla Chips'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.5) . ") WHERE ingredient = 'Nacho Cheese Sauce'");
            } elseif ($cat === 'donuts') {
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.1) . ") WHERE ingredient = 'Donut Mix'");
                mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - " . ($qty * 0.05) . ") WHERE ingredient = 'Donut Glaze'");
            }

            // Toppings / Add-ons deduction
            $top = strtolower($item['toppings'] ?? '');
            $add = strtolower($item['addons']   ?? '');
            foreach ([$top, $add] as $extra) {
                if (str_contains($extra, 'tapioca'))  mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - 0.5) WHERE ingredient = 'Tapioca Pearls'");
                if (str_contains($extra, 'coconut'))  mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - 0.5) WHERE ingredient = 'Coconut Jelly'");
                if (str_contains($extra, 'pudding'))  mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - 10)  WHERE ingredient = 'Pudding Mix'");
                if (str_contains($extra, 'cheese'))   mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - 5)   WHERE ingredient = 'Cheese Powder'");
                if (str_contains($extra, 'grass'))    mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - 0.5) WHERE ingredient = 'Grass Jelly'");
                if (str_contains($extra, 'lychee'))   mysqli_query($conn, "UPDATE inventory SET stock_level = GREATEST(0, stock_level - 0.5) WHERE ingredient = 'Lychee Popping Boba'");
            }
        }
    }
}
