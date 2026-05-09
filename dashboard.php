<?php
session_start();

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<style>

body{

font-family:Arial;
background:#f4f6f9;
margin:0;

}

.header{

background:#007bff;
color:white;
padding:20px;
text-align:center;

}

.container{

display:flex;
justify-content:center;
margin-top:50px;

}

.card{

background:white;
width:250px;
margin:20px;
padding:30px;
text-align:center;
border-radius:10px;
box-shadow:0px 5px 15px rgba(0,0,0,0.1);

}

.card a{

text-decoration:none;
color:white;
background:#007bff;
padding:10px 20px;
display:inline-block;
margin-top:15px;
border-radius:5px;

}

.card a:hover{

background:#0056b3;

}

.logout{

position:absolute;
top:20px;
right:20px;

}

.logout a{

color:white;
text-decoration:none;
background:red;
padding:8px 15px;
border-radius:5px;

}

</style>

</head>

<body>

<div class="header">

<h1>Hotel Reservation Dashboard</h1>

Welcome:

<strong><?php echo $_SESSION['username']; ?></strong>

<div class="logout">

<a href="logout.php">Logout</a>

</div>

</div>


<div class="container">


<div class="card">

<h3>Make Reservation</h3>

<p>Book your hotel room easily.</p>

<a href="index.php">Open</a>

</div>


<div class="card">

<h3>View Reservations</h3>

<p>Check reservation history.</p>

<a href="admin.php">Open</a>

</div>


</div>

</body>
</html>