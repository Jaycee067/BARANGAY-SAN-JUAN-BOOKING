<?php
require("connection.php");

$date = $_GET['date'];

$result = mysqli_query($conn, "SELECT * FROM bookings WHERE date='$date'");

if(mysqli_num_rows($result) > 0){
    echo "Not Available";
} else {
    echo "Available";
}