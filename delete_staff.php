<?php

include("db.php");


if(isset($_GET['id']))
{

$id = $_GET['id'];


$delete = mysqli_query($conn,
"DELETE FROM staff WHERE id='$id'");


if($delete)
{

echo "<script>

alert('Staff Deleted Successfully');

window.location='staff_list.php';

</script>";

}

else
{

echo "Delete Failed";

}


}

?>