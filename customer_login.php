<?php

session_start();

include("db.php");


if(isset($_POST['login']))
{

$email = mysqli_real_escape_string($conn,$_POST['email']);

$password = $_POST['password'];


// Email check

$query = mysqli_query($conn,
"SELECT * FROM customers WHERE email='$email'"
);



if(mysqli_num_rows($query)>0)
{

$row = mysqli_fetch_assoc($query);


// Password verify

if(password_verify($password,$row['password']))
{


$_SESSION['customer_id'] = $row['id'];
$_SESSION['customer_name'] = $row['name'];
$_SESSION['customer_email'] = $row['email'];

echo "<script>

alert('Login Successful');

window.location='customer_dashboard.php';

</script>";


}

else
{

echo "<script>

alert('Wrong Password');

</script>";

}


}

else
{

echo "<script>

alert('Email not registered');

</script>";

}


}


?>



<!DOCTYPE html>
<html>

<head>


<title>Customer Login</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>


body{

background:linear-gradient(135deg,#ff9800,#ffcc80);

height:100vh;

display:flex;

justify-content:center;

align-items:center;

font-family:Poppins;

}



.login-box{


background:white;

width:420px;

padding:35px;

border-radius:20px;

box-shadow:0 10px 30px rgba(0,0,0,.2);


}



h2{

text-align:center;

color:#ff6f00;

font-weight:bold;

margin-bottom:25px;

}



.form-control{

height:50px;

border-radius:10px;

}



.btn-login{

background:#ff9800;

color:white;

font-weight:bold;

border-radius:10px;

padding:12px;

}



.btn-login:hover{

background:#e65100;

color:white;

}



</style>


</head>



<body>



<div class="login-box">



<h2>
🍽 Customer Login
</h2>



<form method="POST">



<div class="mb-3">

<input 
type="email"
name="email"
class="form-control"
placeholder="Enter Email"
required>

</div>




<div class="mb-3">

<input 
type="password"
name="password"
class="form-control"
placeholder="Enter Password"
required>

</div>




<button 
name="login"
class="btn btn-login w-100">

Login

</button>



<p class="text-center mt-3">

New Customer?

<a href="customer_register.php">

Register Here

</a>


</p>



</form>



</div>



</body>

</html>