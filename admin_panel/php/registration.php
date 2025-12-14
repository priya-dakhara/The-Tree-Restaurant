<?php
    include('connection.php');
    if (isset($_POST['submit'])) {
      $name = $_POST['fname'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];
      $pass = $_POST['password'];
      $query = mysqli_query($con, "INSERT INTO  register1(`fullname`,`email`,`phone`,`password`) VALUES('$name','$email', '$phone', '$pass')");
      // $qry = mysqli_query($con, "UPDATE register1 SET fullname = '$name',phone = '$phone',password = '$pass' WHERE email = '$email'");
      //$ret=mysqli_fetch_assoc($query);
      if($query){
        $_SESSION['a_id']=$query['id'];
        $_SESSION['login']=$query['email'];
        header('location: index.php');
      }
      else{
        echo "<script>alert('Invalid Details'); </script>";
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Now</title>
  <link rel="stylesheet" href="\project\php_project\admin_panel\css\register.css">
</head>
<body>

  <div class="form-container">
    <h2>Register Now</h2>
    <form method="post">
      <label>Name</label>
      <input type="text" name='fname' placeholder="Name" required><br>
<br>
      <label>Email</label>
      <input type="email" name='email' placeholder="Email" required><br>
<br>
      <label>Phone</label>
      <input type="tel" name='phone' placeholder="Phone" required><br>
<br>
      <label>Password</label>
      <input type="password" name='password' placeholder="Password" required><br>
<br>
      <!-- <label>Confirm-Password</label>
      <input type="password" name='conform' placeholder="Confirm-Password" required><br><br> -->

      <input class="btn" name='submit' type="submit" value='Register'>
      <p>Already have an account? <a href="login1.php">Login now</a></p>
    </form>
  </div>

</body>
</html>
