<?php 
  session_start();
    include('connection.php');
    if (strlen($_SESSION['a_id']==0)) {
    header('location: registration.php');
    }else {
      $id = $_SESSION['a_id'];
      $product_id = $_GET['id'];
      $user = mysqli_query($con,"SELECT * FROM register1 WHERE id = $id");
      $row = mysqli_fetch_assoc($user);
      $name = $row['fullname'];
      $menu = mysqli_query($con, "SELECT * FROM addmenu WHERE id = $product_id");
      $rows = mysqli_fetch_assoc($menu);
      $pname=$rows['name'];
      $price1=$rows['price'];
      $final = $price1;
      // $qty=$_POST['qty'];
      // $final = $qty * $price;
      if (isset($_POST['submit'])) {
        $name=$_POST['fname'];
        $qty=$_POST['qty'];
        $price = $qty * $price1;
        $qry = mysqli_query($con, "INSERT INTO orders(`user_id`, `cust_name`, `name`, `total_amount`) VALUES ('$id', '$name', '$pname', '$price')");
        if ($qry) {
          echo '<script>alert("order place successfully");</script>';
          echo "<script>window.location.href='index.php'</script>";
          exit;
        } else {
          echo '<script>alert("Something went wrong. Please try again.");</script>';
          echo '<script>window.location.href="login.php"</script>';
          exit;
        }
      }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Page</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #ffff; /* Black background */
      color: #0000; /* White text */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      display: flex;
      color: #0000;
      background-color: #ffff;
      gap: 30px;
    }

    .order, .details {
      background-color: #ffff; /* Dark section backgrounds */
      padding: 40px;
      border-radius: 8px;
      width: 500px;
      height: 450px;
      box-shadow: 0 0 10px #2d4f3f;
    }

    h2 {
      color: #2d4f3f; /* Green heading */
      margin-bottom: 20px;
      font-size: 40px;
    }

    .product {
      align-items: center;
      background-color: #ffff; /* black inside */
      padding: 30px;
      color: #000;
      border-radius: 5px;
      margin-bottom: 10px;
      border: 1px solid #2d4f3f;
      transition: 0.3s ease;
      height: auto;
      width: 350px;
    }

    .product:hover {
      box-shadow: 0 0 10px #2d4f3f;
    }

    .product img {
      width: 100%;
      height: 150px;
      border-radius: 4px;
      margin-right: 10px;
    }

    .product p {
      font-size: 14px;
      line-height: 1.4;
    }

    .details input{
      width: 100%;
      padding: 10px;
      margin-bottom: 30px;
      /* background-color: #ffff; */
      border: 1px solid #2d4f3f;
      border-radius: 4px;
      color: #0000;
      height: 40px;
    }

    .details textarea {
      resize: none;
    }

    .button {
      width: 100%;
      padding: 15px;
      background-color: #2d4f3f;
      color: #ffff;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .button:hover {
      background-color: #2d4f3f;
      box-shadow: 0 0 10px #2d4f3f;
    }
    #quantity{
      color: #000;
    }
    #qty{
      color: #000;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Order Section -->
    <div class="order">
      <h2>Order Now</h2>
      <div class="product">
        <img src="\project\php_project\admin_panel\pic\<?= htmlspecialchars($rows['image']) ?>" alt="Product 1">
        <p>name: <?= $rows['name']; ?></p>
        <p>Product 1<br>Price: ₹<?= $rows['price']; ?><br></p>
        <!-- <p>TOTAL PRICE:  ₹<?php echo $final?></p><br> -->
        <p>Payment: COD</p>
      </div>
    </div>

    <!-- Details Section -->
    <div class="details">
      <h2>Basic Details</h2>
        <form action="" method="post">
          <input type="text" id="quantity" value='<?= $row['fullname']; ?>' name="fname" placeholder="Full Name">
          <br>
          <input type="email" id="quantity" value='<?= $row['email']; ?>' name="email" placeholder="Email">
          <br>
          <input type="number" name="qty" class="quantity" value='1' min="1" max="10" id="qty" placeholder="Enter the quantity">
          <br>
          <input type='submit' name='submit' value='Place Order' class='button' style='color: white;'>
        </form>
    </div>
  </div>
</body>
</html>
