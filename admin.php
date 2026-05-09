<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}

$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Panel - Reservations</title>

<style>

body{
font-family:Arial;
margin:0;
background:#f4f6f9;
}

/* HEADER */

.header{
background:#343a40;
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
width:95%;
max-width:1100px;
margin:30px auto;
}

/* CARD */

.card{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
}

th{
background:#343a40;
color:white;
padding:12px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

tr:hover{
background:#f1f1f1;
}

/* BUTTONS */

.action a{
text-decoration:none;
padding:6px 12px;
margin:3px;
border-radius:5px;
color:white;
font-size:14px;
}

.edit{
background:#ffc107;
color:black;
}

.delete{
background:#dc3545;
}

/* TITLE */

.title{
margin-bottom:20px;
}

</style>

</head>

<body>


<!-- HEADER -->

<div class="header">

<div>

<h2>Admin Panel - Reservations</h2>

Welcome:

<strong><?php echo $_SESSION['username']; ?></strong>

</div>

<div>

<a href="dashboard.php">Dashboard</a>

<a href="index.php">Reservation Page</a>

<a href="logout.php">Logout</a>

</div>

</div>


<!-- CONTENT -->

<div class="container">

<div class="card">

<h3 class="title">All Reservation Records</h3>

<table>

<tr>

<th>ID</th>
<th>Guest Name</th>
<th>Email</th>
<th>Room Type</th>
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

<a class="edit"
href="edit.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this reservation?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>


</body>
</html>