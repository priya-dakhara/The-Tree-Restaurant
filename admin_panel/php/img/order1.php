<?php 
  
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

    .details button {
      width: 100%;
      padding: 15px;
      background-color: #2d4f3f;
      color: #000;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .details button:hover {
      background-color: #2d4f3f;
      box-shadow: 0 0 10px #2d4f3f;
    }
    #quantity{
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
        <img src="" alt="Product 1">
        <p>Product 1<br>Price: ₹<br></p>
        <br>
        <p>Payment: COD</p>
      </div>
    </div>

    <!-- Details Section -->
    <div class="details">
      <h2>Basic Details</h2>
        <form action="" method="post">
          <input type="text" id="quantity" name="fname" placeholder="Full Name">
          <br>
          <input type="email" id="quantity" name="email" placeholder="Email">
          <br>
          <input type="number" name="quantity" id="quantity" placeholder="Enter the quantity">
          <input type="text" name="price" id="quantity" placeholder="ToTal">
          <br>
        </form>
      <button>Place Order</button>
    </div>
  </div>
</body>
</html>
