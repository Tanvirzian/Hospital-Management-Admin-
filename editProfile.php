<?php
session_start();

if (isset($_SESSION['username'])) {


} else {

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

<?php include('header2.php') ?>



<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $name = $_REQUEST['name'];
  $email = $_REQUEST['email'];
  $username = $_REQUEST['username'];
  $password = $_REQUEST['password'];




  $sql = "UPDATE owner_info SET Name = '$name',  Email = '$email', Password = '$password' where User_Name = '$username'";


  if ($conn->query($sql) === TRUE) {
    
    $_SESSION['username'] = $_REQUEST['username'];
    $_SESSION['password'] = $_REQUEST['password'];

    header('location:editDone.php');
  } else {
    echo "Error: ";
  }



}


?>


<body>

  <center>
    <fieldset align="center">
      <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <br><br>
        <h1 align='center' style='color: #5D006F;'>Edit Profile Information<br><br></h1>

        <h2 class="error" align="center">Profile Name : <input type='text' name='name' value="<?php echo $r["Name"] ?>"
            required></h2>


        <h2 class="error" align="center">Email Address :<input type='email' name='email'
            value="<?php echo $r["Email"] ?>" required></h2>


        <h2 class="error" align="center">User Name : <input type='text' name='username'
            value="<?php echo $r["User_Name"] ?>" readonly></h2>

        <h2 class="error" align="center">Password : <input type='text' name='password'
            value="<?php echo $r["Password"] ?>" required></h2>

        <h2 class="error" align="center">Date of Birth :
          <?php echo $r["Dob"]; ?>
        </h2>

        <h2 class="error" align="center">Gender :
          <?php echo $r["Gender"]; ?>
        </h2>

        <h2 class="error" align="center"><input type='submit' value='Update'></h2>
      </form>
    </fieldset>
  </center>
</body>



<?php include('footer.php') ?>


</html>