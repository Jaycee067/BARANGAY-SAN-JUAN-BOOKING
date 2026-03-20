<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Barangay Booking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Barangay San Juan Booking System</h1>

<?php if(isset($_SESSION['user'])): ?>
    <p>Welcome, <?= $_SESSION['user'] ?></p>
    <a href="schedule.php">View Schedule</a><br>
    <a href="book_facility.php">Book Facility</a><br>
    <a href="book_certificate.php">Request Certificate</a><br>
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
<?php endif; ?>

</body>
</html>