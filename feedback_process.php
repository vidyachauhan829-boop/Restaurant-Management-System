<?php

include 'db.php';

if(isset($_POST['name']))
{

$name = mysqli_real_escape_string($conn,$_POST['name']);

$email = mysqli_real_escape_string($conn,$_POST['email']);

$emoji_rating = $_POST['emoji_rating'];

$message = mysqli_real_escape_string($conn,$_POST['message']);

$sql="INSERT INTO feedback(name,email,emoji_rating,message)
VALUES('$name','$email','$emoji_rating','$message')";

if(mysqli_query($conn,$sql))
{

echo "<script>

alert('😊 Thank You! Your Feedback Has Been Submitted Successfully.');

window.location='feedback.php';

</script>";

}

else
{

echo "<script>

alert('Something Went Wrong.');

window.location='feedback.php';

</script>";

}

}

?>