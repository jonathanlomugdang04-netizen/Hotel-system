<<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}

$result = $conn->query("SELECT * FROM booking ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>

<title>Hotel Reservation</title>

<style>

body{
font-family: Arial;
margin:0;
background:#f4f6f9;
}

/* HEADER */

.header{
background:#007bff;
color:white;
padding:20px;
display:flex;
justify-content:space-between;
align-items:center;
}

.header a{
color:white;
text-decoration:none;
margin-left:15px;
font-weight:bold;
}

/* CONTAINER */

.container{
width:90%;
max-width:1000px;
margin:30px auto;
}

/* FORM CARD */

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
margin-bottom:30px;
}

/* FORM INPUTS */

input, select{
width:100%;
padding:12px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

/* BUTTON */

button{
background:#28a745;
color:white;
padding:12px;
border:none;
width:100%;
border-radius:5px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#1e7e34;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
background:white;
}

th{
background:#007bff;
color:white;
padding:12px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f1f1f1;
}

/* ACTION LINKS */

.action a{
text-decoration:none;
margin:5px;
padding:5px 10px;
border-radius:5px;
color:white;
}

.edit{
background:orange;
}

.delete{
background:red;
}

</style>

</head>

<body>


<!-- HEADER -->

<div class="header">

<div>

<h2>Grand Hotel Reservation</h2>

Welcome:

<strong><?php echo $_SESSION['username']; ?></strong>

</div>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="logout.php">Logout</a>

</div>

</div>


<div class="container">


<!-- BOOKING FORM -->

<div class="card">

<h3>Make Reservation</h3>

<form action="book_room.php" method="POST">

<label>Guest Name</label>
<input type="text" name="guest_name" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Room Type</label>

<select name="room_type">

<option>Standard ($100/night)</option>
<option>Deluxe ($200/night)</option>
<option>Presidential ($500/night)</option>

</select>

<label>Check-in Date</label>
<input type="date" name="check_in" required>

<label>Check-out Date</label>
<input type="date" name="check_out" required>

<button type="submit">Confirm Booking</button>

</form>

</div>


<!-- RESERVATION HISTORY -->

<div class="card">

<h3>Reservation History</h3>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Room</th>
<th>Check-in</th>
<th>Check-out</th>
<th>Action</th>

</tr>


<?php
while($row = $result->fetch_assoc()){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['guest_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['room_type']; ?></td>
<td><?php echo $row['check_in']; ?></td>
<td><?php echo $row['check_out']; ?></td>

<td class="action">

<a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<a class="delete" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

</div>


</div>

</body>
</html>