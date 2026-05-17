<?php

$conn = new mysqli("localhost", "root", "", "shop_db");

$sql = "SELECT order_items.order_id,
               products.name AS product_name,
               order_items.quantity
        FROM order_items
        JOIN products
        ON order_items.product_id = products.id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Produits par commande</title>
</head>
<body>

<h2>Produits par commande</h2>

<table border="1">

<tr>
    <th>Order ID</th>
    <th>Produit</th>
    <th>Quantité</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['product_name'] ?></td>
    <td><?= $row['quantity'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>