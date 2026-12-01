<?php
require_once "functions.php";

$categories = ["Laptops", "Phones", "Accessories", "Audio"];

$mouse = [
    "name"  => "Wireless Mouse",
    "price" => 850,
    "stock" => 12,
];

$catalog = [
    ["id" => 101, "name" => "Wireless Mouse",    "category" => "Accessories", "price" => 850,  "stock" => 12],
    ["id" => 102, "name" => "USB-C Cable",       "category" => "Accessories", "price" => 350,  "stock" => 25],
    ["id" => 103, "name" => "USB-A Cable",       "category" => "Accessories", "price" => 200,  "stock" => 20],
    ["id" => 104, "name" => "Wireless Keyboard", "category" => "Accessories", "price" => 5000, "stock" => 8],
];

$expensive   = array_filter($catalog, fn($p) => $p["price"] > 500);
$lowStock    = array_filter($catalog, fn($p) => $p["stock"] < 10);
$names       = array_column($catalog, "name");
$namePrice   = array_map(fn($p) => "{$p['name']}-{$p['price']}", $catalog);
$totalStock  = array_sum(array_column($catalog, "stock"));
$inStock     = count(array_filter($catalog, fn($p) => $p["stock"] > 0));
$reversed    = array_reverse($catalog);
$cheapOnes   = getProductsUnderPrice($catalog, 1000);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <h1>First Question</h1>
    <?= implode("<br>", $categories) ?><br>

    <h1>Second Question</h1>
    <?= $mouse["name"] ?><br>
    <?= $mouse["price"] ?><br>
    <?= $mouse["stock"] ?><br>

    <h1>Third Question</h1>
    <?php foreach ($catalog as $p): ?>
        <?= implode(" ", [$p["id"], $p["name"], $p["category"], $p["price"], $p["stock"]]) ?><br>
    <?php endforeach; ?>

    <h1>Fourth Question</h1>
    Price Greater than 500: <br>
    <?php foreach ($expensive as $p): ?>
        <?= "{$p['id']} {$p['name']} {$p['price']}" ?><br>
    <?php endforeach; ?>

    <h1>Fifth Question</h1>
    Stock less than 10:<br>
    <?php foreach ($lowStock as $p): ?>
        <?= "{$p['id']} {$p['name']} {$p['price']}" ?><br>
    <?php endforeach; ?>

    <h1>Sixth Question</h1>
    Mapped Array:<br>
    <?= implode("<br>", $names) ?><br>

    <h1>Seventh Question</h1>
    Name and Products:<br>
    <?= implode("<br>", $namePrice) ?><br>

    <h1>Eighth Question</h1>
    Total stock: <?= $totalStock ?>

    <h1>Ninth Question</h1>
    Available products: <?= $inStock ?>

    <h1>Tenth Question</h1>
    Reversed Product Catalogue:<br>
    <?php foreach ($reversed as $p): ?>
        <?= "{$p['id']} {$p['name']} {$p['price']}" ?><br>
    <?php endforeach; ?>

    <h1>Eleventh Question</h1>
    <?php foreach ($catalog as $p): ?>
        <?= $p["name"] ?> - <?= formatPrice($p["price"]) ?><br>
    <?php endforeach; ?>

    <h1>Twelfth Question</h1>
    <?php foreach ($cheapOnes as $p): ?>
        <?= "{$p['id']} {$p['name']} " . formatPrice($p['price']) ?><br>
    <?php endforeach; ?>
</body>
</html>
