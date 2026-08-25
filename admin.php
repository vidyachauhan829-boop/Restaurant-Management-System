<?php
session_start();
include "db.php";

// Agar admin pehle se login hai to dashboard par bhej do
if(isset($_SESSION['admin']))
{
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $_SESSION['admin'] = $username;

        header("Location: admin_dashboard.php");
        exit();
    }
    else
    {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>VSV Restaurant Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,Helvetica,sans-serif;
}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:
linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
url("https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80");

background-size:cover;

background-position:center;

}

.login-box{

width:430px;

background:rgba(255,255,255,.96);

padding:40px;

border-radius:20px;

box-shadow:0 20px 45px rgba(0,0,0,.35);

}

.logo{

font-size:65px;

text-align:center;

margin-bottom:10px;

}

.form-control{

height:50px;

}

.input-group-text{

background:#ffc107;

border:none;

}

.btn-login{

height:50px;

font-size:18px;

font-weight:bold;

border-radius:10px;

}

.extra-links{

display:flex;

justify-content:space-between;

margin-top:15px;

}

.extra-links a{

text-decoration:none;

font-size:14px;

}

.alert{

border-radius:10px;

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">🍽️</div>

<h2 class="text-center text-warning fw-bold">
VSV Restaurant
</h2>

<p class="text-center text-muted mb-4">
Admin Login Panel
</p>

<?php
if($error!="")
{
?>
<div class="alert alert-danger text-center">
<?php echo $error; ?>
</div>
<?php
}
?>
<form method="POST">

<div class="mb-3">

<label class="form-label fw-bold">
Username
</label>

<div class="input-group">

<span class="input-group-text">
<i class="fas fa-user"></i>
</span>

<input
type="text"
name="username"
class="form-control"
placeholder="Enter Admin Username"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
Password
</label>

<div class="input-group">

<span class="input-group-text">
<i class="fas fa-lock"></i>
</span>

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Enter Password"
required>

<button
type="button"
class="btn btn-warning"
onclick="togglePassword()">

<i class="fas fa-eye"></i>

</button>

</div>

</div>

<div class="d-flex justify-content-between align-items-center mb-4">

<div class="form-check">

<input
class="form-check-input"
type="checkbox"
id="remember">

<label
class="form-check-label"
for="remember">

Remember Me

</label>

</div>

<a
href="#"
class="text-decoration-none">

Forgot Password?

</a>

</div>

<button
type="submit"
name="login"
class="btn btn-warning btn-login w-100">

<i class="fas fa-sign-in-alt"></i>

Login

</button>

<hr>

<div class="text-center">

<a
href="index.php"
class="btn btn-outline-dark w-100">

<i class="fas fa-arrow-left"></i>

Back to Home

</a>

</div>

</form>
<script>

function togglePassword()
{
    var password = document.getElementById("password");

    if(password.type === "password")
    {
        password.type = "text";
    }
    else
    {
        password.type = "password";
    }
}

</script>

</body>

</html>