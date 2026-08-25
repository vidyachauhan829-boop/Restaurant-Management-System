<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin']))
{
    header("Location: admin.php");
    exit();
}

$msg="";

if(isset($_POST['add_food']))
{
    $food_name=$_POST['food_name'];
    $category=$_POST['category'];
    $price=$_POST['price'];
    $description=$_POST['description'];

    $image=$_FILES['image']['name'];
    $temp=$_FILES['image']['tmp_name'];

    if(!is_dir("food_images"))
    {
        mkdir("food_images");
    }

    move_uploaded_file($temp,"food_images/".$image);

    $sql="INSERT INTO food_menu(food_name,category,price,image,description)
          VALUES('$food_name','$category','$price','$image','$description')";

    if(mysqli_query($conn,$sql))
    {
        $msg="Food Added Successfully!";
    }
    else
    {
        $msg="Error : ".mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>

<head>

<title>Add Food</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
background:#f5f5f5;
}

.card{
border-radius:15px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>
🍽 Add New Food
</h3>

</div>

<div class="card-body">

<?php
if($msg!="")
{
echo "<div class='alert alert-success'>$msg</div>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">

<label class="form-label">
Food Name
</label>

<input
type="text"
name="food_name"
class="form-control"
placeholder="Enter Food Name"
required>

</div>

<div class="mb-3">

<label class="form-label">
Category
</label>

<select
name="category"
class="form-select"
required>

<option value="">Select Category</option>

<option>Pizza</option>

<option>Burger</option>

<option>Pasta</option>

<option>Biryani</option>

<option>Main Course</option>

<option>Chinese</option>

<option>South Indian</option>

<option>Fast Food</option>

<option>Dessert</option>

<option>Beverage</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Price (₹)
</label>

<input
type="number"
name="price"
class="form-control"
placeholder="Enter Price"
required>

</div>

<div class="mb-3">

<label class="form-label">
Food Image
</label>

<input
type="file"
name="image"
class="form-control"
accept="image/*"
required>

</div>

<div class="mb-3">

<label class="form-label">
Description
</label>

<textarea
name="description"
class="form-control"
rows="4"
placeholder="Enter Food Description"
required></textarea>

</div>

<div class="d-grid gap-2">

<button
type="submit"
name="add_food"
class="btn btn-success btn-lg">

<i class="fas fa-plus-circle"></i>

Add Food

</button>

<a
href="food_menu.php"
class="btn btn-primary">

<i class="fas fa-list"></i>

View Food Menu

</a>

<a
href="admin_dashboard.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back to Dashboard

</a>

</div>
</form>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>