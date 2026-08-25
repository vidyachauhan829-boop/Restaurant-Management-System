<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: admin.php");
    exit();
}

$admin = $_SESSION['admin'];

/* Dashboard Counts */

$food = mysqli_query($conn,"SELECT COUNT(*) AS total FROM food_menu");
$food_count = mysqli_fetch_assoc($food)['total'];

$order = mysqli_query($conn,"SELECT COUNT(*) AS total FROM orders");
$order_count = mysqli_fetch_assoc($order)['total'];

$booking = mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings");
$booking_count = mysqli_fetch_assoc($booking)['total'];

$feedback = mysqli_query($conn,"SELECT COUNT(*) AS total FROM feedback");
$feedback_count = mysqli_fetch_assoc($feedback)['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100vh;
background:#212529;
overflow-y:auto;
}

.logo{
color:#ffc107;
font-size:32px;
font-weight:bold;
text-align:center;
padding:20px;
border-bottom:1px solid #444;
}

.logo i{
margin-right:8px;
}

.sidebar a{
display:block;
padding:16px 25px;
color:#fff;
text-decoration:none;
font-size:17px;
transition:.3s;
}

.sidebar a i{
width:28px;
}

.sidebar a:hover,
.sidebar .active{
background:#ffc107;
color:#000;
}

/* Main */

.main{
margin-left:250px;
padding:30px;
}

/* Top */

.topbar{
background:#fff;
padding:18px 25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.topbar h2{
font-weight:bold;
}

.topbar span{
color:#ff9800;
}

.admin-box{
font-size:18px;
font-weight:bold;
}

.admin-box i{
color:#ff9800;
margin-right:8px;
}

/* Cards */

.dashboard-card{
border:none;
border-radius:18px;
color:#fff;
padding:30px;
box-shadow:0 8px 20px rgba(0,0,0,.15);
transition:.3s;
}

.dashboard-card:hover{
transform:translateY(-8px);
}

.dashboard-card i{
font-size:50px;
margin-bottom:15px;
}

.dashboard-card h5{
font-size:20px;
}

.dashboard-card h2{
font-size:40px;
font-weight:bold;
margin-top:10px;
}

.orange{background:#ff9800;}
.green{background:#28a745;}
.blue{background:#17a2b8;}
.red{background:#dc3545;}

.section-title{
background:#212529;
color:#fff;
padding:12px 20px;
border-radius:10px;
font-size:22px;
font-weight:bold;
margin-bottom:20px;
}

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

<div class="logo">
<i class="fas fa-utensils"></i>
VSV Admin
</div>

<a href="admin_dashboard.php" class="active">
<i class="fas fa-home"></i>
Dashboard
</a>

<a href="food_menu.php">
<i class="fas fa-hamburger"></i>
Food Menu
</a>

<a href="orders.php">
<i class="fas fa-shopping-cart"></i>
Orders
</a>

<a href="booking_list.php">
<i class="fas fa-calendar-check"></i>
Bookings
</a>

<a href="feedback_list.php">
<i class="fas fa-star"></i>
Feedback
</a>

<a href="staff_register.php">
<i class="fas fa-user-plus"></i>
Staff Registration
</a>

<a href="staff_list.php">
<i class="fas fa-users"></i>
Staff List
</a>

<a href="customers.php">
<i class="fas fa-user"></i>
Customers
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i>
Logout
</a>

</div>

<div class="main">

<div class="topbar">

<h2>Welcome, <span><?php echo $admin; ?></span></h2>

<div class="admin-box">
<i class="fas fa-user-circle"></i>
Administrator
</div>

</div>
<!-- Dashboard Cards -->

<div class="row g-4">

    <!-- Food Card -->
    <div class="col-lg-3 col-md-6">

        <div class="dashboard-card orange text-center">

            <i class="fas fa-hamburger"></i>

            <h5>Total Food Items</h5>

            <h2><?php echo $food_count; ?></h2>

        </div>

    </div>

    <!-- Orders Card -->
    <div class="col-lg-3 col-md-6">

        <div class="dashboard-card green text-center">

            <i class="fas fa-shopping-cart"></i>

            <h5>Total Orders</h5>

            <h2><?php echo $order_count; ?></h2>

        </div>

    </div>

    <!-- Booking Card -->
    <div class="col-lg-3 col-md-6">

        <div class="dashboard-card blue text-center">

            <i class="fas fa-calendar-check"></i>

            <h5>Total Bookings</h5>

            <h2><?php echo $booking_count; ?></h2>

        </div>

    </div>

    <!-- Feedback Card -->
    <div class="col-lg-3 col-md-6">

        <div class="dashboard-card red text-center">

            <i class="fas fa-star"></i>

            <h5>Total Feedback</h5>

            <h2><?php echo $feedback_count; ?></h2>

        </div>

    </div>

</div>

<!-- Space -->
<div class="my-5"></div>

<!-- Quick Actions + Dashboard Summary -->

<div class="row">

    <!-- Quick Actions -->

    <div class="col-lg-4 mb-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-warning text-dark fw-bold fs-4">
                <i class="fas fa-bolt"></i> Quick Actions
            </div>

            <div class="card-body">

                <div class="d-grid gap-3">

                    <a href="food_menu.php" class="btn btn-success btn-lg">
                        <i class="fas fa-plus-circle"></i>
                        Add Food Item
                    </a>

                    <a href="staff_register.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus"></i>
                        Staff Registration
                    </a>

                    <a href="booking_list.php" class="btn btn-info btn-lg text-white">
                        <i class="fas fa-calendar-check"></i>
                        View Bookings
                    </a>

                    <a href="orders.php" class="btn btn-dark btn-lg">
                        <i class="fas fa-shopping-cart"></i>
                        Manage Orders
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Dashboard Summary -->

    <div class="col-lg-8 mb-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-dark text-white fw-bold fs-4">

                <i class="fas fa-chart-line"></i>

                Dashboard Summary

            </div>

            <div class="card-body">
                <!-- Dashboard Summary Table -->

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-warning">

<tr>

<th>Module</th>
<th>Total Records</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<tr>
<td><i class="fas fa-hamburger text-warning"></i> Food Items</td>
<td><?php echo $food_count; ?></td>
<td><span class="badge bg-success">Active</span></td>
</tr>

<tr>
<td><i class="fas fa-shopping-cart text-primary"></i> Orders</td>
<td><?php echo $order_count; ?></td>
<td><span class="badge bg-primary">Running</span></td>
</tr>

<tr>
<td><i class="fas fa-calendar-check text-info"></i> Bookings</td>
<td><?php echo $booking_count; ?></td>
<td><span class="badge bg-info">Confirmed</span></td>
</tr>

<tr>
<td><i class="fas fa-star text-danger"></i> Feedback</td>
<td><?php echo $feedback_count; ?></td>
<td><span class="badge bg-warning text-dark">Received</span></td>
</tr>

</tbody>

</table>

</div>

</div>
</div>

</div>

</div>

<!-- Recent Orders -->

<div class="card shadow border-0 rounded-4 mt-4">

<div class="card-header bg-primary text-white fw-bold fs-4">

<i class="fas fa-clock"></i>

Recent Orders

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-striped table-hover">

<thead>

<tr>

<th>ID</th>
<th>Customer</th>
<th>Food</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>

</tr>

</thead>

<tbody>


<?php

$recent = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC LIMIT 5");

while($row=mysqli_fetch_assoc($recent))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['food_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total_price']; ?></td>

<td>

<?php

if($row['order_status']=="Pending")
{
echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
elseif($row['order_status']=="Completed")
{
echo "<span class='badge bg-success'>Completed</span>";
}
else
{
echo "<span class='badge bg-danger'>Cancelled</span>";
}

?>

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
<!-- Recent Feedback -->

<div class="card shadow border-0 rounded-4 mt-4">

    <div class="card-header bg-success text-white fw-bold fs-4">

        <i class="fas fa-comments"></i>
        Recent Feedback

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-striped table-hover align-middle">

                <thead class="table-success">

                    <tr>

                        <th>ID</th>
                        <th>Name</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $feedback = mysqli_query($conn,"SELECT * FROM feedback ORDER BY id DESC LIMIT 6");

                if(mysqli_num_rows($feedback)>0)
                {
                    while($row=mysqli_fetch_assoc($feedback))
                    {
                ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['name']; ?></td>

                        <td>

                        <?php

                        $rating = $row['emoji_rating'];

                        if($rating==5)
                            echo "😍 Excellent";
                        elseif($rating==4)
                            echo "😊 Very Good";
                        elseif($rating==3)
                            echo "🙂 Good";
                        elseif($rating==2)
                            echo "😐 Average";
                        else
                            echo "😞 Poor";

                        ?>

                        </td>

                        <td><?php echo $row['message']; ?></td>

                        <td><?php echo $row['created_at']; ?></td>

                    </tr>

                <?php
                    }
                }
                else
                {
                    echo "<tr><td colspan='5' class='text-center text-danger'>No Feedback Available</td></tr>";
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Footer -->

<div class="text-center mt-5 mb-3 text-secondary">

<hr>

<p class="mb-0">
© <?php echo date("Y"); ?> <b>VSV Restaurant Management System</b><br>
Designed with ❤️ using Bootstrap & PHP
</p>

</div>

</div> <!-- Main End -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>