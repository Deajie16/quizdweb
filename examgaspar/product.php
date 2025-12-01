<?php include "header.php"; ?>

<?php
$title = "Makeup By Andrea";
$name = "Buyer"
$product = [
    ["name"=>"Brush","price"=>159,"img"=>"img/brush.png"],
    ["name"=>"lipstick","price"=>220,"img"=>"img/lipstick.png"],
];

$tax = 0.12;  
?>

<h2><?= $title ?></h2>

<table>
<tr>
    <th>Makeup</th>
    <th>Base Price</th>
    <th>Tax Added</th>
    <th>Total</th>
</tr>

<?php foreach($product as $c): ?>
<?php 
    $vat = $c['price'] * $tax;
    $cost = $c['price'] + $vat;
?>
<tr>
    <td><?= $c['name'] ?></td>
    <td><?= $c['price'] ?></td>
    <td><?= number_format($vat, 2) ?></td>
    <td><?= number_format($cost, 2) ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php include "footer.php"; ?>
