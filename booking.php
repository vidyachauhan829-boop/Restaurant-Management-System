<?php

include 'db.php';

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Table | VSV Restaurant</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="style.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>


<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">


<div class="container">


<a class="navbar-brand d-flex align-items-center"
href="index.php">


<div class="logo-box">
🍽️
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



<!-- BOOKING FORM -->


<section class="py-5 mt-5">


<div class="container">


<div class="row justify-content-center">


<div class="col-lg-7">


<div class="card shadow rounded-4 p-4">


<h2 class="text-center mb-4">

<i class="fas fa-calendar-check text-warning"></i>

Book Your Table

</h2>



<form method="POST">



<div class="mb-3">

<label>
Customer Name
</label>


<input type="text"
name="customer_name"
class="form-control"
placeholder="Enter your name"
required>

</div>



<div class="mb-3">

<label>
Phone Number
</label>


<input type="text"
name="phone"
class="form-control"
placeholder="Enter phone number"
required>

</div>
<!-- Email -->

<div class="mb-3">

<label>
Email Address
</label>


<input type="email"
name="email"
class="form-control"
placeholder="Enter your email">


</div>



<!-- Booking Date -->

<div class="mb-3">

<label>
Booking Date
</label>


<input type="date"
name="booking_date"
class="form-control"
required>


</div>



<!-- Booking Time -->

<div class="mb-3">

<label>
Booking Time
</label>


<input type="time"
name="booking_time"
class="form-control"
required>


</div>



<!-- Guests -->

<div class="mb-3">

<label>
Number of Guests
</label>


<select name="guests"
class="form-control"
required>


<option value="">
Select Guests
</option>


<option value="1">
1 Person
</option>


<option value="2">
2 Persons
</option>


<option value="3">
3 Persons
</option>


<option value="4">
4 Persons
</option>


<option value="5">
5+ Persons
</option>


</select>


</div>



<!-- Message -->

<div class="mb-3">

<label>
Special Request
</label>


<textarea name="message"
class="form-control"
rows="4"
placeholder="Any special request?"></textarea>


</div>



<!-- Button -->

<div class="text-center">


<button type="submit"
name="book"
class="btn btn-warning btn-lg w-100">


<i class="fas fa-calendar-check"></i>

Book Table


</button>


</div>



</form>


</div>


</div>


</div>


</section>
<?php

include 'db.php';


if(isset($_POST['book']))
{

    $customer_name = $_POST['customer_name'];

    $phone = $_POST['phone'];

    $email = $_POST['email'];

    $booking_date = $_POST['booking_date'];

    $booking_time = $_POST['booking_time'];

    $guests = $_POST['guests'];

    $message = $_POST['message'];



    $sql = "INSERT INTO bookings
    (
    customer_name,
    phone,
    email,
    booking_date,
    booking_time,
    guests,
    message
    )

    VALUES

    (
    '$customer_name',
    '$phone',
    '$email',
    '$booking_date',
    '$booking_time',
    '$guests',
    '$message'
    )";



    if(mysqli_query($conn,$sql))
    {

        echo "

        <script>

        alert('🎉 Table Booked Successfully!');

        window.location='index.php';

        </script>

        ";

    }

    else
    {

        echo "Booking Failed : ".mysqli_error($conn);

    }


}


?>