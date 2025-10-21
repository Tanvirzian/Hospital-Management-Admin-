<?php
session_start();

if (isset ($_SESSION['username'])) {


} else {

  header('location: login.php');
}




$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitaldb";
$conn = new mysqli($servername, $username, $password, $dbname);







?>

<?php

// define variables and set to empty values

$emailErr = $email = "";


$check = 0;


if ($_SERVER["REQUEST_METHOD"] == "POST") {



  //email validation//email validation//email validation

  if (empty ($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $check++;
  }



  //form changing 
  if ($check == 1) {


    $email = $_REQUEST['email'];
    
    $sql="DELETE  FROM doctor_info WHERE Email ='$email'";


    $result = mysqli_query($conn,$sql);



    if(mysqli_affected_rows($conn) > 0){
      header('location:deleteDone.php');
    }else
    {
      $emailErr = "Invalid  email";
    }

  

    mysqli_close($conn);




  } else
    $emailErr = "Please Enter a Valid  email";
}



?>

















<!DOCTYPE html>
<html>

<?php include ('header2.php') ?>

<style>
  .error {
    color: #FF0000;
  }
</style>

<body>
  <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <fieldset>
      <legend>
        <h1>Delete Doctor</h1>
      </legend>
      <span class="error">(*) must need to fill </span><br>

      <fieldset>
        <legend>
          <h1>Delete By Using Email</h1>
        </legend>

        <b> EMAIL :
          <input type="text" name="email"><br><br>
          <span class="error">*
            <?php echo $emailErr; ?>
          </span>
          <br><br>
          <input type="submit" value="Delete">&nbsp;&nbsp;

          </p>

      </fieldset>



  </form>





</body>


<?php include ('footer.php') ?>

</html>