<?php include "header.php"; ?>

<?php
$title = "Makeup by Andrea";

$product = [
    ["name"=>"Concealer","price"=>199,"img"=>"img/concealer.png"],
    ["name"=>"lipstick","price"=>250,"img"=>"img/lipstick.png"],
];

$offer_price  = 0;
$offer_price  += 5;  
?>

<h2><?= $title ?></h2>
<h3>Discount Applied: <?= $offer_price ?>%</h3>

<table>
<tr>
    <th>Image</th>
    <th>Makeup</th>
    <th>Original Price</th>
    <th>Discounted Price</th>
</tr>

<?php foreach($product as $c): ?>
<?php $final = $c['price'] - ($c['price'] * ($$offer_price /189)); ?>
<tr>
    <td><img src="<?= $c['img'] ?>" width="80"></td>
    <td><?= $c['name'] ?></td>
    <td><?= $c['price'] ?></td>
    <td><?= number_format($final, 2) ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php include "footer.php"; ?>
