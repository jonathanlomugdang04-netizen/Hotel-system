<?php
session_start();
include "config.php";

$id = $_GET['id'];

$sql = "DELETE FROM bookings WHERE id='$id'";

if($conn->query($sql)){
header("Location: admin.php");
}
else{
echo "Delete failed";
}
?>