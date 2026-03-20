<?php
require("connection.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $date = $_POST['date'];

    mysqli_query($conn, "INSERT INTO bookings (name, type, date) 
    VALUES ('$name', '$type', '$date')");

    echo "Certificate request submitted!";
}
?>

<h2>Request Certificate</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br>

    Type:
    <select name="type">
        <option>Barangay Clearance</option>
        <option>Barangay ID</option>
        <option>Certificate of Indigency</option>
    </select><br>

    Date: <input type="date" name="date" required><br>

    <button name="submit">Submit</button>
</form>