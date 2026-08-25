<?php
include("db.php");

if(!isset($_GET['id']))
{
    header("Location: food_menu.php");
    exit();
}

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM food_menu WHERE id='$id'");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $food_name=$_POST['food_name'];
    $category=$_POST['category'];
    $price=$_POST['price'];
    $description=$_POST['description'];

    // Image Upload
    if($_FILES['image']['name']!="")
    {
        $image=$_FILES['image']['name'];
        $tmp=$_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,"images/".$image);
    }
    else
    {
        $image=$row['image'];
    }

    $sql="UPDATE food_menu SET
            food_name='$food_name',
            category='$category',
            price='$price',
            description='$description',
            image='$image'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: food_menu.php");
    }
    else
    {
        echo "Update Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Food</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
}

.card{
max-width:700px;
margin:40px auto;
padding:25px;
border:none;
border-radius:15px;
box-shadow:0 5px 20px rgba(0,0,0,.1);
}

img{
border-radius:10px;
}

</style>

</head>

<body>

<div class="card">

<h2 class="text-center mb-4">
Edit Food Item
</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Food Name</label>
<input type="text" name="food_name" class="form-control"
value="<?php echo $row['food_name']; ?>" required>
</div>

<div class="mb-3">
<label>Category</label>
<input type="text" name="category" class="form-control"
value="<?php echo $row['category']; ?>" required>
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price" class="form-control"
value="<?php echo $row['price']; ?>" required>
</div>

<div class="mb-3">
<label>Description</label>

<textarea name="description" class="form-control" rows="4"><?php echo $row['description']; ?></textarea>

</div>

<div class="mb-3">

<label>Current Image</label>

<br>

<img src="images/<?php echo $row['image']; ?>"
width="120">

</div>

<div class="mb-3">

<label>Change Image</label>

<input type="file"
name="image"
class="form-control">

</div>

<div class="text-center">

<button
class="btn btn-success"
name="update">

Update Food

</button>

<a href="food_menu.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</body>
</html>