<?php
session_start();
include "config.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM bookings WHERE id='$id'");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['guest_name'];
$email = $_POST['email'];
$room = $_POST['room_type'];
$checkin = $_POST['check_in'];
$checkout = $_POST['check_out'];

$sql = "UPDATE bookings SET
guest_name='$name',
email='$email',
room_type='$room',
check_in='$checkin',
check_out='$checkout'
WHERE id='$id'";

if($conn->query($sql)){
header("Location: admin.php");
}
}
?>

<h2>Edit Reservation</h2>

<form method="POST">

Name:
<input type="text" name="guest_name"
value="<?php echo $row['guest_name']; ?>">

<br><br>

Email:
<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<br><br>

Room:

<select name="room_type">

<option>Standard</option>
<option>Deluxe</option>
<option>Presidential</option>

</select>

<br><br>

Check-in:
<input type="date"
name="check_in"
value="<?php echo $row['check_in']; ?>">

<br><br>

Check-out:
<input type="date"
name="check_out"
value="<?php echo $row['check_out']; ?>">

<br><br>

<button name="update">Update Reservation</button>

</form>