<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: admin.php");
    exit();
}

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    // Image ka naam nikalna
    $result = mysqli_query($conn, "SELECT image FROM food_menu WHERE id='$id'");

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        // Image delete karna
        if(!empty($row['image']))
        {
            $imagePath = "food_images/".$row['image'];

            if(file_exists($imagePath))
            {
                unlink($imagePath);
            }
        }

        // Database se record delete karna
        $delete = mysqli_query($conn, "DELETE FROM food_menu WHERE id='$id'");

        if($delete)
        {
            echo "<script>
                    alert('Food Item Deleted Successfully!');
                    window.location='food_menu.php';
                  </script>";
        }
        else
        {
            echo "<script>
                    alert('Error: ".mysqli_error($conn)."');
                    window.location='food_menu.php';
                  </script>";
        }
    }
    else
    {
        echo "<script>
                alert('Food Item Not Found!');
                window.location='food_menu.php';
              </script>";
    }
}
else
{
    header("Location: food_menu.php");
    exit();
}
?>