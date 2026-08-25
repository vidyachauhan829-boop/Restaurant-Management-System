<?php
include("db.php");

if(isset($_POST['send']))
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages(name,email,message)
            VALUES('$name','$email','$message')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Message Sent Successfully');
        window.location='contact.php';
        </script>";
    }
    else
    {
        echo "Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f8f9fa;
}

.contact-box{
    width:600px;
    margin:60px auto;
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

.btn-send{
    width:100%;
    background:#198754;
    color:white;
}

.btn-send:hover{
    background:#157347;
}

</style>

</head>

<body>

<div class="contact-box">

<h2>Contact Us</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text"
name="name"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email"
name="email"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Message</label>
<textarea
name="message"
class="form-control"
rows="5"
required></textarea>
</div>

<button type="submit"
name="send"
class="btn btn-send">
Send Message
</button>

</form>

</div>

</body>
</html>