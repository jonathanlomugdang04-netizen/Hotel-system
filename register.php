<?php
include "config.php";

$message="";

if(isset($_POST['register'])){

$username=$_POST['username'];
$email=$_POST['email'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql="INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

if($conn->query($sql)){

$message="Registration successful! You can login now.";

}else{

$message="Error: Email already exists.";

}

}
?>


<!DOCTYPE html>
<html>
<head>

<title>Register - Hotel System</title>

<style>

body{

font-family:Arial;
background:linear-gradient(to right,#43cea2,#185a9d);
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
background:#28a745;
color:white;
border:none;
border-radius:5px;
cursor:pointer;

}

button:hover{

background:#1e7e34;

}

.message{

text-align:center;
color:green;

}

.link{

text-align:center;
margin-top:10px;

}

</style>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

<div class="link">

Already registered?

<a href="login.php">Login here</a>

</div>

</div>

</body>
</html>