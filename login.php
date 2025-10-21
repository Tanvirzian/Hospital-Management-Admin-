<?php
session_start();

if (isset ($_POST["submit"])) {

  $_SESSION['username'] = $_REQUEST['username'];
  $_SESSION['password'] = $_REQUEST['password'];

}




$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitaldb";
$conn = new mysqli($servername, $username, $password, $dbname);



?>


<!DOCTYPE html>
<html>
<style>
  .error {
    color: #FF0000;
  }
</style>

<head>
  <title>Login</title>
</head>

<?php include ('header.php'); ?>

<?php
$username = $password = "";
$usernameErr = $passwordErr = "";
$check = $flag = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  //username validation
  if (empty ($_POST["username"])) {
    $usernameErr = "Name is required";
  } else {
    $check++;
  }




  //password validation
  if (empty ($_POST["password"])) {
    $passwordErr = "Password is required";
  } else {

    $check++;
  }

  if ($check == 2) {

    $_SESSION['username'] = $_REQUEST['username'];
    $_SESSION['password'] = $_REQUEST['password'];



    $userName = $_REQUEST['username'];
    $pass = $_REQUEST['password'];
    $sql = "select * from owner_info where User_Name='$userName' and Password='$pass'";
    $res = mysqli_query($conn, $sql);


    if ($res->num_rows > 0) {
      while ($r = mysqli_fetch_assoc($res)) {

          $_SESSION['username'] = $_REQUEST['username'];
          $_SESSION['password'] = $_REQUEST['password'];


          if (!empty($_POST["remember"])) {
              setcookie("username", $_POST["username"], time() + 1000);
              setcookie("password", $_POST["password"], time() + 1000);
              echo "<h1>Cookies Set Successfuly</h1>";
          } else {
              setcookie("username", "");
              setcookie("password", "");
              echo "<h1>Cookies Not Set</h1>";
          }

          header('location:homepage2.php');

      }
  } 
  else {
      echo '<h2 align="center" style="color: red;" >Error Username or Password and login fail </h2>';
  }

  }



}



?>


<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
  <fieldset>
    <legend>
      <h1>Login</h1>
    </legend>

    <fieldset>
      <legend>
        <h2>User Name</h2>
      </legend>
      <input type="text" name="username"
        value="<?php if (isset ($_COOKIE["username"])) {
          echo $_COOKIE["username"];
        } ?>"><br><br>
      <span class="error">*
        <?php echo $usernameErr; ?>
      </span><br><br>
    </fieldset>

    <fieldset>
      <legend>
        <h2>Password</h2>
      </legend>
      <input type="text" name="password"
        value="<?php if (isset ($_COOKIE["password"])) {
          echo $_COOKIE["password"];
        } ?>"><br><br>
      <span class="error">*
        <?php echo $passwordErr; ?>
      </span><br><br>
    </fieldset>
    <input type="checkbox" id="remember" name="remember" value="remember">
    <label for="remember"> Remember me</label><br><br><br>

    <input type="submit" value="submit">&nbsp;&nbsp;


  </fieldset>
</form>




<body>



</body>

<?php include ('footer.php') ?>





</html>