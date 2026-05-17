<?php

$conn = new mysqli("localhost", "root", "", "shop_db");

$sql = "SELECT users.name AS user_name,
               SUM(orders.amount) AS total_spent
        FROM orders
        JOIN users
        ON orders.user_id = users.id
        WHERE orders.paid = 1
        GROUP BY users.name";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Total dépensé</title>
</head>
<body>

<h2>Total dépensé par client</h2>

<table border="1">

<tr>
    <th>Nom Client</th>
    <th>Total Dépensé</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?= $row['user_name'] ?></td>
    <td><?= $row['total_spent'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>