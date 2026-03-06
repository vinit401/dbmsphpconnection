<?php
include "db.php";
$id = $_GET['id'];
$query = "DELETE FROM `practiceformdb` WHERE id='$id'";
$result = mysqli_query($conn,$query);

if(!$result){
     die("DATA DLETED FAILEDDD...".mysqli_errno($conn));
}else{
     header("Location: showdata.php");
     exit;
}

?>