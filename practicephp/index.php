<?php
include "db.php";
if(isset($_POST['submit'])){
     $name = $_POST['name'];
     $mobile = $_POST['mobile'];
     $password = $_POST['password'];
     $address = $_POST['address'];
     $query = "INSERT INTO `practiceformdb`(`name`, `mobile`, `password`, `address`) VALUES ('$name','$mobile','$password','$address')";
     $result = mysqli_query($conn,$query);

     if($result){
          echo "DATA INSERTED INTO DATABASE";
     }else{
          echo "DATA NOT INSERTED INTO DATABASE";
     }
}


?>




<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
</head>
<body>
     <form  method="POST">
    
    <label>Name:</label><br>
    <input type="text" name="name" placeholder="enter the name"><br><br>

    <label>Mobile:</label><br>
    <input type="text" name="mobile" placeholder="enter the mobileno"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" placeholder="enter the password"><br><br>
     
    <label>Address:</label><br>
    <input type="address" name="address" placeholder="enter the address"><br><br>

    <button type="submit" name="submit">Submit</button>

</form>
</body>
</html>