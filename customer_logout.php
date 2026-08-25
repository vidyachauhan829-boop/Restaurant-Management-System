<?php

session_start();

// Saari session delete
session_unset();

session_destroy();

// Login page par bhejo
header("Location: customer_login.php");
exit();

?>