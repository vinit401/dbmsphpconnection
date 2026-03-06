<?php
include "db.php";
$query = "select * from practiceformdb";
$result = mysqli_query($conn,$query);



?>

<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
</head>
<body>
     <h1>SHOW DATA</h1>
     <table border="1" cellpadding="10">
          <tr>
               <th>ID</th>
               <th>NAME</th>
               <th>MOBILE</th>
               <th>PASSWORD</th>
               <th>ADDRESS</th>
               <th>EDIT</th>
          </tr>
          <?php
          while($row = mysqli_fetch_assoc($result)){
          ?>

            <tr>
               <td><?php echo $row['id'];?></td>
               <td><?php echo $row['name'];?></td>
               <td><?php echo $row['mobile'];?></td>
               <td><?php echo $row['password'];?></td>
               <td><?php echo $row['address'];?></td>
               <td>
                    <a href="update.php?id=<?php echo $row['id'];?>">UPDATE</a><br><br>
                    <a href="delete.php?id=<?php echo $row['id'];?>">DELETE</a>

               </td>
          </tr>
          <?php

          }
          ?>

        

     </table>
</body>
</html>


