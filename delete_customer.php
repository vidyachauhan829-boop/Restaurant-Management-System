<?php

include("db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $delete = mysqli_query($conn,
    "DELETE FROM customers WHERE id='$id'");


    if($delete)
    {
        echo "<script>
        alert('Customer Deleted Successfully');
        window.location='customers.php';
        </script>";
    }
    else
    {
        echo "Delete Failed";
    }

}

?>