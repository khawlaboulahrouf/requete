<?php

$conn = new mysqli("localhost", "root", "", "shop_db");

$sql = "SELECT orders.id AS order_id,
               users.name AS user_name,
               orders.amount
        FROM orders
        JOIN users
        ON orders.user_id = users.id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Commandes avec Client</title>
</head>
<body>

<h2>Commandes avec Client</h2>

<table border="1">

<tr>
    <th>Order ID</th>
    <th>Nom Client</th>
    <th>Montant</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['user_name'] ?></td>
    <td><?= $row['amount'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>