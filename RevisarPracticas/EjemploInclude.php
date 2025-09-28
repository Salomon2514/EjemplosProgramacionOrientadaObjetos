<?php
    $title = "Hello World from PHP";
    $products = [
        [ "id" => 1, "name" => "Divano", "price" => 2500],
        [ "id" => 2, "name" => "Frigorifero", "price" => 500],
        [ "id" => 3, "name" => "Lampada", "price" => 95.99]
    ];
?>

<!DOCTYPE html>

<html lang="en">
<head>
  <title>Document</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h1><?=$title?></h1>
    <?php if (count($products) > 0) : ?>
        <h2>Products :</h2>
        <div class="products-container">
            <?php foreach($products as $product) { ?>
                <?php include('./components/product_card.php') ?>
            <?php } ?>
        </div>

    <?php else : ?>
        <p>Non ci sono utenti</p>
    <?php endif; ?>
</body>
</html>