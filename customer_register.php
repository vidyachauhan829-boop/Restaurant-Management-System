<?php

session_start();
include("db.php");


if(isset($_POST['register']))
{

$name = mysqli_real_escape_string($conn,$_POST['name']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$address = mysqli_real_escape_string($conn,$_POST['address']);

$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];


// Password check

if($password != $confirm_password)
{
    echo "<script>
    alert('Password and Confirm Password not match');
    </script>";
}
else
{

// Email check

$check = mysqli_query($conn,
"SELECT * FROM customers WHERE email='$email'");


if(mysqli_num_rows($check)>0)
{
    echo "<script>
    alert('Email already registered');
    </script>";
}

else
{

$hash_password = password_hash($password,PASSWORD_DEFAULT);


$query = mysqli_query($conn,

"INSERT INTO customers
(name,phone,email,password,address)

VALUES

('$name','$phone','$email','$hash_password','$address')"

);



if($query)
{

$_SESSION['customer_id'] = mysqli_insert_id($conn);

$_SESSION['customer_name'] = $name;


echo "<script>

alert('Registration Successful');

window.location='customer_dashboard.php';

</script>";

}

else
{

echo "Registration Failed";

}


}

}

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Customer Registration</title>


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


.register-box{

background:white;

width:450px;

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

border-radius:10px;

padding:12px;

}


.btn-register{

background:#ff9800;

color:white;

font-weight:bold;

border-radius:10px;

}


.btn-register:hover{

background:#e65100;

color:white;

}


</style>

</head>


<body>


<div class="register-box">


<h2>
🍽 Customer Register
</h2>



<form method="POST">


<div class="mb-3">

<input type="text"
name="name"
class="form-control"
placeholder="Full Name"
required>

</div>



<div class="mb-3">

<input type="text"
name="phone"
class="form-control"
placeholder="Phone Number"
required>

</div>



<div class="mb-3">

<input type="email"
name="email"
class="form-control"
placeholder="Email Address"
required>

</div>



<div class="mb-3">

<textarea
name="address"
class="form-control"
placeholder="Address"
required></textarea>

</div>



<div class="mb-3">

<input type="password"
name="password"
class="form-control"
placeholder="Password"
required>

</div>



<div class="mb-3">

<input type="password"
name="confirm_password"
class="form-control"
placeholder="Confirm Password"
required>

</div>



<button 
name="register"
class="btn btn-register w-100">

Register Now

</button>


<p class="text-center mt-3">

Already have account?

<a href="customer_login.php">
Login Here
</a>


</p>


</form>


</div>


</body>

</html>