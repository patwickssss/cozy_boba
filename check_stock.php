<?php
// check_stock.php — Cozy Boba | AJAX: returns which menu items can be fulfilled
// Called by orders.php JS to disable out-of-stock items in the UI.
// Response: JSON { "available": { "Milk Tea": { "Matcha": true, ... }, ... } }

require_once 'db.php';
require_once 'classes/Inventory.php';

header('Content-Type: application/json');

$inv      = new Inventory($conn);
$stockMap = $inv->getStockMap();

// ── Ingredient requirements per item (1 unit, qty=1) ──────────
// Returns required ingredients for one serving.
function reqFor(string $category, string $itemName, int $qty = 1): array {
    $reqs = [];
    $cat  = strtolower($category);
    $lower = strtolower($itemName);

    if ($cat === 'milk tea') {
        $reqs['Fresh Milk']    = $qty;
        $reqs['Black Tea Base']= $qty;
        $reqs['Sugar']         = $qty * 0.1;
        $reqs['Ice']           = $qty * 0.2;
        if (str_contains($lower, 'matcha'))         $reqs['Matcha Powder']    = $qty * 5;
        if (str_contains($lower, 'taro'))           $reqs['Taro Powder']      = $qty * 5;
        if (str_contains($lower, 'chocolate') || str_contains($lower, 'mocha'))
                                                    $reqs['Chocolate Syrup']  = $qty * 0.1;
        if (str_contains($lower, 'strawberry'))     $reqs['Strawberry Syrup'] = $qty * 0.1;
        if (str_contains($lower, 'mango'))          $reqs['Mango Puree']      = $qty * 0.1;
        if (str_contains($lower, 'salted caramel')) $reqs['Caramel Syrup']    = $qty * 0.1;
        if (str_contains($lower, 'cheesecake'))     $reqs['Cheese Powder']    = $qty * 5;
    } elseif ($cat === 'pizza') {
        $reqs['Pizza Dough']       = $qty;
        $reqs['Pizza Sauce']       = $qty * 0.1;
        $reqs['Mozzarella Cheese'] = $qty * 0.15;
    } elseif ($cat === 'nachos') {
        $reqs['Tortilla Chips']    = $qty;
        $reqs['Nacho Cheese Sauce']= $qty * 0.5;
    } elseif ($cat === 'donuts') {
        $reqs['Donut Mix']  = $qty * 0.1;
        $reqs['Donut Glaze']= $qty * 0.05;
    }
    return $reqs;
}

// ── All menu items (must mirror orders.php) ───────────────────
$allItems = [
    'Milk Tea' => ['Chocolate','Strawberry','Mango','Taro','Dark Chocolate','Mocha','Salted Caramel','Matcha','Cheesecake'],
    'Pizza'    => ['Cheese Pizza','Pepperoni Pizza','Hawaiian Pizza'],
    'Nachos'   => ['Classic Nachos','Loaded Nachos'],
    'Donuts'   => ['Glazed Donut','Chocolate Donut','Strawberry Frosted'],
];

$available = [];
foreach ($allItems as $category => $items) {
    $available[$category] = [];
    foreach ($items as $item) {
        $reqs = reqFor($category, $item, 1);
        $ok   = true;
        foreach ($reqs as $ingredient => $needed) {
            if (($stockMap[$ingredient] ?? 0) < $needed) {
                $ok = false;
                break;
            }
        }
        $available[$category][$item] = $ok;
    }
}

echo json_encode(['available' => $available]);
