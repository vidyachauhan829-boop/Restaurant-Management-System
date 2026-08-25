<?php

// Database connection
$conn = mysqli_connect("localhost", "root", "", "restaurant_db");

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check ID
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // Delete feedback
    $sql = "DELETE FROM feedback WHERE id = $id";

    if (mysqli_query($conn, $sql)) {

        // Delete hone ke baad feedback list par wapas
        header("Location: feedback_list.php");
        exit();

    } else {

        echo "Error deleting feedback: " . mysqli_error($conn);
    }

} else {

    header("Location: feedback_list.php");
    exit();
}

?>