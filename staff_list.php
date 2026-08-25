<?php
include("db.php");

$sql = "SELECT * FROM staff ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Staff List | Restaurant Admin</title>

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
box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.card-header{
background:linear-gradient(135deg,#ff9800,#ff6f00);
color:white;
padding:20px;
}

.card-header h2{
margin:0;
font-weight:bold;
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

.table thead{
background:#212529;
color:white;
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
background:black;
color:white;
}

.btn-edit{
background:#0d6efd;
color:white;
}

.btn-edit:hover{
background:#0b5ed7;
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

<h2>
<i class="fas fa-users"></i>
Staff List
</h2>

</div>

<div class="card-body">

<div class="top-bar">

<input
type="text"
id="search"
class="form-control search-box"
placeholder="🔍 Search Staff...">

<a href="admin_dashboard.php" class="btn btn-dashboard">

<i class="fas fa-arrow-left"></i>

Dashboard

</a>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover" id="staffTable">

<thead>

<tr>

<th>ID</th>
<th>Full Name</th>
<th>Gender</th>
<th>Phone</th>
<th>Email</th>
<th>Designation</th>
<th>Salary</th>
<th>Joining Date</th>
<th>Username</th>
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
    <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
</td>

<td><?php echo htmlspecialchars($row['gender']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td>
    <span class="badge bg-primary">
        <?php echo htmlspecialchars($row['designation']); ?>
    </span>
</td>

<td>
    ₹<?php echo number_format($row['salary'],2); ?>
</td>

<td>
    <?php echo date("d M Y", strtotime($row['joining_date'])); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['username']); ?>
</td>

<td>

<a href="edit_staff.php?id=<?php echo $row['id']; ?>"
class="btn btn-edit btn-sm mb-1">

<i class="fas fa-edit"></i>
Edit

</a>

<br>

<a href="delete_staff.php?id=<?php echo $row['id']; ?>"
class="btn btn-delete btn-sm"
onclick="return confirm('Are you sure you want to delete this staff member?')">

<i class="fas fa-trash"></i>
Delete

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

<i class="fas fa-users-slash fa-2x"></i>

<br><br>

No Staff Found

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

    let rows = document.querySelectorAll("#staffTable tbody tr");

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