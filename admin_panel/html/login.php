<?php 
session_start();
include('connection.php');

if(isset($_POST['submit']))
  {
    $uname=$_POST['uname'];
    $Password=$_POST['password'];
    $query=mysqli_query($con,"select id,loginid from tbl_login where  loginid='$uname' && password='$Password'");
    $ret=mysqli_fetch_array($query);
    if($ret > 0){
      $_SESSION['aid']=$ret['id'];
      $_SESSION['login']=$ret['loginid'];
     header('location: dash1.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\login.css">
</head>
<body>
    <form class="main" method="post">
        <h1>Admin Login</h1>
        <br>
        <label>User Name</label>
        <br>
        <input type="text" name="uname" placeholder="User Name" class="input1"/>
        <br>
        <label>Password</label>
        <br>
        <input type="password" name="password" placeholder="Your Password" class="input1"/>
        <br>
        <input type="submit" name="submit" value="Login" class="btn">
        <!-- <a href="dash1.html"><input type="submit" value="Login" class="btn"/></a> -->
    </form>
</body>
</html>