<?php
include("db.php");

// Fetch Feedback
$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Feedback List | Restaurant Admin</title>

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

.btn-delete{
background:#dc3545;
color:white;
}

.btn-delete:hover{
background:#bb2d3b;
color:white;
}

.emoji{
font-size:28px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

<h2>
<i class="fas fa-comments"></i>
Customer Feedback
</h2>

</div>

<div class="card-body">

<div class="top-bar">

<input
type="text"
id="search"
class="form-control search-box"
placeholder="🔍 Search Feedback...">

<a href="admin_dashboard.php" class="btn btn-dashboard">

<i class="fas fa-arrow-left"></i>

Dashboard

</a>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover" id="feedbackTable">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Emoji Rating</th>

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

        // Emoji Display
        $emoji = "😐";

        switch($row['emoji_rating'])
        {
            case "Excellent":
                $emoji = "😍";
                break;

            case "Good":
                $emoji = "😊";
                break;

            case "Average":
                $emoji = "😐";
                break;

            case "Poor":
                $emoji = "😔";
                break;

            case "Bad":
                $emoji = "😡";
                break;

            default:
                $emoji = $row['emoji_rating'];
        }

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<strong>
<?php echo htmlspecialchars($row['name']); ?>
</strong>
</td>

<td>
<?php echo htmlspecialchars($row['email']); ?>
</td>

<td>

<div class="emoji">

<?php echo $emoji; ?>

</div>

<small class="text-muted">

<?php echo htmlspecialchars($row['emoji_rating']); ?>

</small>

</td>

<td style="max-width:250px;">

<?php

if(empty($row['message']))
{
    echo "<span class='text-muted'>No Message</span>";
}
else
{
    echo nl2br(htmlspecialchars($row['message']));
}

?>

</td>

<td>

<?php

echo date("d M Y", strtotime($row['created_at']));

?>

<br>

<small class="text-muted">

<?php

echo date("h:i A", strtotime($row['created_at']));

?>

</small>

</td>

<td>

<a
href="delete_feedback.php?id=<?php echo $row['id']; ?>"
class="btn btn-delete btn-sm"
onclick="return confirm('Delete this feedback?')">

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

<td colspan="7" class="text-center text-danger fw-bold py-4">

<i class="fas fa-comment-slash fa-2x"></i>

<br><br>

No Feedback Found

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

let rows = document.querySelectorAll("#feedbackTable tbody tr");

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