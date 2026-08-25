<?php
include 'db.php';

/* -------------------------
   Dashboard Statistics
--------------------------*/

$total = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM feedback")
);

$avg = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT AVG(emoji_rating) AS avg_rating FROM feedback")
);

$rating1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM feedback WHERE emoji_rating=1"));
$rating2 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM feedback WHERE emoji_rating=2"));
$rating3 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM feedback WHERE emoji_rating=3"));
$rating4 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM feedback WHERE emoji_rating=4"));
$rating5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM feedback WHERE emoji_rating=5"));

$totalReview = $rating1+$rating2+$rating3+$rating4+$rating5;

if($totalReview==0)
{
    $totalReview=1;
}

$happyCustomer = round((($rating4+$rating5)/$totalReview)*100);

if($avg['avg_rating']=="")
{
    $avg['avg_rating']=0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Customer Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

background:#f5f5f5;
font-family:Arial, Helvetica, sans-serif;

}

/*==========================
Feedback Section
==========================*/

.feedback-section{

padding:70px 0;

}

/*==========================
Dashboard Cards
==========================*/

.stats-card{

background:#111;

color:white;

border-radius:20px;

padding:30px;

text-align:center;

box-shadow:0 10px 25px rgba(0,0,0,.2);

transition:.4s;

height:100%;

border-bottom:5px solid #ffc107;

}

.stats-card:hover{

transform:translateY(-8px);

}

.stats-card i{

font-size:45px;

color:#ffc107;

margin-bottom:15px;

}

.stats-card h2{

font-weight:bold;

color:#ffc107;

}

.stats-card h6{

letter-spacing:1px;

}

/*==========================
Feedback Form
==========================*/

.feedback-card{

background:white;

padding:40px;

border-radius:20px;

box-shadow:0 10px 30px rgba(0,0,0,.12);

transition:.3s;

}

.feedback-card:hover{

transform:translateY(-5px);

}

.feedback-card h2{

font-weight:bold;

color:#111;

}

.feedback-card p{

color:#666;

}

/*==========================
Emoji
==========================*/

.emoji-rating{

display:flex;

justify-content:center;

gap:18px;

margin:30px 0;

flex-wrap:wrap;

}

.emoji-rating input{

display:none;

}

.emoji-rating label{

font-size:45px;

cursor:pointer;

transition:.3s;

}

.emoji-rating label:hover{

transform:scale(1.3);

}

.emoji-rating input:checked + label{

transform:scale(1.4);

}

/*==========================
Input
==========================*/

.form-control{

border-radius:12px;

padding:12px;

}

textarea{

resize:none;

}

/*==========================
Button
==========================*/

.btn-warning{

background:#ffc107;

border:none;

font-weight:bold;

padding:13px;

border-radius:30px;

transition:.3s;

}

.btn-warning:hover{

background:black;

color:#ffc107;

}

/*==========================
Recent Card
==========================*/

.recent-card{

background:white;

padding:20px;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

margin-bottom:20px;

transition:.3s;

}

.recent-card:hover{

transform:translateY(-5px);

}

.recent-card h5{

font-weight:bold;

}

/*==========================
Progress
==========================*/

.progress{

height:22px;

border-radius:30px;

margin-bottom:15px;

}

.progress-bar{

font-weight:bold;

}

/*==========================
Responsive
==========================*/

@media(max-width:768px){

.feedback-card{

margin-bottom:30px;

}

.stats-card{

margin-bottom:20px;

}

}

</style>

</head>

<body>

<section class="feedback-section">

<div class="container">
    <?php
if(isset($_GET['success']))
{
?>
<div class="alert alert-success alert-dismissible fade show shadow mb-4">
<strong>🎉 Thank You!</strong>
Your feedback has been submitted successfully.
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
}
?>

<!-- Dashboard -->

<div class="row mb-4">

<div class="col-md-4 mb-3">

<div class="stats-card">

<i class="fas fa-star"></i>

<h2>

<?php echo number_format($avg['avg_rating'],1); ?>

</h2>

<h6>Average Rating</h6>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="stats-card">

<i class="fas fa-users"></i>

<h2>

<?php echo $total['total']; ?>

</h2>

<h6>Total Reviews</h6>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="stats-card">

<i class="fas fa-face-smile"></i>

<h2>

<?php echo $happyCustomer; ?>%

</h2>

<h6>Happy Customers</h6>

</div>

</div>

</div>

<!-- Form & Recent Feedback -->

<div class="row">
    <!-- =========================
     Feedback Form
========================= -->

<div class="col-lg-6">

<div class="feedback-card">

<h2 class="text-center mb-2">
<i class="fas fa-comments text-warning"></i>
Customer Feedback
</h2>

<p class="text-center mb-4">
We value your opinion. Please share your experience with us.
</p>

<!-- Average Rating Box -->

<div class="card border-0 shadow-sm mb-4">

<div class="card-body text-center">

<h6 class="text-muted">

Overall Rating

</h6>

<h2 class="text-warning fw-bold">

⭐ <?php echo number_format($avg['avg_rating'],1); ?>/5

</h2>

<p class="mb-0 text-muted">

Based on

<b>

<?php echo $total['total']; ?>

</b>

Customer Reviews

</p>

</div>

</div>

<form action="feedback_process.php" method="POST">

<div class="mb-3">

<label class="form-label fw-bold">

<i class="fas fa-user text-warning"></i>

Your Name

</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter your name"
required>

</div>

<div class="mb-3">

<label class="form-label fw-bold">

<i class="fas fa-envelope text-warning"></i>

Email Address

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter your email">

</div>

<h5 class="text-center mt-4 mb-3">

How was your experience?

</h5>

<div class="emoji-rating">

<input type="radio" id="e1" name="emoji_rating" value="1" required>
<label for="e1" title="Very Bad">😡</label>

<input type="radio" id="e2" name="emoji_rating" value="2">
<label for="e2" title="Bad">😕</label>

<input type="radio" id="e3" name="emoji_rating" value="3">
<label for="e3" title="Average">😐</label>

<input type="radio" id="e4" name="emoji_rating" value="4">
<label for="e4" title="Good">😊</label>

<input type="radio" id="e5" name="emoji_rating" value="5">
<label for="e5" title="Excellent">🤩</label>

</div>

<div class="text-center mb-4">

<small class="text-muted">

😡 Very Bad &nbsp;&nbsp;
😕 Bad &nbsp;&nbsp;
😐 Average &nbsp;&nbsp;
😊 Good &nbsp;&nbsp;
🤩 Excellent

</small>

</div>

<div class="mb-3">

<label class="form-label fw-bold">

<i class="fas fa-pen text-warning"></i>

Your Feedback

</label>

<textarea
name="message"
rows="5"
class="form-control"
placeholder="Write your feedback here..."
required></textarea>

</div>

<button
type="submit"
class="btn btn-warning w-100">

<i class="fas fa-paper-plane"></i>

Submit Feedback

</button>

</form>

</div>

</div>
<!-- =========================
     Recent Feedback
========================= -->

<div class="col-lg-6">

<!-- Rating Distribution -->

<div class="feedback-card mb-4">

<h3 class="text-center mb-4">

<i class="fas fa-chart-bar text-warning"></i>

Rating Distribution

</h3>

<div class="mb-3">

<div class="d-flex justify-content-between">

<span>🤩 Excellent</span>

<b><?php echo $rating5; ?></b>

</div>

<div class="progress">

<div class="progress-bar bg-success"

style="width:<?php echo ($rating5/$totalReview)*100;?>%">

</div>

</div>

</div>

<div class="mb-3">

<div class="d-flex justify-content-between">

<span>😊 Good</span>

<b><?php echo $rating4; ?></b>

</div>

<div class="progress">

<div class="progress-bar bg-info"

style="width:<?php echo ($rating4/$totalReview)*100;?>%">

</div>

</div>

</div>

<div class="mb-3">

<div class="d-flex justify-content-between">

<span>😐 Average</span>

<b><?php echo $rating3; ?></b>

</div>

<div class="progress">

<div class="progress-bar bg-secondary"

style="width:<?php echo ($rating3/$totalReview)*100;?>%">

</div>

</div>

</div>

<div class="mb-3">

<div class="d-flex justify-content-between">

<span>😕 Bad</span>

<b><?php echo $rating2; ?></b>

</div>

<div class="progress">

<div class="progress-bar bg-warning"

style="width:<?php echo ($rating2/$totalReview)*100;?>%">

</div>

</div>

</div>

<div>

<div class="d-flex justify-content-between">

<span>😡 Very Bad</span>

<b><?php echo $rating1; ?></b>

</div>

<div class="progress">

<div class="progress-bar bg-danger"

style="width:<?php echo ($rating1/$totalReview)*100;?>%">

</div>

</div>

</div>

</div>

<!-- Recent Feedback -->

<h3 class="mb-4">

<i class="fas fa-clock text-warning"></i>
<div class="feedback-card mb-4">

<h3 class="text-center mb-4">
<i class="fas fa-chart-pie text-warning"></i>
Feedback Statistics
</h3>

<div class="row text-center">

<div class="col-6 mb-3">

<div class="border rounded-4 p-3">

<h2 class="text-warning">
<?php echo $rating5; ?>
</h2>

<p class="mb-0">
🤩 Excellent
</p>

</div>

</div>

<div class="col-6 mb-3">

<div class="border rounded-4 p-3">

<h2 class="text-info">
<?php echo $rating4; ?>
</h2>

<p class="mb-0">
😊 Good
</p>

</div>

</div>

<div class="col-6">

<div class="border rounded-4 p-3">

<h2 class="text-secondary">
<?php echo $rating3; ?>
</h2>

<p class="mb-0">
😐 Average
</p>

</div>

</div>

<div class="col-6">

<div class="border rounded-4 p-3">

<h2 class="text-danger">
<?php echo $rating1+$rating2; ?>
</h2>

<p class="mb-0">
😕 Poor
</p>

</div>

</div>

</div>

</div>

Recent Feedback

</h3>

<?php

$sql="SELECT * FROM feedback ORDER BY id DESC LIMIT 5";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{

while($row=mysqli_fetch_assoc($result))
{

$emoji="😊";

if($row['emoji_rating']==1) $emoji="😡";
if($row['emoji_rating']==2) $emoji="😕";
if($row['emoji_rating']==3) $emoji="😐";
if($row['emoji_rating']==4) $emoji="😊";
if($row['emoji_rating']==5) $emoji="🤩";

?>

<div class="recent-card border-start border-5 border-warning">

<div class="d-flex justify-content-between align-items-center">

<h5>

<i class="fas fa-user-circle text-warning"></i>

<?php echo htmlspecialchars($row['name']); ?>

</h5>

<h2>

<?php echo $emoji; ?>

</h2>

</div>

<p class="mt-3">

<?php echo nl2br(htmlspecialchars($row['message'])); ?>

</p>

<hr>

<div class="d-flex justify-content-between">

<small class="text-muted">

<i class="fas fa-calendar"></i>

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</small>

<small class="text-muted">

<i class="fas fa-clock"></i>

<?php echo date("h:i A",strtotime($row['created_at'])); ?>

</small>

</div>

</div>

<?php

}

}
else
{

?>

<div class="alert alert-warning text-center">

<h5>

😊

</h5>

No Feedback Available Yet.

</div>

<?php

}

?>

</div>

<!-- End Right Side -->

</div>

</div>

</section>