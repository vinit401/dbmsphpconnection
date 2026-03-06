<?php

include "db.php";

$id = $_GET['id'];
$query = "select * from practiceformdb where id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
     $name = $_POST['name'];
     $mobile = $_POST['mobile'];
     $password = $_POST['password'];
     $address = $_POST['address'];

     $updatequery = "UPDATE `practiceformdb` SET `name`='$name',`mobile`='$mobile',`password`='$password',`address`='$address' WHERE id='$id'";
     $upt = mysqli_query($conn,$updatequery);

     if($upt){
          echo "DATA UPDATED SUCCESSFULLY";
     }else{
     echo mysqli_error($conn);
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
     <h1>UPDATE THE FORM AND QUERY</h1>
     <form method="post">
          <label>Name:</label><br>
    <input type="text" name="name" placeholder="enter the name" value="<?php echo $row['name'];?>"><br><br>

    <label>Mobile:</label><br>
    <input type="text" name="mobile" placeholder="enter the mobileno" value="<?php echo $row['mobile'];?>"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" placeholder="enter the password" value="<?php echo $row['password'];?>"><br><br>
     
    <label>Address:</label><br>
    <input type="address" name="address" placeholder="enter the address" value="<?php echo $row['address'];?>"><br><br>

    <button type="submit" name="update">UPDATE</button>
     </form>
</body>
</html>