<?php

session_start();

// Admin session remove
unset($_SESSION['admin']);

// Complete session destroy
session_destroy();

// Admin login page par redirect
header("Location: admin.php");
exit();

?>
