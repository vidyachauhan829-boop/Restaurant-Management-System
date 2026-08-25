<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get booking ID
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // Delete booking
    $sql = "DELETE FROM bookings WHERE id = $id";

    if (mysqli_query($conn, $sql)) {

        // Go back to booking list
        header("Location: booking_list.php");
        exit();

    } else {

        echo "Error deleting booking: " . mysqli_error($conn);
    }

} else {

    header("Location: booking_list.php");
    exit();
}

?>