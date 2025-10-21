

<?php
session_start();

if(isset($_SESSION['username'])){


}
else{

    header('location: login.php');
}



$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitaldb";
$conn = new mysqli($servername, $username, $password, $dbname);



$userName = $_SESSION['username'];
$pass = $_SESSION['password'];
$sql = "select * from owner_info where User_Name='$userName' and Password='$pass'";
$res = mysqli_query($conn, $sql);
$r = mysqli_fetch_assoc($res)

?>





<!DOCTYPE html>
<html>
<style>

</style>
<head>
    <title>Profile</title>
</head>

 <?php include('header2.php')?>



 <?php

    echo "<p><br></p><p><br></p><h1 align='center'>Profile</h1><table align='center' border='3px' style='padding: 15px;'><tr><h1  align = \"center\"><td>Profile Name :</td> <td>".$r["Name"]."</h1></td></tr>";

    echo "<tr><h1  align = \"center\"><td>User Name :</td> <td> ".$r["User_Name"]."</h1>";

    echo "<tr><h1  align = \"center\"><td>Date of Birth :</td> <td> ".$r["Dob"]."</h1>";

    echo "<tr><h1 align = \"center\"><td>Gender :</td> <td> ".$r["Gender"]."</h1>";

    echo "<tr><h1  align = \"center\"><td>Email Address :</td> <td> ".$r["Email"]."</h1></table><p><br></p><p><br></p><p><br></p>";
 
?>


<body>






</body>

<p><br></p>
  <?php include('footer.php')?>

  </html>