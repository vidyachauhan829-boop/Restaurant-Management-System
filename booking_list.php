<?php
include("db.php");

// Fetch all bookings
$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Booking List | Restaurant Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f6f9;
}

.container{
    margin-top:40px;
}

.card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 12px 30px rgba(0,0,0,.12);
}

.card-header{
    background:linear-gradient(135deg,#ff9800,#ff6f00);
    color:white;
    padding:20px;
}

.card-header h2{
    margin:0;
    font-weight:700;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:15px;
}

.search-box{
    width:320px;
    max-width:100%;
}

.table{
    margin-bottom:0;
}

.table thead{
    background:#212529;
    color:#fff;
}

.table th,
.table td{
    text-align:center;
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#fff8e1;
    transition:.3s;
}

.btn-dashboard{
    background:#212529;
    color:white;
}

.btn-dashboard:hover{
    background:#000;
    color:white;
}

.btn-delete{
    background:#dc3545;
    color:white;
}

.btn-delete:hover{
    background:#bb2d3b;
    color:white;
}

</style>

</head>
<body>

<div class="container">

<div class="card">

<div class="card-header">
<h2><i class="fas fa-calendar-check"></i> Booking List</h2>
</div>

<div class="card-body">

<div class="top-bar">

<input
type="text"
id="search"
class="form-control search-box"
placeholder="🔍 Search Customer Name...">

<a href="admin_dashboard.php" class="btn btn-dashboard">
<i class="fas fa-arrow-left"></i> Back to Dashboard
</a>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover" id="bookingTable">

<thead>

<tr>

<th>ID</th>
<th>Customer Name</th>
<th>Phone</th>
<th>Email</th>
<th>Booking Date</th>
<th>Booking Time</th>
<th>Guests</th>
<th>Message</th>
<th>Created At</th>
<th>Action</th>

</tr>

</thead>

<tbody>
    <?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td>
        <strong><?php echo $row['customer_name']; ?></strong>
    </td>

    <td><?php echo $row['phone']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td>
        <?php echo date("d M Y", strtotime($row['booking_date'])); ?>
    </td>

    <td>
        <?php echo date("h:i A", strtotime($row['booking_time'])); ?>
    </td>

    <td>
        <span class="badge bg-primary">
            <?php echo $row['guests']; ?>
        </span>
    </td>

    <td>
        <?php
        if(empty($row['message']))
        {
            echo "<span class='text-muted'>No Message</span>";
        }
        else
        {
            echo htmlspecialchars($row['message']);
        }
        ?>
    </td>

    <td>
        <?php echo date("d M Y h:i A", strtotime($row['created_at'])); ?>
    </td>

    <td>

        <a href="delete_booking.php?id=<?php echo $row['id']; ?>"
           class="btn btn-delete btn-sm"
           onclick="return confirm('Are you sure you want to delete this booking?')">

            <i class="fas fa-trash"></i> Delete

        </a>

    </td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="10" class="text-center text-danger fw-bold py-4">

<i class="fas fa-calendar-times fa-2x mb-2"></i>
<br>
No Booking Found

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

</div>

<script>

// Live Search

document.getElementById("search").addEventListener("keyup", function(){

let value = this.value.toLowerCase();

let rows = document.querySelectorAll("#bookingTable tbody tr");

rows.forEach(function(row){

let text = row.innerText.toLowerCase();

if(text.indexOf(value) > -1)
{
    row.style.display = "";
}
else
{
    row.style.display = "none";
}

});

});

</script>

</body>
</html>