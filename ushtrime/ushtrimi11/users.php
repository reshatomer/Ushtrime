<?php
include "db.php";

$result = $conn->query("SELECT * FROM users");
?>

<h2>Lista e Përdoruesve</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['email'] ?></td>
</tr>
<?php } ?>

</table>
