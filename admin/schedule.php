<?php
require("connection.php");

$result = mysqli_query($conn, "SELECT * FROM bookings ORDER BY date ASC");
?>

<h2>Schedule</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Type</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['name'] ?></td>
    <td><?= $row['type'] ?></td>
    <td><?= $row['date'] ?></td>
</tr>
<?php endwhile; ?>

</table>