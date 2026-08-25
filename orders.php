<?php
include("db.php");

// Fetch all orders
$sql = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f5f5f5;
            font-family:Arial,sans-serif;
        }

        .container{
            margin-top:40px;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,.1);
        }

        h2{
            font-weight:bold;
            color:#ff9800;
        }

        table{
            vertical-align:middle;
        }

        .badge{
            font-size:14px;
        }
    </style>

</head>

<body>

<div class="container">

<div class="card p-4">

<h2 class="text-center mb-4">
🍽 Restaurant Orders
</h2>

<div class="table-responsive">

<table class="table table-bordered table-hover text-center">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Customer</th>
<th>Phone</th>
<th>Food</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0)
{
    while($row=mysqli_fetch_assoc($result))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['food_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total_price']; ?></td>

<td>

<?php

$status=$row['order_status'];

if($status=="Pending")
{
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
elseif($status=="Completed")
{
    echo "<span class='badge bg-success'>Completed</span>";
}
else
{
    echo "<span class='badge bg-danger'>$status</span>";
}

?>

</td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php
    }
}
else
{
?>

<tr>
<td colspan="8">No Orders Found</td>
</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>