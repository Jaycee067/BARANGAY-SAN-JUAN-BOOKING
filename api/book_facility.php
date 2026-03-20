<?php
require("connection.php");

if(isset($_POST['book'])){
    $name = $_POST['name'];
    $facility = $_POST['facility'];
    $date = $_POST['date'];

    mysqli_query($conn, "INSERT INTO bookings (name, type, date) 
    VALUES ('$name', '$facility', '$date')");

    echo "Facility booked!";
}
?>

<h2>Book Facility</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br>

    Facility:
    <select name="facility">
        <option>Basketball Court</option>
        <option>Multipurpose Hall</option>
        <option>Sound System</option>
        <option>Barangay Vehicle</option>
    </select><br>

    Date: <input type="date" name="date" required><br>

    <button name="book">Book</button>
</form>