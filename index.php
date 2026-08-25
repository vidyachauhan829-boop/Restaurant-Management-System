<?php
include("db.php");

if(isset($_POST['send']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    $sql="INSERT INTO contact_messages(name,email,message)
          VALUES('$name','$email','$message')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Message Sent Successfully!');
        window.location='index.php#contact';
        </script>";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>VSV Restaurant</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="#">

<div class="logo-box">
👩🏻‍🍳
</div>

<div class="ms-2">

<h3 class="m-0 text-warning fw-bold">
VSV
</h3>

<small class="text-light">
Premium Restaurant
</small>

</div>

</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="#">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#about">About</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="menu.php">Menu</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#gallery">Gallery</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#reviews">Reviews</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#contact">Contact</a>
</li>

<li class="nav-item">
<a class="nav-link nav-btn" href="customer_login.php">
<i class="fas fa-user"></i> Login
</a>
</li>

 <a href="customer_register.php" class="btn btn-warning nav-btn">
    Register
</a>

<li class="nav-item ms-lg-3">

<a href="booking.php"
class="btn btn-warning">

Book Table

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- ================= HERO ================= -->

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6 text-white">

<h5 class="text-warning mb-3">

★★★★★ Best Restaurant In Town

</h5>

<h1 class="display-3 fw-bold">

Fresh Food

<br>

<span class="text-warning">

Great Taste

</span>

</h1>

<p class="lead mt-4">

Enjoy delicious food prepared by professional chefs with premium quality ingredients.

Experience luxury dining, online ordering and table booking.

</p>

<div class="mt-5">

<a href="menu.php"
class="btn btn-warning btn-lg me-3">

<i class="fas fa-utensils"></i>

Order Now

</a>

<a href="booking.php"
class="btn btn-outline-light btn-lg">

<i class="fas fa-calendar-check"></i>

Book Table

</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img
src="https://images.pexels.com/photos/1640777/pexels-photo-1640777.jpeg?auto=compress&cs=tinysrgb&w=700"
class="img-fluid hero-food"
alt="Food">

</div>

</div>

</div>

</section>

<!-- ================= SCROLL BUTTON ================= -->

<div class="text-center py-4">

<a href="#about" class="scroll-btn">

<i class="fas fa-angle-down"></i>

</a>

</div>
<!-- ================= ABOUT ================= -->

<section id="about" class="py-5 bg-light">

<div class="container">

<div class="row align-items-center">

<!-- About Image -->

<div class="col-lg-6 mb-4">

<img src="https://images.pexels.com/photos/262978/pexels-photo-262978.jpeg?auto=compress&cs=tinysrgb&w=900"
class="img-fluid rounded-4 shadow"
alt="Restaurant Interior">

</div>

<!-- About Content -->

<div class="col-lg-6">

<h5 class="text-warning fw-bold">
ABOUT US
</h5>

<h2 class="fw-bold mb-4">
Welcome to <span class="text-warning">VSV Restaurant</span>
</h2>

<p class="text-muted">

At <strong>VSV Restaurant</strong>, we believe that great food creates unforgettable memories.
Our experienced chefs prepare every dish using fresh ingredients, authentic recipes,
and premium quality spices to deliver an exceptional dining experience.

</p>

<p class="text-muted">

Whether you're planning a family dinner, celebrating a special occasion,
or simply craving delicious food, our warm atmosphere and friendly staff
ensure every visit is enjoyable and memorable.

</p>

<div class="row mt-4">

<div class="col-6 mb-3">

<h3 class="text-warning fw-bold">10K+</h3>

<p>Happy Customers</p>

</div>

<div class="col-6 mb-3">

<h3 class="text-warning fw-bold">24+</h3>

<p>Special Dishes</p>

</div>

<div class="col-6">

<h3 class="text-warning fw-bold">15+</h3>

<p>Expert Chefs</p>

</div>

<div class="col-6">

<h3 class="text-warning fw-bold">4.9★</h3>

<p>Customer Rating</p>

</div>

</div>

<a href="menu.php" class="btn btn-warning btn-lg mt-4">

<i class="fas fa-utensils"></i> Explore Menu

</a>

</div>

</div>

</div>

</section>
<!-- ================= CHEF SPECIAL ================= -->

<section class="py-5">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6 mb-4">

<img src="https://images.pexels.com/photos/958545/pexels-photo-958545.jpeg?auto=compress&cs=tinysrgb&w=900"
class="img-fluid rounded-4 shadow"
alt="Chef Special">

</div>

<div class="col-lg-6">

<h5 class="text-warning fw-bold">
CHEF SPECIAL
</h5>

<h2 class="fw-bold mb-3">
Paneer Tikka Special
</h2>

<p class="text-muted">

Our chef's signature Paneer Tikka is prepared using fresh paneer,
special spices and grilled to perfection.

Perfect for lunch and dinner.

</p>

<h3 class="text-warning fw-bold">
₹399
</h3>

<a href="menu.php"
class="btn btn-warning btn-lg mt-3">

Order Now

</a>

</div>

</div>

</div>

</section>

<!-- ================= FOOD GALLERY ================= -->

<section id="gallery" class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-warning fw-bold">
GALLERY
</h5>

<h2 class="fw-bold">
Food Gallery
</h2>

<p class="text-muted">
Take a look at our delicious dishes.
</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">
<img src="https://images.pexels.com/photos/825661/pexels-photo-825661.jpeg?auto=compress&cs=tinysrgb&w=600"
class="gallery-img w-100"
alt="Pizza">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://images.pexels.com/photos/1639557/pexels-photo-1639557.jpeg?auto=compress&cs=tinysrgb&w=600"
class="gallery-img w-100"
alt="Burger">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://images.pexels.com/photos/1437267/pexels-photo-1437267.jpeg?auto=compress&cs=tinysrgb&w=600"
class="gallery-img w-100"
alt="Pasta">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4aP7KqT0hehstkJ98fhTmHZC2kWOFCFCy-XslVljiGA&s=10"
class="gallery-img w-100"
alt="Biryani">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://images.pexels.com/photos/1600711/pexels-photo-1600711.jpeg?auto=compress&cs=tinysrgb&w=600"
class="gallery-img w-100"
alt="Sandwich">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://images.pexels.com/photos/291528/pexels-photo-291528.jpeg?auto=compress&cs=tinysrgb&w=600"
class="gallery-img w-100"
alt="Cake">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSB7CEeZDcp1VNacgEKAOouPmfpbdMoSmQs81XQvX0gDQ&s"
class="gallery-img w-100"
alt="Pav Bhaji">
</div>

<div class="col-lg-3 col-md-6">
<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRiA1EVIXgwmFo7v2RvWbdUCmaV_9yyrUm-1LtZXWK3YAK2I9tItqTJf-Y&s=10"
class="gallery-img w-100"
alt="Rasmalai">
</div>

</div>

</section>

<!-- ================= REVIEWS ================= -->

<section id="reviews" class="py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-warning fw-bold">
CUSTOMER REVIEWS
</h5>

<h2 class="fw-bold">
What Our Customers Say
</h2>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="review-card">

<img src="https://randomuser.me/api/portraits/women/65.jpg"
class="review-img">

<h4 class="mt-3">
Priya Sharma
</h4>

<div class="text-warning fs-5">
★★★★★
</div>

<p class="mt-3">

Amazing food, beautiful ambience and quick service.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="review-card">

<img src="https://randomuser.me/api/portraits/men/45.jpg"
class="review-img">

<h4 class="mt-3">
Rahul Verma
</h4>

<div class="text-warning fs-5">
★★★★★
</div>

<p class="mt-3">

Best restaurant in town. Loved the food quality.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="review-card">

<img src="https://randomuser.me/api/portraits/women/32.jpg"
class="review-img">

<h4 class="mt-3">
Sneha Patel
</h4>

<div class="text-warning fs-5">
★★★★★
</div>

<p class="mt-3">

Premium experience with delicious dishes.

</p>

</div>

</div>

</div>

</div>

</section>

<!-- ================= COUNTER ================= -->

<section class="counter-section">

<div class="container">

<div class="row text-center">

<div class="col-md-3">

<h2>10K+</h2>

<p>Happy Customers</p>

</div>

<div class="col-md-3">

<h2>250+</h2>

<p>Food Items</p>

</div>

<div class="col-md-3">

<h2>15+</h2>

<p>Expert Chefs</p>

</div>

<div class="col-md-3">

<h2>4.9★</h2>

<p>Customer Rating</p>

</div>

</div>

</div>

</section>
<!-- ================= WHY CHOOSE US ================= -->

<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-warning fw-bold">
WHY CHOOSE US
</h5>

<h2 class="fw-bold">
We Provide The Best Experience
</h2>

</div>

<div class="row text-center g-4">

<div class="col-md-3">

<div class="feature-box">

<i class="fas fa-utensils fa-3x text-warning mb-3"></i>

<h4>Fresh Food</h4>

<p>Prepared with fresh and hygienic ingredients.</p>

</div>

</div>

<div class="col-md-3">

<div class="feature-box">

<i class="fas fa-shipping-fast fa-3x text-warning mb-3"></i>

<h4>Fast Delivery</h4>

<p>Quick delivery at your doorstep.</p>

</div>

</div>

<div class="col-md-3">

<div class="feature-box">

<i class="fas fa-user-tie fa-3x text-warning mb-3"></i>

<h4>Expert Chefs</h4>

<p>Professional chefs with years of experience.</p>

</div>

</div>

<div class="col-md-3">

<div class="feature-box">

<i class="fas fa-award fa-3x text-warning mb-3"></i>

<h4>Premium Quality</h4>

<p>Top-quality food and service every time.</p>

</div>

</div>

</div>

</div>

</section>

<!-- ================= CONTACT ================= -->

<section id="contact" class="py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="text-warning fw-bold">
CONTACT US
</h5>

<h2 class="fw-bold">
Get In Touch
</h2>

</div>

<div class="row">

<div class="col-lg-6 mb-4">

<h4 class="mb-4">
Restaurant Information
</h4>

<p>
<i class="fas fa-map-marker-alt text-warning"></i>

123 FC Road, Pune, Maharashtra
</p>

<p>
<i class="fas fa-phone text-warning"></i>

+91 9876543210
</p>

<p>
<i class="fas fa-envelope text-warning"></i>

info@vsvrestaurant.com
</p>

<p>
<i class="fas fa-clock text-warning"></i>

Mon - Sun : 10:00 AM - 11:00 PM
</p>

</div>

<div class="col-lg-6">

<form method="POST">

<div class="mb-3">

<input
type="text"
name="name"
class="form-control"
placeholder="Your Name"
required>

</div>

<div class="mb-3">

<input
type="email"
name="email"
class="form-control"
placeholder="Your Email"
required>

</div>

<div class="mb-3">

<textarea
name="message"
class="form-control"
rows="5"
placeholder="Your Message"
required></textarea>

</div>

<button
type="submit"
name="send"
class="btn btn-warning w-100">

Send Message

</button>

</form>
</div>

</div>

</div>

</section>

<!-- ================= GOOGLE MAP ================= -->

<section>

<iframe
src="https://www.google.com/maps?q=Pune&output=embed"
width="100%"
height="400"
style="border:0;"
allowfullscreen=""
loading="lazy">

</iframe>

</section>

<!-- ================= FOOTER ================= -->

<footer class="bg-dark text-white pt-5 pb-3">

<div class="container">

<div class="row">

<div class="col-lg-4">

<h3 class="text-warning">
🍽️ VSV Restaurant
</h3>

<p>

Experience premium dining with delicious food,
professional chefs and excellent hospitality.

</p>

</div>

<div class="col-lg-4">

<h4>
Quick Links
</h4>

<ul class="list-unstyled">

<li><a href="#" class="text-white text-decoration-none">Home</a></li>

<li><a href="#about" class="text-white text-decoration-none">About</a></li>

<li><a href="#menu" class="text-white text-decoration-none">Menu</a></li>

<li><a href="#gallery" class="text-white text-decoration-none">Gallery</a></li>

<li><a href="#contact" class="text-white text-decoration-none">Contact</a></li>

</ul>

</div>

<div class="col-lg-4">

<h4>
Follow Us
</h4>

<a href="#" class="text-warning fs-3 me-3">
<i class="fab fa-facebook"></i>
</a>

<a href="#" class="text-warning fs-3 me-3">
<i class="fab fa-instagram"></i>
</a>

<a href="#" class="text-warning fs-3 me-3">
<i class="fab fa-twitter"></i>
</a>

<a href="#" class="text-warning fs-3">
<i class="fab fa-youtube"></i>
</a>

</div>

</div>

<hr class="bg-white">

<p class="text-center mb-0">

© 2026 VSV Restaurant | All Rights Reserved.

</p>

</div>

</footer>

<!-- ================= BACK TO TOP ================= -->

<a href="#"
class="btn btn-warning rounded-circle position-fixed"
style="bottom:20px;right:20px;width:55px;height:55px;line-height:40px;z-index:999;">

<i class="fas fa-arrow-up"></i>

</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
