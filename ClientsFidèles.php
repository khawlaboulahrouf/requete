<?php

$conn = new mysqli("localhost", "root", "", "shop_db");

$sql = "SELECT user_id, COUNT(id) AS total_orders
        FROM orders
        GROUP BY user_id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Clients Fidèles</title>
</head>
<body>

<h2>Clients Fidèles</h2>

<table border="1">

<tr>
    <th>User ID</th>
    <th>Total commandes</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?= $row['user_id'] ?></td>
    <td><?= $row['total_orders'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>