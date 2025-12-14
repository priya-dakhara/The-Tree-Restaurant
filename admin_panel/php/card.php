<?php
    session_start();
    include('connection.php');
    $qry = mysqli_query($con, "SELECT * FROM addmenu");
    // if (isset($_SESSION['a_id'])) {
    //   header("location: ")
    // }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Food Cards</title>
<link rel="stylesheet" href="\project\php_project\admin_panel\css\style.css">
<link rel="stylesheet" href="\project\php_project\admin_panel\css\cardstyle.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .disabled{
      pointer-events: none;
      color: white;
      background-color: red;
      text-decoration: none;
      cursor: not-allowed;
      display: inline-block;
      margin-top: 10px;
      padding: 8px 15px;
      font-weight: bold;
      border-radius: 5px;
    }
  </style>
</head>
<body>
   <!-- header -->
    <nav>
        <div class="nav">
            <div class="hour">
               <div class="h"> <i class="fa-solid fa-clock"></i> OPENING HOURS: </div>
                <div class="hr"> 08:00 AM - 09:00 PM</div>
            </div>
            <div class="social">
                <div class="i"><i class="fa-brands fa-facebook-f"></i></div>
                <div class="i"><i class="fa-brands fa-twitter"></i></div>
                <div class="i"><i class="fa-brands fa-instagram">  </i></div>
                <div class="i"><i class="fa-brands fa-youtube">  </i></div>
            </div>
            <div class="time">
                <div class="loc"><i class="fa-solid fa-location-dot"></i>  LOCATION: </div>
                <div class="add">  55 MAIN STREET, SURAT</div>
            </div>
        </div>
        <div class="navigation">
            <div class="logo">
                <img src="\project\php_project\admin_panel\css\3.png" height="80px" width="80px" alt="">
            </div>
            <ul class="mainMenu">
                <li><a href="index.php">HOME 
                <!-- <ul class="subMenu">
                    <li><a href="#">coffee house</a></li>
                    <li><a href="#">restaurant</a></li>
                </ul> -->
                 </a></li>
                   
                <!-- <li><a href="#">ABOUT </a></li> -->
                <li><a href="#"><a href="card.php">MENU</a>
                    <!-- <ul class="subMenu">
                        <li><a href="#"> menu coffee </a></li>
                        <li><a href="#"> menu restaurant</a></li>
                    </ul> -->
                </a></li>
                <li><a href="reservation.php">RESERVATION 
                    <!-- <i class="fa-solid fa-angle-down"></i> -->
                    <!-- <ul class="subMenu">
                        <li><a href="#">service </a></li>
                        <li><a href="#">reservation</a></li>
                        <li><a href="#">history</a></li>
                        <li><a href="#">our chefs</a></li>
                        <li><a href="#">gallery</a></li>
                        <li><a href="#">faq</a></li>
                    </ul> -->
                </a></li>
                <!-- <li><a href="#">BLOG -->
                    <!-- <ul class="subMenu">
                        <li><a href="#">blog  grid </a></li>
                        <li><a href="#">blog  standard</a></li>
                        <li><a href="#">blog  single</a></li>
                    </ul></a></li> -->
                <li><a href="login1.php">LOGIN</a></li>
            </ul>
            <!-- <a href="cart.php">
              <div class="cart">
                <i class="fa-solid fa-cart-shopping fa-xl" style="color: #f9fafa; margin-right: 10px;"></i>
                <h4>counter</h4>
              </div>
            </a> -->
            <a href="profile.php">
              <div class="cart">
                <i class="fa-solid fa-circle-user fa-xl" style="color: #f5f7f9; margin-right: 10px;"></i>
                <h4>profile</h4>
              </div>
            </a>
            <a href="reservation.php">
              <div class="button">
                BOOK A TABLE
            </div>
            </a>
        </div>
    </nav>





    <!-- cards -->

  <div class="card-container">
  <?php while($row = mysqli_fetch_assoc($qry)):?>
      <div class="card">
        <img src="\project\php_project\admin_panel\pic\<?= htmlspecialchars($row['image']) ?>" height="80px" width="100%" alt="Cappuccino">
        <h3><?= $row['name']; ?></h3>
        <h4><?= htmlspecialchars($row['discri']) ?></h4>
        <div>
          <!-- <span class="old-price">900 Rs.</span> -->
          <span class="price"><?= $row['price']; ?> RS.</span>
        </div>
        <h4><?= htmlspecialchars($row['satus']) ?></h4>
        <h4><?= $row['category']; ?></h4>
          <?php if ($row['satus'] == 'avaliable') { ?>
              <a href="order1.php?id=<?= $row['id']; ?>" class="add-btn">Order Now</a> 
          <?php } else {?>
              <a class='disabled'>Unavaliable</a>
            <?php } ?>
      </div>
    <?php endwhile; ?>
<!-- for second row of card -->
  </div>


    <!-- <div class="card-container">
    <div class="card">
      <img src="img\m1.jpg" alt="Cappuccino">
      <h3>Cappuccino</h3>
      <div>
        <span class="old-price">$1.99</span>
        <span class="price">$1.50</span>
      </div>
      <a href="#" class="add-btn">Add to Cart</a>
    </div>

    <div class="card">
      <img src="img\m1.jpg" alt="Grilled Chicken">
      <h3>Grilled Chicken</h3>
      <div>
        <span class="price">$7.50</span>
      </div>
      <a href="#" class="add-btn">Add to Cart</a>
    </div>

    <div class="card">
      <img src="img\m1.jpg" alt="Italian Burger">
      <h3>Italian Burger</h3>
      <div>
        <span class="price">$5.99</span>
      </div>
      <a href="#" class="add-btn">Add to Cart</a>
    </div>

     <div class="card">
      <img src="img\m1.jpg" alt="Grilled Chicken">
      <h3>Grilled Chicken</h3>
      <div>
        <span class="price">$7.50</span>
      </div>
      <a href="#" class="add-btn">Add to Cart</a>
    </div>

    
  </div> -->



  <!-- footer -->

<footer class="footer">
  <div class="footer-container">
    <div>
      <h1><img src="\project\php_project\admin_panel\css\3.png" alt="" style="width: 70px; height: 70px; color: #0000;"> THE TREE</h1>
      <br>
      <p>The tree offers an elegant dining experience with a curated menu of seasonal dishes crafted from the finest ingredients.</p>
      
    </div>

    <div>
      <h1>Working Hours</h1>
      <br>
      <p><b>Sunday - Thursday</b><br>08:00 am - 09:00 pm</p>
      <br>
      <p><b>Only Friday</b><br>03:00 pm - 09:00 pm</p>
      <br>
      <p><b>Saturday</b><br>Closed</p>
    </div>

    <div>
      <h1>Contact Us</h1>
      <br>
      <p><b>Location:</b> 55 Main Street, surat</p>
      <br>
      <p><b>Email:</b> thetree@gmail.com</p>
      <br>
      <p><b>Phone:</b> +012 (345) 678 99</p>
    </div>

    <div>
      <h1>Follow Instagram</h1>
      <br>
      <div class="insta">
        <img src="img1.jpeg">
        <img src="img2.jpg">
        <img src="img3.jpeg">
    
        <img src="img4.jpeg">
    
        <img src="img1.jpeg">
       
        <img src="img2.jpg">
      </div>
    </div>
  </div>
  <hr>
  <h2 class="copy">Copyright © 2025 The tree. All Rights Reserved.</h2>
</footer>


</body>
</html>