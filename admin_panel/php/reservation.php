
<?php
session_start();
    include('connection.php');
    if (strlen($_SESSION['a_id']==0)) {
    header('location: registration.php');
    }else {
      if (isset($_POST['submit'])) {
          $userid = $_SESSION['a_id'];
          $name = $_POST['fname'];
          $email = $_POST['email'];
          $phone = $_POST['phone'];
          $person = $_POST['person'];
          $date = $_POST['date'];
          $time = $_POST['time'];
          $today = date("Y-m-d");
          $towweek = date("Y-m-d", strtotime("+14 days"));
          if ($date < $today || $date > $towweek) {
                echo '<script>alert("Reservation date must be within the next 2 week");</script>';
                echo "<script>window.location.href='reservation.php'</script>";
              }else{
                $query = mysqli_query($con, "INSERT INTO reserv(`user_id`,`date`,`time`,`name`,`email`,`person`,`phone`) VALUES('$userid','$date', '$time','$name','$email','$person','$phone')");
                if ($query) {
                    echo '<script>alert("Book Table successfully");</script>';
                    echo "<script>window.location.href='index.php'</script>";
                  exit;
                } else {
                  echo '<script>alert("Something went wrong. Please try again.");</script>';
                  echo '<script>window.location.href="login.php"</script>';
                  exit;
                }
              }
      }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reservation</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="\project\php_project\admin_panel\css\style.css">
  <link rel="stylesheet" href="\project\php_project\admin_panel\css\resver.css">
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
                <img src="\project\php_project\admin_panel\css\3.png" alt="">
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
                    <!-- <ul class="subMenu">
                        <li><a href="#">service </a></li>
                        <li><a href="#">reservation</a></li>
                        <li><a href="#">history</a></li>
                        <li><a href="#">our chefs</a></li>
                        <li><a href="#">gallery</a></li>
                        <li><a href="#">faq</a></li>
                    </ul> -->
                </a></li>
                <!-- <li><a href="#">BLOG  -->
                    <!-- <ul class="subMenu">
                        <li><a href="#">blog  grid </a></li>
                        <li><a href="#">blog  standard</a></li>
                        <li><a href="#">blog  single</a></li>
                    </ul> -->
                  </a></li>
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
            <div class="button">
                BOOK A TABLE
            </div>
        </div>
    </nav>
  <section class="hero">
    <h1>Reservation</h1>
    <br>
    <div class="breadcrumb">
   <a href="#">Home/ Reservation </a> 
    </div>
  </section>


  <!-- form -->

  <section class="reservation-section">
  <h2 style="color: #03791c;">BOOKING TABLE</h2>
  <br>
  <h1 style="font-size: 50px;">Make Your Reservation</h1>
  <br>

  <form class="reservation-form" method="post">
    <div class="row">
      <input type="text" name="fname" placeholder="Full Name" required>
     
      <input type="email" name="email" placeholder="Email" required>
    </div>
    <br>
    <div class="row">
      <input type="tel" name="phone" placeholder="Phone" required>
      <select name="person">
        <option>Person</option>
        <option value="1 Person">1 Person</option>
        <option value="2 Person">2 People</option>
        <option value="3 Person">3 People</option>
      </select>
    </div>
    <br>
    <div class="row">
      <input type="date" name="date" required>
      <select name="time">
        <option>Time</option>
        <option value="6:00 PM">6:00 PM</option>
        <option value="7:00 PM">7:00 PM</option>
        <option value="8:00 PM">8:00 PM</option>
      </select>
    </div>
    <br>
    <input type="submit" class="btn" value="BOOKING TABLE" name='submit'>
  </form>
</section>
















<!-- footer -->

<footer class="footer">
  <div class="footer-container">
    <div>
      <h1><img src="\project\php_project\admin_panel\css\3.png" alt="" style="width: 70px; height: 70px;"> THE TREE</h1>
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
