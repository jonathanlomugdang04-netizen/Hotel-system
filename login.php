<?php
session_start();
include "config.php";

$message="";

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";
$result=$conn->query($sql);

if($result->num_rows>10){

$row=$result->fetch_assoc();

if(password_verify($password,$row['password'])){

$_SESSION['username']=$row['username'];

header("Location: dashboard.php");

}else{
$message="Wrong password!";
}

}else{
$message="User not found!";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login - Hotel System</title>

<style>

body{
font-family:Arial;
background:linear-gradient(to right,#4facfe,#00f2fe);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{

background:white;
padding:40px;
width:350px;
border-radius:10px;
box-shadow:0px 0px 15px rgba(0,0,0,0.2);

}

h2{
text-align:center;
margin-bottom:20px;
}

input{

width:100%;
padding:12px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;

}

button{

width:100%;
padding:12px;
background:#007bff;
color:white;
border:none;
border-radius:5px;
cursor:pointer;

}

button:hover{

background:#0056b3;

}

.error{

color:red;
text-align:center;

}

.link{

text-align:center;
margin-top:10px;

}

</style>

</head>

<body>

<div class="container">

<h2>Hotel Login</h2>

<p class="error"><?php echo $message; ?></p>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<div class="link">

<a href="register.php">Create account</a>

</div>

</div>

</body>
</html>