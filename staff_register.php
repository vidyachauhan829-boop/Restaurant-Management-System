<?php
include("db.php");

if(isset($_POST['register']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $gender = mysqli_real_escape_string($conn,$_POST['gender']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $designation = mysqli_real_escape_string($conn,$_POST['designation']);
    $salary = mysqli_real_escape_string($conn,$_POST['salary']);
    $joining = mysqli_real_escape_string($conn,$_POST['joining']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO staff
    (full_name,gender,phone,email,designation,salary,joining_date,username,password)
    VALUES
    ('$name','$gender','$phone','$email','$designation','$salary','$joining','$username','$password')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Staff Registered Successfully');
        window.location='staff_register.php';
        </script>";
    }
    else
    {
        echo "<script>alert('".mysqli_error($conn)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Staff Registration | VSV Restaurant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background: linear-gradient(135deg,#fff8e1,#ffe0b2);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Navbar */

.navbar{
    background:#212529;
    box-shadow:0 3px 10px rgba(0,0,0,.2);
}

.navbar-brand{
    color:#ffc107 !important;
    font-size:30px;
    font-weight:bold;
}

.back-btn{
    color:#fff;
    text-decoration:none;
    font-size:17px;
    font-weight:500;
}

.back-btn:hover{
    color:#ffc107;
}

/* Card */

.main-card{
    margin-top:40px;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.card-header{
    background:linear-gradient(to right,#ff9800,#ffc107);
    color:white;
    text-align:center;
    padding:30px;
}

.card-header i{
    font-size:65px;
    margin-bottom:10px;
}

.card-header h2{
    font-size:42px;
    font-weight:bold;
    margin:0;
}

.card-body{
    padding:35px;
}

/* Labels */

.form-label{
    font-weight:600;
    color:#444;
}

.form-label i{
    color:#ff9800;
    margin-right:6px;
}

/* Inputs */

.form-control,
.form-select{
    height:50px;
    border-radius:10px;
    border:1px solid #ccc;
}

.form-control:focus,
.form-select:focus{
    border-color:#ff9800;
    box-shadow:0 0 10px rgba(255,152,0,.3);
}

/* Placeholder */

::placeholder{
    color:#999;
}

/* Buttons */

.btn-warning{
    background:#ff9800;
    border:none;
    font-size:18px;
    font-weight:bold;
    transition:.3s;
}

.btn-warning:hover{
    background:#e68900;
    transform:translateY(-3px);
}

.btn-secondary{
    font-size:18px;
    font-weight:bold;
    transition:.3s;
}

.btn-secondary:hover{
    transform:translateY(-3px);
}

/* Password Button */

.input-group .btn{
    border-radius:0 10px 10px 0;
}

/* Footer */

.card-footer{
    background:#212529;
    color:white;
    font-size:15px;
    padding:15px;
}

/* Responsive */

@media(max-width:768px){

.card-header h2{
    font-size:30px;
}

.card-header i{
    font-size:45px;
}

.card-body{
    padding:20px;
}

}
</style>

</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="#">
<i class="fas fa-utensils"></i> VSV Restaurant
</a>

<a href="admin_dashboard.php" class="back-btn">
<i class="fas fa-arrow-left"></i> Back to Dashboard
</a>

</div>

</nav>

<!-- Registration Card -->

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-9">

<div class="card main-card">

<div class="card-header">

<i class="fas fa-user-plus"></i>

<h2>Staff Registration</h2>

</div>

<div class="card-body">

<form method="POST">

<div class="row">
    <!-- Full Name -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-user text-warning"></i> Full Name
    </label>
    <input type="text" name="name" class="form-control" placeholder="Enter Full Name" required>
</div>

<!-- Gender -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-venus-mars text-warning"></i> Gender
    </label>
    <select name="gender" class="form-select" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>
</div>

<!-- Phone -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-phone text-warning"></i> Phone Number
    </label>
    <input type="text" name="phone" class="form-control" placeholder="Enter Mobile Number" required>
</div>

<!-- Email -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-envelope text-warning"></i> Email Address
    </label>
    <input type="email" name="email" class="form-control" placeholder="Enter Email Address" required>
</div>

<!-- Designation -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-briefcase text-warning"></i> Designation
    </label>
    <select name="designation" class="form-select" required>
        <option value="">Select Designation</option>
        <option>Manager</option>
        <option>Chef</option>
        <option>Waiter</option>
        <option>Cashier</option>
        <option>Cleaner</option>
    </select>
</div>

<!-- Salary -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-money-bill-wave text-warning"></i> Salary
    </label>
    <input type="number" name="salary" class="form-control" placeholder="Enter Salary" required>
</div>

<!-- Joining Date -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-calendar-alt text-warning"></i> Joining Date
    </label>
    <input type="date" name="joining" class="form-control" required>
</div>

<!-- Username -->
<div class="col-md-6 mb-3">
    <label class="form-label">
        <i class="fas fa-user-circle text-warning"></i> Username
    </label>
    <input type="text" name="username" class="form-control" placeholder="Create Username" required>
</div>

<!-- Password -->
<div class="col-md-12 mb-4">
    <label class="form-label">
        <i class="fas fa-lock text-warning"></i> Password
    </label>

    <div class="input-group">
        <input type="password"
               class="form-control"
               name="password"
               id="password"
               placeholder="Create Password"
               required>

        <button class="btn btn-outline-secondary"
                type="button"
                onclick="togglePassword()">
            <i class="fas fa-eye" id="eyeIcon"></i>
        </button>
    </div>
</div>

<!-- Buttons -->
<div class="col-md-6 d-grid mb-3">
    <button type="submit" name="register" class="btn btn-warning btn-lg">
        <i class="fas fa-user-plus"></i>
        Register Staff
    </button>
</div>

<div class="col-md-6 d-grid mb-3">
    <button type="reset" class="btn btn-secondary btn-lg">
        <i class="fas fa-eraser"></i>
        Reset Form
    </button>
</div>
</div> <!-- row end -->

</form>

</div> <!-- card-body end -->

<!-- Footer -->
<div class="card-footer text-center bg-dark text-white p-3">
    <small>
        <i class="fas fa-copyright"></i>
        2026 VSV Restaurant Management System | Staff Registration
    </small>
</div>

</div> <!-- card end -->

</div> <!-- col end -->

</div> <!-- row end -->

</div> <!-- container end -->


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Show / Hide Password -->
<script>

function togglePassword()
{
    var password = document.getElementById("password");
    var eye = document.getElementById("eyeIcon");

    if(password.type === "password")
    {
        password.type = "text";
        eye.classList.remove("fa-eye");
        eye.classList.add("fa-eye-slash");
    }
    else
    {
        password.type = "password";
        eye.classList.remove("fa-eye-slash");
        eye.classList.add("fa-eye");
    }
}

</script>

</body>
</html>