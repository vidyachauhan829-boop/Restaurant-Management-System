<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin']))
{
    header("Location:admin.php");
    exit();
}

$search="";

if(isset($_GET['search']))
{
    $search=mysqli_real_escape_string($conn,$_GET['search']);

    $sql="SELECT * FROM food_menu
          WHERE food_name LIKE '%$search%'
          OR category LIKE '%$search%'
          ORDER BY id DESC";
}
else
{
    $sql="SELECT * FROM food_menu ORDER BY id DESC";
}

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Food Menu Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI,sans-serif;
}

/* Navbar */

.navbar{
    background:#212529;
}

.navbar-brand{
    color:#ffc107 !important;
    font-size:28px;
    font-weight:bold;
}

.navbar-brand i{
    margin-right:8px;
}

/* Page Heading */

.page-title{
    font-size:35px;
    font-weight:bold;
    color:#212529;
}

/* Card */

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

/* Search */

.search-box input{
    height:48px;
}

.search-box .btn{
    height:48px;
}

/* Buttons */

.btn-warning{
    font-weight:bold;
}

.table img{
    border-radius:10px;
}

thead{
    background:#212529;
    color:white;
}

</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="#">

<i class="fas fa-utensils"></i>

VSV Restaurant Admin

</a>

<div>

<a href="add_food.php" class="btn btn-warning">

<i class="fas fa-plus-circle"></i>

Add New Food

</a>

<a href="admin_dashboard.php" class="btn btn-light">

<i class="fas fa-arrow-left"></i>

Dashboard

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="page-title">

🍽 Food Menu Management

</h2>

</div>

<!-- Search -->

<form method="GET">

<div class="row mb-4">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Food Name or Category..."
value="<?php echo $search; ?>">

</div>

<div class="col-md-2 d-grid">

<button class="btn btn-primary">

<i class="fas fa-search"></i>

Search

</button>

</div>

</div>

</form>

<div class="card">

<div class="card-body">

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">

<thead>

<tr>

<th width="8%">ID</th>

<th width="15%">Image</th>

<th width="18%">Food Name</th>

<th width="15%">Category</th>

<th width="10%">Price</th>

<th width="24%">Description</th>

<th width="10%">Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>

<?php

if($row['image']!="" && file_exists("food_images/".$row['image']))
{
?>

<img src="food_images/<?php echo $row['image']; ?>"
     width="90"
     height="70"
     style="object-fit:cover;border-radius:10px;">

<?php
}
else
{
?>

<img src="https://via.placeholder.com/90x70?text=No+Image"
     class="img-thumbnail">

<?php
}
?>

</td>

<td class="fw-bold text-dark">

<?php echo $row['food_name']; ?>

</td>

<td>

<span class="badge bg-primary">

<?php echo $row['category']; ?>

</span>

</td>

<td>

<span class="badge bg-success">

₹ <?php echo $row['price']; ?>

</span>

</td>

<td style="text-align:left;">

<?php echo $row['description']; ?>

</td>

<td>

<a href="edit_food.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
    <i class="fas fa-edit"></i> Edit
</a>

<a href="delete_food.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this food item?');">
    <i class="fas fa-trash"></i> Delete
</a>

</td>

<?php

    }
}
else
{
?>

<tr>

<td colspan="7" class="text-center text-danger fw-bold">

<i class="fas fa-exclamation-circle"></i>

No Food Items Found!

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>
<!-- Footer -->

<div class="row mt-4">

    <div class="col-md-6">

        <?php

        $count = mysqli_query($conn,"SELECT COUNT(*) AS total FROM food_menu");
        $total = mysqli_fetch_assoc($count);

        ?>

        <div class="alert alert-info">

            <i class="fas fa-hamburger"></i>

            <strong>Total Food Items :</strong>

            <?php echo $total['total']; ?>

        </div>

    </div>

    <div class="col-md-6 text-end">

        <a href="add_food.php" class="btn btn-success">

            <i class="fas fa-plus-circle"></i>

            Add More Food

        </a>

        <a href="admin_dashboard.php" class="btn btn-dark">

            <i class="fas fa-home"></i>

            Dashboard

        </a>

    </div>

</div>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Search Auto Focus -->

<script>

document.addEventListener("DOMContentLoaded",function(){

    const searchBox=document.querySelector("input[name='search']");

    if(searchBox)
    {
        searchBox.focus();
    }

});

</script>

</body>

</html>