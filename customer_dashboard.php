<?php

session_start();


if(!isset($_SESSION['customer_id']))
{
    header("Location: customer_login.php");
    exit();
}


$name = $_SESSION['customer_name'];

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Customer Dashboard</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">



<style>


body{

background:#f4f6f9;

font-family:Poppins,sans-serif;

}



.navbar{

background:#212529;

}



.navbar-brand{

color:#ffc107 !important;

font-size:25px;

font-weight:bold;

}



.welcome-box{

margin-top:40px;

background:linear-gradient(135deg,#ff9800,#ff6f00);

color:white;

padding:40px;

border-radius:20px;

text-align:center;

box-shadow:0 10px 25px rgba(0,0,0,.2);

}



.card{

border:none;

border-radius:20px;

padding:25px;

text-align:center;

box-shadow:0 5px 20px rgba(0,0,0,.1);

transition:.3s;

}



.card:hover{

transform:translateY(-8px);

}



.card i{

font-size:45px;

color:#ff9800;

margin-bottom:15px;

}



.btn-custom{

background:#ff9800;

color:white;

font-weight:bold;

}



.btn-custom:hover{

background:#e65100;

color:white;

}



</style>


</head>


<body>



<nav class="navbar navbar-dark">

<div class="container">


<a class="navbar-brand">

🍽 Restaurant

</a>


<a href="customer_logout.php" 
class="btn btn-danger">

<i class="fa fa-sign-out"></i>

Logout

</a>


</div>

</nav>




<div class="container">



<div class="welcome-box">


<h2>

Welcome <?php echo $name; ?> 👋

</h2>


<p>

Welcome to Restaurant Management System

</p>


</div>





<div class="row mt-5">



<div class="col-md-3 mb-4">


<div class="card">


<i class="fa fa-utensils"></i>


<h5>

Food Menu

</h5>


<a href="menu.php" 
class="btn btn-custom mt-3">

View Menu

</a>


</div>


</div>





<div class="col-md-3 mb-4">


<div class="card">


<i class="fa fa-shopping-cart"></i>


<h5>

Order Food

</h5>


<a href="menu.php" 
class="btn btn-custom mt-3">

Order Now

</a>


</div>


</div>





<div class="col-md-3 mb-4">


<div class="card">


<i class="fa fa-calendar-check"></i>


<h5>

Book Table

</h5>


<a href="booking.php" 
class="btn btn-custom mt-3">

Book Now

</a>


</div>


</div>





<div class="col-md-3 mb-4">


<div class="card">


<i class="fa fa-star"></i>


<h5>

Feedback

</h5>


<a href="feedback.php" 
class="btn btn-custom mt-3">

Give Feedback

</a>


</div>


</div>



</div>



</div>


</body>

</html>