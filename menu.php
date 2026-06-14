<?php
// menu.php — Cozy Boba | Menu
// Demonstrates: OOP, class inheritance, loops, PHP in HTML

require_once 'classes/Product.php';

// ── Build menu using OOP ──────────────────────────────────────
$beverages = [
  new Beverage('Chocolate',     ['Small' => 89,  'Medium' => 109, 'Large' => 129]),
  new Beverage('Strawberry',    ['Small' => 89,  'Medium' => 109, 'Large' => 129]),
  new Beverage('Mango',         ['Small' => 89,  'Medium' => 109, 'Large' => 129]),
  new Beverage('Taro',          ['Small' => 89,  'Medium' => 109, 'Large' => 129]),
  new Beverage('Dark Chocolate', ['Small' => 89,  'Medium' => 109, 'Large' => 129]),
  new Beverage('Mocha',         ['Small' => 89,  'Medium' => 109, 'Large' => 129]),
  new Beverage('Salted Caramel', ['Small' => 119, 'Medium' => 149, 'Large' => 179]),
  new Beverage('Matcha',        ['Small' => 119, 'Medium' => 149, 'Large' => 179]),
  new Beverage('Cheesecake',    ['Small' => 119, 'Medium' => 149, 'Large' => 179]),
];

$foods = [
  'Pizza'  => [
    new Food('Cheese Pizza',          149, 'Pizza', 'Classic mozzarella on rich tomato sauce.'),
    new Food('Pepperoni Pizza',        169, 'Pizza', 'Loaded with savory pepperoni slices.'),
    new Food('Hawaiian Pizza',         169, 'Pizza', 'Sweet pineapple meets smoky ham.'),
  ],
  'Nachos' => [
    new Food('Classic Nachos',         99,  'Nachos', 'Crispy chips with nacho cheese dip.'),
    new Food('Loaded Nachos',          129, 'Nachos', 'Chips, cheese, jalapeños & sour cream.'),
  ],
  'Donuts' => [
    new Food('Glazed Donut',           45,  'Donuts', 'Soft, fluffy donut with sweet glaze.'),
    new Food('Chocolate Donut',        49,  'Donuts', 'Rich chocolate-coated classic donut.'),
    new Food('Strawberry Frosted',     49,  'Donuts', 'Pink frosted with rainbow sprinkles.'),
  ],
];

$toppings = [
  ['name' => 'Tapioca Pearls',    'price' => 15],
  ['name' => 'Coconut Jelly',     'price' => 15],
  ['name' => 'Pudding',           'price' => 20],
  ['name' => 'Cheese Foam',       'price' => 25],
  ['name' => 'Grass Jelly',       'price' => 15],
  ['name' => 'Lychee Popping Boba', 'price' => 20],
];

// Image map
$imgs = [
  'Chocolate'     => 'CHOCOLATE',
  'Strawberry'    => 'STRAWBERRY',
  'Mango'         => 'MANGO',
  'Taro'          => 'TARO',
  'Dark Chocolate' => 'DARK_CHOCOLATE',
  'Mocha'         => 'MOCHA',
  'Salted Caramel' => 'SALTED_CARAMEL',
  'Matcha'        => 'MATCHA',
  'Cheesecake'    => 'CHEESECAKE',
];

$activePage = 'menu';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cozy Boba — Menu</title>
  <?php include 'style.php'; ?>
  <style>
    /* HERO */
    .hero {
      background: linear-gradient(135deg, var(--brown) 0%, #6b4226 50%, var(--primary-d) 100%);
      padding: 3.5rem 2rem 2.8rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '🧋';
      font-size: 9rem;
      position: absolute;
      right: 4%;
      top: 50%;
      transform: translateY(-50%) rotate(-12deg);
      opacity: .12;
      pointer-events: none;
    }

    .hero h1 {
      font-family: 'DM Serif Display', serif;
      font-size: clamp(2rem, 5vw, 3rem);
      color: #fdfaf7;
      margin-bottom: .5rem;
    }

    .hero p {
      color: #c8deda;
      font-size: 1rem;
      font-weight: 300;
    }

    /* SECTION HEADER */
    .sec-hdr {
      text-align: center;
      padding: 2.5rem 1rem 1.5rem;
    }

    .sec-hdr h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 1.8rem;
      color: var(--brown);
    }

    .sec-hdr p {
      color: var(--muted);
      font-size: .88rem;
      margin-top: .3rem;
    }

    .divider {
      width: 50px;
      height: 3px;
      background: var(--primary);
      margin: .6rem auto 0;
      border-radius: 2px;
    }

    /* CATEGORY TAB */
    .cat-label {
      display: flex;
      align-items: center;
      gap: .8rem;
      padding: 1rem 2rem .5rem;
      font-family: 'DM Serif Display', serif;
      font-size: 1.3rem;
      color: var(--brown);
      max-width: 1200px;
      margin: 0 auto;
    }

    .cat-label::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    /* MENU GRID */
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.4rem;
      padding: .5rem 2rem 2.5rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    .menu-card {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 18px rgba(0, 0, 0, .07);
      overflow: hidden;
      transition: transform .25s, box-shadow .25s;
    }

    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(98, 167, 154, .2);
    }

    .menu-card-img {
      background: linear-gradient(135deg, var(--warm), #ede0d4);
      padding: 1.4rem 1.4rem 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .menu-card-img img {
      width: 64px;
      height: 64px;
      object-fit: contain;
    }

    .menu-card-name {
      font-family: 'DM Serif Display', serif;
      font-size: 1.15rem;
      color: var(--brown);
    }

    .menu-card-desc {
      font-size: .8rem;
      color: var(--muted);
      margin-top: .2rem;
      line-height: 1.5;
    }

    .menu-card-body {
      padding: 1rem 1.4rem 1.4rem;
    }

    .price-table {
      width: 100%;
      border-collapse: collapse;
    }

    .price-table th {
      font-size: .85rem;
      letter-spacing: .1em;
      text-transform: uppercase;
      color: var(--muted);
      padding: .25rem .3rem;
      text-align: center;
      border-bottom: 1px solid var(--warm);
    }

    .price-table td {
      text-align: center;
      padding: .4rem .3rem;
      font-size: .88rem;
      border-bottom: 1px solid #f5ede3;
    }

    .price-table td:last-child {
      text-align: center;
      font-weight: 700;
      color: var(--primary-d);
    }

    .price-table tr:last-child td {
      border-bottom: none;
    }

    /* FOOD CARD */
    .food-card-img {
      font-size: 2.2rem;
      background: linear-gradient(135deg, var(--warm), #ede0d4);
      padding: 1.2rem 1.4rem 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    /* TOPPINGS */
    .toppings-section {
      background: var(--primary-pale);
      border-top: 3px solid var(--primary-l);
      padding: 2rem 2rem 3rem;
    }

    .toppings-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
      gap: 4.5rem;
      max-width: 900px;
      margin: 1.5rem auto 0;
    }

    .topping-pill {
      background: #fff;
      border: 1.5px solid var(--primary-l);
      border-radius: 50px;
      padding: .8rem 1.1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: .95rem;
      gap: 1rem;
    }

    .topping-pill .t-price {
      background: var(--primary);
      color: #fff;
      border-radius: 20px;
      padding: .5rem 1rem;
      font-size: .85rem;
      font-weight: 700;
      width: 7.5rem;
    }

    /* CTA */
    .cta-bar {
      text-align: center;
      padding: 2.5rem 1rem 3rem;
      background: var(--warm);
    }

    .cta-bar p {
      color: var(--muted);
      margin-bottom: 1rem;
    }
  </style>
</head>

<body>
  <?php include 'nav.php'; ?>

  <div class="hero">
    <h1>Our Menu</h1>
    <p>Handcrafted drinks & bites made with love, one bubble at a time.</p>
  </div>

  <!-- MILK TEAS -->
  <div class="sec-hdr">
    <h2>Signature Milk Teas</h2>
    <p>Available in Small · Medium · Large</p>
    <div class="divider"></div>
  </div>

  <div class="menu-grid">
    <?php foreach ($beverages as $bev): ?>
      <div class="menu-card">
        <div class="menu-card-img">
          <?php $imgKey = $imgs[$bev->getName()] ?? null; ?>
          <?php if ($imgKey && file_exists("img/{$imgKey}.png")): ?>
            <img src="img/<?= urlencode($imgKey) ?>.png" alt="<?= htmlspecialchars($bev->getName()) ?>">
          <?php else: ?>
            <span style="font-size:2.5rem">🧋</span>
          <?php endif; ?>
          <div>
            <div class="menu-card-name"><?= htmlspecialchars($bev->getName()) ?></div>
            <div class="menu-card-desc"><?= htmlspecialchars($bev->getDescription()) ?></div>
          </div>
        </div>
        <div class="menu-card-body">
          <table class="price-table">
            <thead>
              <tr>
                <th>Size</th>
                <th>Price</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($bev->getSizes() as $sz => $pr): ?>
                <tr>
                  <td><?= htmlspecialchars(trim($sz)) ?></td>
                  <td>₱<?= number_format($pr, 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- FOOD CATEGORIES -->
  <?php
  $foodEmojis = ['Pizza' => '🍕', 'Nachos' => '🧀', 'Donuts' => '🍩'];
  foreach ($foods as $cat => $items):
  ?>
    <div class="cat-label"><?= $foodEmojis[$cat] ?? '🍽' ?> <?= htmlspecialchars($cat) ?></div>
    <div class="menu-grid" style="padding-top:.3rem">
      <?php foreach ($items as $food): ?>
        <div class="menu-card">
          <div class="food-card-img">
            <span><?= $foodEmojis[$cat] ?? '🍽' ?></span>
            <div>
              <div class="menu-card-name"><?= htmlspecialchars($food->getName()) ?></div>
              <div class="menu-card-desc"><?= htmlspecialchars($food->getDescription()) ?></div>
            </div>
          </div>
          <div class="menu-card-body" style="display:flex;justify-content:space-between;align-items:center;">
            <span style="color:var(--muted);font-size:.85rem;">Category: <?= htmlspecialchars($food->getCategory()) ?></span>
            <span style="font-family:'DM Serif Display',serif;font-size:1.3rem;color:var(--primary-d)">₱<?= number_format($food->getPrice(), 2) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>

  <!-- TOPPINGS -->
  <div class="toppings-section">
    <div class="sec-hdr" style="padding-top:.5rem">
      <h2>Toppings & Add-ons</h2>
      <p>Customise your drink with delicious extras</p>
      <div class="divider"></div>
    </div>
    <div class="toppings-grid">
      <?php foreach ($toppings as $t): ?>
        <div class="topping-pill">
          <span><?= htmlspecialchars($t['name']) ?></span>
          <span class="t-price">+ ₱<?= number_format($t['price'], 2) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="cta-bar">
    <p>Ready to order something delicious?</p>
    <a href="orders.php" class="btn btn-primary" style="font-size:.9rem;padding:.8rem 2rem">Place an Order →</a>
  </div>

  <footer>© <?= date('Y') ?> Cozy Boba — All rights reserved.</footer>
</body>

</html>