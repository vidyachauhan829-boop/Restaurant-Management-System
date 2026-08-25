<?php

include 'db.php';

$food_name = "";
$price = "";


/* ================= DATABASE FOOD BY ID ================= */

if(isset($_GET['id']))
{
    $id = (int)$_GET['id'];

    $query = "SELECT food_name, price 
              FROM food_menu 
              WHERE id=$id 
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if($result && mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $food_name = $row['food_name'];
        $price = (float)$row['price'];
    }
}


/* ================= OLD MENU FOODS ================= */

elseif(isset($_GET['food']))
{
    $food_name = $_GET['food'];

    $food_prices = [

        "Samosa" => 25,
        "French Fries" => 99,
        "Garlic Bread" => 149,
        "Spring Rolls" => 189,

        "Margherita Pizza" => 249,
        "Cheese Pizza" => 329,
        "Farmhouse Pizza" => 379,

        "Veg Burger" => 199,
        "Cheese Burger" => 249,
        "Paneer Burger" => 279,
        "Double Burger" => 349,

        "White Sauce Pasta" => 299,
        "Red Sauce Pasta" => 289,
        "Cheese Pasta" => 349,

        "Hakka Noodles" => 229,
        "Fried Rice" => 249,
        "Manchurian" => 269,

        "Paneer Butter Masala" => 349,
        "Shahi Paneer" => 369,
        "Veg Kolhapuri" => 329,
        "Dal Tadka" => 249,

        "Veg Biryani" => 299,
        "Jeera Rice" => 169,
        "Steam Rice" => 129,

        "Butter Naan" => 60,
        "Garlic Naan" => 80,
        "Tandoori Roti" => 30,
        "Lachha Paratha" => 70,

        "Chocolate Cake" => 199,
        "Brownie" => 179,
        "Ice Cream" => 149,
        "Gulab Jamun" => 99,

        "Cold Coffee" => 180,
        "Mango Shake" => 160,
        "Fresh Lime" => 99,
        "Orange Juice" => 120

    ];


    if(isset($food_prices[$food_name]))
    {
        $price = $food_prices[$food_name];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Place Order | VSV Restaurant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-dark bg-dark fixed-top">

<div class="container">

<a class="navbar-brand d-flex align-items-center"
href="index.php">

<div class="logo-box">

👩🏻‍🍳

</div>

<div class="ms-2">

<h3 class="m-0 text-warning">

VSV

</h3>

<small class="text-white">

Premium Restaurant

</small>

</div>

</a>

</div>

</nav>



<!-- ================= ORDER FORM ================= -->

<section class="py-5 mt-5">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow rounded-4 p-4">

<h2 class="text-center mb-4">

<i class="fas fa-shopping-cart text-warning"></i>

Place Your Order

</h2>


<form method="POST">


<!-- Customer Name -->

<div class="mb-3">

<label class="form-label">

Customer Name

</label>

<input type="text"
name="customer_name"
class="form-control"
placeholder="Enter your name"
required>

</div>



<!-- Phone -->

<div class="mb-3">

<label class="form-label">

Phone Number

</label>

<input type="text"
name="phone"
class="form-control"
placeholder="Enter phone number"
required>

</div>



<!-- Food Name -->

<div class="mb-3">

<label class="form-label">

Food Name

</label>

<input type="text"
name="food_name"
class="form-control"
value="<?php echo htmlspecialchars($food_name); ?>"
readonly
required>

</div>



<!-- Quantity -->

<div class="mb-3">

<label class="form-label">

Quantity

</label>

<input type="number"
name="quantity"
class="form-control"
value="1"
min="1"
required>

</div>



<!-- Price -->

<div class="mb-3">

<label class="form-label">

Price

</label>

<input type="text"
name="price"
class="form-control"
value="<?php echo htmlspecialchars($price); ?>"
readonly
required>

</div>



<!-- Payment Method -->

<div class="mb-3">

<label class="form-label">

Payment Method

</label>

<select name="payment"
class="form-control"
required>

<option value="Cash">

Cash On Delivery

</option>

<option value="UPI">

UPI Payment

</option>

</select>

</div>



<!-- Address -->

<div class="mb-3">

<label class="form-label">

Delivery Address

</label>

<textarea name="address"
class="form-control"
rows="3"
placeholder="Enter your address"
required></textarea>

</div>



<!-- Button -->

<div class="text-center">

<button type="submit"
name="order"
class="btn btn-warning btn-lg w-100">

<i class="fas fa-check-circle"></i>

Place Order

</button>

</div>


</form>

</div>

</div>

</div>

</div>

</section>



<?php


/* ================= PLACE ORDER ================= */

if(isset($_POST['order']))
{

    $customer_name = mysqli_real_escape_string(
        $conn,
        $_POST['customer_name']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $food_name = mysqli_real_escape_string(
        $conn,
        $_POST['food_name']
    );


    /* Quantity */

    $quantity = (int)$_POST['quantity'];


    /* Price */

    $price = (float)$_POST['price'];


    /* Total Price */

    $total_price = $price * $quantity;


    $payment = mysqli_real_escape_string(
        $conn,
        $_POST['payment']
    );


    $address = mysqli_real_escape_string(
        $conn,
        $_POST['address']
    );


    /* ================= INSERT ORDER ================= */

    $sql = "INSERT INTO orders
    (
        customer_name,
        phone,
        food_name,
        price,
        quantity,
        total_price,
        payment,
        address
    )

    VALUES
    (
        '$customer_name',
        '$phone',
        '$food_name',
        '$price',
        '$quantity',
        '$total_price',
        '$payment',
        '$address'
    )";


    if(mysqli_query($conn, $sql))
    {

        $order_id = mysqli_insert_id($conn);

        header("Location: bill.php?id=".$order_id);

        exit();

    }
    else
    {

        echo "Order Failed : " . mysqli_error($conn);

    }

}

?>

</body>

</html>