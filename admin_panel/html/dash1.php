<?php
    session_start();
    include('connection.php');
    if (strlen($_SESSION['aid']==0)) {
    header('location:logout.php');
    }else {
        $sql=mysqli_query($con,"SELECT COUNT(*) AS total FROM reserv");
        $cancel1=mysqli_query($con,"SELECT COUNT(*) AS cancel_count FROM reserv WHERE status = 'Cancelled'");
        $complete1=mysqli_query($con, "SELECT COUNT(*) AS cancel_count FROM reserv WHERE status = 'Confirmed'");
         if ($complete1) {
            $row = mysqli_fetch_assoc($complete1);
            $complete = $row['cancel_count'];
        } else {
           $complete = '0';
        }
        if ($cancel1) {
            $row = mysqli_fetch_assoc($cancel1);
            $cancel = $row['cancel_count'];
        } else {
           $cancel = '0';
        }
        
        if ($sql) {
            $row = mysqli_fetch_assoc($sql);
            $total = $row['total'];
        } else {
            $total = "Error fetching count";
        }

        // order count
        $sql1=mysqli_query($con,"SELECT COUNT(*) AS total FROM orders");
        $panding1=mysqli_query($con,"SELECT COUNT(*) AS cancel_count FROM orders WHERE status = 'Pending'");
        $cancel11=mysqli_query($con,"SELECT COUNT(*) AS cancel_count FROM orders WHERE status = 'Cancelled'");
        $complete11=mysqli_query($con, "SELECT COUNT(*) AS cancel_count FROM orders WHERE status = 'Confirmed'");
        if ($panding1) {
            $row1 = mysqli_fetch_assoc($panding1);
            $panding = $row1['cancel_count'];
        } else {
           $panding = '0';
        }
        if ($complete11) {
            $row1 = mysqli_fetch_assoc($complete11);
            $complete1 = $row1['cancel_count'];
        } else {
           $complete1 = '0';
        }
        if ($cancel11) {
            $row1 = mysqli_fetch_assoc($cancel11);
            $cancel1 = $row1['cancel_count'];
        } else {
           $cancel1 = '0';
        }
        
        if ($sql1) {
            $row1 = mysqli_fetch_assoc($sql1);
            $total1 = $row1['total'];
        } else {
            $total1 = "Error fetching count";
        }

       // total amount count
        $amount=mysqli_query($con,"SELECT SUM(total_amount) AS total FROM orders WHERE DATE(created_at) = CURDATE()");
        if ($amount) {
            $price = mysqli_fetch_assoc($amount);
            $final = $price['total'];
        }else {
            $final = 0;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Page</title>
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\dash1.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo" style="height: 80px; width: 80px;">

        </div>
        <div>
            <a href="#" class="admin">
                <h3>Admin</h3>
                <div class="admin_logo">
                    <svg xmlns="http://www.w3.org/2000/svg" class="logo_admin" height="40px" width="40px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path fill="#ECEFF1" d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/>
                    </svg>
                </div>
            </a>
        </div>
    </nav>
   <div class="main_div">
        <div class="sub_manu">
            <!-- <h1 class="logo1">THE TREE</h1> -->
            <HR>
            <ul class="items">
                <li class="desh">
                    <a href="dash1.php">
                        <button id="manu_btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffff" class="svgcolor" d="M0 48V487.7C0 501.1 10.9 512 24.3 512c5 0 9.9-1.5 14-4.4L192 400 345.7 507.6c4.1 2.9 9 4.4 14 4.4c13.4 0 24.3-10.9 24.3-24.3V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48z"/></svg>
                            <h3 class="manu_name"> Dashboard</h3>
                        </button>
                    </a>
                </li>
                <br>
                <li class="manu">
                    <a href="manu.php">
                        <button id="manu_btn1">
                            <svg xmlns="http://www.w3.org/2000/svg" height="18px" width="18px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffff" class="svgcolor1" d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z"/></svg>
                            <h3 class="manu_name"> Menu</h3>
                        </button>
                    </a>
                </li>
                <br>
                <li>
                    <a href="oreder.php">
                        <button id="manu_btn2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffff" class="svgcolor2" d="M36.8 192l566.3 0c20.3 0 36.8-16.5 36.8-36.8c0-7.3-2.2-14.4-6.2-20.4L558.2 21.4C549.3 8 534.4 0 518.3 0L121.7 0c-16 0-31 8-39.9 21.4L6.2 134.7c-4 6.1-6.2 13.2-6.2 20.4C0 175.5 16.5 192 36.8 192zM64 224l0 160 0 80c0 26.5 21.5 48 48 48l224 0c26.5 0 48-21.5 48-48l0-80 0-160-64 0 0 160-192 0 0-160-64 0zm448 0l0 256c0 17.7 14.3 32 32 32s32-14.3 32-32l0-256-64 0z"/></svg>
                            <h3 class="manu_name"> Orders </h3>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="reserv.php">
                        <button id="manu_btn3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffff" class="svgcolor3" d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-384c0-35.3-28.7-64-64-64L64 0zM176 432l96 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-96 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/></svg>
                            <h3 class="manu_name"> Reservations </h3>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="logout.php">
                        <button id="manu_btn4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ffff" class="svgcolor4" d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/></svg>
                            <h3 class="manu_name"> Log-out </h3>
                        </button>
                    </a>
                </li>
            </ul>
        </div>
         <div class="sub_manu2">
            <div class="title1">
                <h1 class="title">Dashboard</h1>
                <hr>
                <button value='View Chef Details' style='padding: 10px; background-color: #2d8d36; color: white; border: 1px solid black;border-radius: 5px;' onclick='window.location.href = "cafe.php"'>View Chef Details</button>
                <button value='View Chef Details' style='padding: 10px; background-color: #2d8d36; color: white; border: 1px solid black;border-radius: 5px; margin-left: 10px;' onclick='window.location.href = "register.php"'>View Registation Details</button>
                <!-- <div>
                    <a href="admin.php" class="admin">
                        <h3>Admin</h3>
                        <div class="admin_logo">
                            <svg xmlns="http://www.w3.org/2000/svg" class="logo_admin" height="40px" width="40px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                <!-- <path fill="#ECEFF1" d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/>
                            </svg>
                        </div>
                    </a>
                </div> -->
           </div>
           <hr>
           <div class="boxs">
                <div class="order box1">
                    <h1><?= htmlspecialchars($total1); ?></h1>
                    <h3 class="text1">Total Orders</h3>
                </div>
                <div class="earning box2">
                    <h1><?php echo $final; ?></h1>
                    <h3 class="text1">Earning</h3>
                    <h3>Today</h3>
                </div>
                <div class="reserv box3">
                    <h1><?= htmlspecialchars($total); ?></h1>
                    <h3 class="text1">New</h3>
                    <h3>Reservations</h3>
                </div>
                <div class="padding_order box4">
                    <h1><?= htmlspecialchars($panding); ?></h1>
                    <h3 class="text1">Pending</h3>
                    <h3>Orders</h3>
                </div>
           </div>
            <div class="manu_higlight" style="background-color: #2d4f3f; color: #ffff;">
                <h2 class="title4" style="border-bottom: 1px solid white;">Menu Insights</h2>
                <div class="popular" style="border-bottom: 1px solid white;">
                    <h3>Most Popular Dishes Today</h3>
                    <p>Margherita Pizza</p>
                    <p>Cappuccino</p>
                </div>
                <div class="popular" style="border-bottom: 1px solid white;">
                    <h3>Items Low in Stock</h3>
                    <p>Bagle</p>
                    <p>Espresso</p>
                </div>
                <div class="popular1">
                    <h3>Unavaliable Items</h3>
                    <p>Grilled Salmon</p>
                    <p>Cheesecake</p>
                </div>
            </div>
            <div class="detils1">
                <div class="orders3" id="title5">
                    <h2>Orders</h2>
                    <table>
                        <tr>
                            <td class="t1">Pending</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= htmlspecialchars($panding); ?></td>
                        </tr>
                        <tr>
                            <td class="t1">Completed</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= htmlspecialchars($complete1); ?></td>
                        </tr>
                        <tr>
                            <td class="t1">Cancelled</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= htmlspecialchars($cancel1); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="resreve1" id="title5">
                    <h2>Reservations</h2>
                    <table>
                        <tr>
                            <td class="t1">Upcoming</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= htmlspecialchars($total); ?></td>
                        </tr>
                        <tr>
                            <td class="t1">Completed</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= htmlspecialchars($complete); ?></td>
                        </tr>
                        <tr>
                            <td class="t1">Cancelled</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td><?= htmlspecialchars($cancel); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
   </div>
</body>
</html>