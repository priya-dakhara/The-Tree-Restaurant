<?php
    session_start();
    include('connection.php');
    if(isset($_POST['submit']))
    {
      $uname=$_POST['email'];
      $Password=$_POST['password'];
      $query=mysqli_query($con,"select id,email from register1 where  email='$uname' && password='$Password'");
      $ret=mysqli_fetch_array($query);
      if($ret > 0){
        $_SESSION['a_id']=$ret['id'];
        $_SESSION['login']=$ret['email'];
        header('location: index.php');
      }
      else{
        echo "<script>alert('Invalid Details');</script>";
      }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="\project\php_project\admin_panel\css\homelogin.css">
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <h2>Login</h2>
      <form method="post">
        <label for="">Email</label><br>
        <input type="email" name='email' placeholder="Email" required>
        <label for="">Password</label><br>
        <input type="password" name='password' placeholder="Password" required>
        <input type="submit" name='submit' value='Login' style="background-color: rgb(17, 48, 43); color: #ffff;">
        <p>Don't have an account? <a href="registration.php">Register here</a></p>
      </form>
    </div>
  </div>
</body>
</html>