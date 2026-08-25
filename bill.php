<?php
include 'db.php';

if(!isset($_GET['id']))
{
    die("Invalid Bill");
}

$id = $_GET['id'];

$sql="SELECT * FROM orders WHERE id='$id'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0)
{
    die("Bill Not Found");
}

$row=mysqli_fetch_assoc($result);

$subtotal=$row['total_price'];

$gst=$subtotal*0.05;

$grand_total=$subtotal+$gst;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

body{

background:#ececec;

font-family:Poppins,sans-serif;

}

.invoice{

max-width:850px;

margin:40px auto;

background:#fff;

border-radius:20px;

overflow:hidden;

box-shadow:0 15px 40px rgba(0,0,0,.18);

}

.top{

background:#111;

padding:35px;

color:white;

}

.logo{

width:90px;

height:90px;

background:#ffc107;

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

font-size:42px;

color:#111;

margin:auto;

}

.restaurant{

font-size:34px;

font-weight:bold;

margin-top:15px;

}

.tagline{

color:#ddd;

}

.content{

padding:35px;

}

.line{

border-top:2px dashed #999;

margin:20px 0;

}

.table td{

padding:12px;

vertical-align:middle;

}

.badge-paid{

background:#198754;

padding:8px 18px;

border-radius:30px;

font-size:15px;

color:white;

font-weight:bold;

}

.total{

font-size:26px;

font-weight:bold;

color:#198754;

}

.btn-custom{

border-radius:30px;

padding:12px 28px;

font-weight:bold;

}

</style>

</head>

<body>

<div class="invoice">

<div class="top text-center">

<div class="logo">

<i class="fas fa-utensils"></i>

</div>

<h2 class="restaurant">

VSV RESTAURANT

</h2>

<p class="tagline">

Premium Food • Fresh Taste • Best Service

</p>

</div>

<div class="content">

<div class="row">

<div class="col-md-6">

<h4>

Invoice

</h4>

<p>

<b>Invoice No :</b>

#<?php echo $row['id']; ?>

</p>

<p>

<b>Date :</b>

<?php echo date("d M Y",strtotime($row['order_date'])); ?>

</p>

</div>

<div class="col-md-6 text-md-end">

<span class="badge-paid">

<?php echo strtoupper($row['payment']); ?>

</span>

</div>

</div>

<div class="line"></div>
<div class="row">

<div class="col-md-6">

<h4 class="mb-3">

Customer Details

</h4>

<table class="table table-borderless">

<tr>

<td width="40%">

<b>Customer</b>

</td>

<td>

<?php echo $row['customer_name']; ?>

</td>

</tr>

<tr>

<td>

<b>Phone</b>

</td>

<td>

<?php echo $row['phone']; ?>

</td>

</tr>

<tr>

<td>

<b>Food Item</b>

</td>

<td>

<?php echo $row['food_name']; ?>

</td>

</tr>

<tr>

<td>

<b>Payment</b>

</td>

<td>

<span class="badge bg-success">

<?php echo $row['payment']; ?>

</span>

</td>

</tr>

</table>

</div>

<div class="col-md-6 text-center">

<div class="border rounded-4 p-4 shadow-sm">

<h6 class="text-muted">

Total Amount

</h6>

<h2 class="text-warning fw-bold">

₹<?php echo number_format($grand_total,2); ?>

</h2>

<p class="mb-0">

Inclusive of GST

</p>

</div>

</div>

</div>

<div class="line"></div>

<h4 class="mb-4">

Order Summary

</h4>

<table class="table table-bordered text-center align-middle">

<thead class="table-dark">

<tr>

<th>Food</th>

<th>Price</th>

<th>Qty</th>

<th>Total</th>

</tr>

</thead>

<tbody>

<tr>

<td>

<?php echo $row['food_name']; ?>

</td>

<td>

₹<?php echo number_format($row['price'],2); ?>

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

₹<?php echo number_format($row['total_price'],2); ?>

</td>

</tr>

</tbody>

</table>

<div class="line"></div>

<h4 class="mb-3">

Bill Summary

</h4>

<table class="table">

<tr>

<td>

Subtotal

</td>

<td class="text-end">

₹<?php echo number_format($subtotal,2); ?>

</td>

</tr>

<tr>

<td>

GST (5%)

</td>

<td class="text-end">

₹<?php echo number_format($gst,2); ?>

</td>

</tr>

<tr class="table-warning">

<td>

<b>Grand Total</b>

</td>

<td class="text-end total">

₹<?php echo number_format($grand_total,2); ?>

</td>

</tr>

</table>

<div class="line"></div>
<div class="row mt-4">

<div class="col-md-6">

<h5 class="fw-bold text-warning">

Restaurant Address

</h5>

<p class="mb-1">

📍 Near Main Market, Pune 

</p>

<p class="mb-1">

📞 +91 9876543210

</p>

<p>

📧 vsvrestaurant@gmail.com

</p>

</div>
<div class="bill">

    <!-- Restaurant Name -->

    <!-- Customer Details -->

    <!-- Order Details Table -->

    <!-- Total Amount -->

    <hr>

    <h3 class="text-end text-success">
        Grand Total : ₹<?php echo $row['total_price']; ?>
    </h3>

    <!-- Buttons -->

    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-warning">
            <i class="fa fa-print"></i> Print Bill
        </button>

        <a href="index.php" class="btn btn-dark">
            Back Home
        </a>
    </div>

    <!-- ⭐ YAHAN PASTE KARO ⭐ -->

    <div class="text-center mt-4">

       <img src="images/menu_qr - Copy.jpg"
     alt="Menu QR"
     width="170"
     class="img-fluid rounded shadow">

        <p class="mt-2 fw-bold text-warning">
            📱 Scan to View Menu
        </p>

    </div>

</div>

<div class="col-md-6 text-end">

<img src=""
class="img-thumbnail">

<p class="mt-2">


</p>

</div>

</div>

<div class="line"></div>

<div class="alert alert-warning text-center">

<h4 class="mb-2">

❤️ Thank You For Visiting ❤️

</h4>

<p class="mb-0">

We appreciate your order.

Hope to serve you again!

</p>

</div>

<div class="text-center mt-4">

<button onclick="window.print()"
class="btn btn-warning btn-custom me-2">

<i class="fas fa-print"></i>

Print Bill

</button>

<a href="menu.php"
class="btn btn-dark btn-custom">

<i class="fas fa-utensils"></i>

Order Again

</a>

</div>

<div class="line"></div>

<div class="text-center text-muted">

<small>

Invoice generated on

<?php echo date("d M Y h:i A"); ?>

</small>

<br><br>

<small>

This is a computer generated invoice.

No signature required.

</small>

</div>

</div>

</div>

<script>

window.onload=function(){

setTimeout(function(){

window.print();

},700);

}

</script>

</body>

</html>