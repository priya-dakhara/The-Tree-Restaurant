<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\style.css">
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\extra.css">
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
                <li><a href="#">HOME 
                 </a></li>
                   
                <!-- <li><a href="#">ABOUT </a></li> -->
                <li><a href="#"><a href="card.php">MENU</a>
                </a></li>
                <li><a href="reservation.php">RESERVATION 
                </a></li>
                <!-- <li><a href="#">BLOG -->
                <li><a href="login1.php">LOGIN</a></li>
            </ul>
            <!-- <a href="#">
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
            <a href="logout1.php"><button name='logout' value="Log-out" class="logout">Log-Out</button></a>
            <a href="reservation.php">
              <div class="button">
                BOOK A TABLE
            </div>
            </a>
        </div>
    </nav>


    <!-- slider -->

    <section class="center">
  <div class="content">
    <p>Welcome to the Tree</p>
    <h1>The Tree <br>Coffee House</h1>
    <div class="btn">
      <a href="#" class="explore">EXPLORE MORE</a>
      <a href="#" class="delivery">GET DELIVERY →</a>
    </div>
  </div>
</section>


<!-- about divisionnnnnnnnnnnnn -->

<section class="about">
    <br>
  <div class="about-text">
    <span>ABOUT US</span>
    <br>
    <h2>Organic & Fresh Coffee<br>Provider Center</h2>
    <br>
    <p>
      Sed ut perspiciatis unde omnis iste natus error voluptate accusantium <br>
      doloremque laudantium, totam rem aperiam eaque ipsa quae ab illo inventore <br>
      veritatis et quasi architecto beatae vitae dicta sunt explicabo. <br>
    </p>
    <div class="quote">
      <img src="\project\php_project\admin_panel\php\img\quote_img.png" alt="">
      <p><em>Quis autem vel eum iure reprehenderit in ealuptate velit esse molestiae</em></p>
       <br>
    </div>
  </div>

  <div class="about-image">
    <img src="\project\php_project\admin_panel\php\img\coffe.png" alt="">
  </div>
</section>

  <section class="team">
      <h5 class="subtitle">EXPERIENCE TEAM MEMBER</h5>
      <h2>Meet Our Professional Chefs</h2>
      <div class="team-container">
      <!-- Row 1 -->
      <div class="team-member">
        <img src="\project\php_project\admin_panel\pic\register\team1.jpg" alt="Anthony J. Bowman">
        <h3>Aarav Mehta</h3>
        <p>Senior Chefs</p>
      </div>
      <div class="team-member">
        <img src="\project\php_project\admin_panel\pic\register\team2.jpg" alt="Kenny V. Gonzalez">
        <h3>Ishaan Kapoor</h3>
        <p>Senior Chefs</p>
      </div>
      <div class="team-member">
        <img src="\project\php_project\admin_panel\pic\register\team3.jpg" alt="Joseph M. Lawrence">
        <h3>Vihaan Suri</h3>
        <p>Senior Chefs</p>
      </div>
      <div class="team-member">
        <img src="\project\php_project\admin_panel\pic\register\team4.jpg" alt="Charles K. Smith">
        <h3>Myra Khanna</h3>
        <p>Senior Chefs</p>
      </div>

      <!-- Row 2 -->
      <div class="team-member">
          <img src="\project\php_project\admin_panel\pic\register\team5.jpg" alt="Chef 5">
          <h3>Reyansh Malhotra</h3>
          <p>Junior  Chefs</p>
      </div>
      <div class="team-member">
          <img src="\project\php_project\admin_panel\pic\register\team6.jpg" alt="Chef 6">
          <h3>Anaya Sen</h3>
          <p>Senior Chefs</p>
      </div>
      <div class="team-member">
          <img src="\project\php_project\admin_panel\pic\register\team7.jpg" alt="Chef 7">
          <h3>Kabir Sinha</h3>
          <p>Senior Chefs</p>
      </div>
      <div class="team-member">
          <img src="\project\php_project\admin_panel\pic\register\team8.jpg" alt="Chef 8">
          <h3>Neil Verma</h3>
          <p>Junior  Chefs</p>
      </div>
    </div>
  </section>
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