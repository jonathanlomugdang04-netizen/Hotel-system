<?php
session_start();
echo "<h3>Reservation Successful!</h3>";
echo "<a href='dashboard.php'>Return to Dashboard</a>";
if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}
?>