<?php include "header.php"; ?>

<?php
$title = "Makeup By Andrea";
$username = "Gaspar"

$makeup = [
    ["name" => "concealer", "price" => 199, "img" => "img/concealer.png"],
    ["name" => "brush", "price" => 200, "img" => "img/brush.png"],
];

$addedValue = 5;
?>

<h2><?= $title ?></h2>
<h3>Automatic: STRING Price + INT (<?= $addedValue ?>)</h3>

<table>
    <tr>
        <th>Makeup</th>
        <th>Original Price (string)</th>
        <th>Added Value</th>
        <th>Final Price</th>
    </tr>

    <?php foreach($makeup as $c): ?>
        <?php $final = $c['price'] + $addedValue; ?>
        <tr>
            <td><?= $c['name'] ?></td>
            <td><?= $c['price'] ?></td>
            <td><?= $addedValue ?></td>
            <td><?= $final ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
