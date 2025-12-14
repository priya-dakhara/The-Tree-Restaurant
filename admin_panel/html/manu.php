<?php
    session_start();
    include('connection.php');
    if (strlen($_SESSION['aid']==0)) {
    header('location:logout.php');
    } else{
        // $qry= mysqli_query($con, "SELECT * FROM addmenu");
        $categoryFilter = '';
        if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['category'])) {
            $categoryFilter = mysqli_real_escape_string($con, $_POST['category']);
            $qry = mysqli_query($con, "SELECT * FROM addmenu WHERE category = '$categoryFilter'");
        } else {
            $qry = mysqli_query($con, "SELECT * FROM addmenu");
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manu Page</title>
</head>
<body>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Page</title>
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\manu.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">

        </div>
        <div>
            <a href="#" class="admin1">
                <h3>Admin</h3>
                <div class="admin_logo1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="logo_admin1" height="40px" width="40px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path fill="#ECEFF1" d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z"/>
                    </svg>
                </div>
            </a>
        </div>
    </nav>
   <div class="main_div">
        <div class="sub_manu">
            <!-- <h1 class="logo1">RESTOHAVEN</h1> -->
            <HR>
            <ul class="items">
                <li class="desh">
                    <a href="dash1.php">
                        <button id="manu_btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ECEFF1" class="svgcolor" d="M0 48V487.7C0 501.1 10.9 512 24.3 512c5 0 9.9-1.5 14-4.4L192 400 345.7 507.6c4.1 2.9 9 4.4 14 4.4c13.4 0 24.3-10.9 24.3-24.3V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48z"/></svg>
                            <h3 class="manu_name"> Dashboard</h3>
                        </button>
                    </a>
                </li>
                <br>
                <li class="manu">
                    <a href="manu.php">
                        <button id="manu_btn1">
                            <svg xmlns="http://www.w3.org/2000/svg" height="18px" width="18px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ECEFF1" class="svgcolor1" d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z"/></svg>
                            <h3 class="manu_name"> Menu</h3>
                        </button>
                    </a>
                </li>
                <br>
                <li>
                    <a href="oreder.php">
                        <button id="manu_btn2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#ECEFF1" class="svgcolor2" d="M36.8 192l566.3 0c20.3 0 36.8-16.5 36.8-36.8c0-7.3-2.2-14.4-6.2-20.4L558.2 21.4C549.3 8 534.4 0 518.3 0L121.7 0c-16 0-31 8-39.9 21.4L6.2 134.7c-4 6.1-6.2 13.2-6.2 20.4C0 175.5 16.5 192 36.8 192zM64 224l0 160 0 80c0 26.5 21.5 48 48 48l224 0c26.5 0 48-21.5 48-48l0-80 0-160-64 0 0 160-192 0 0-160-64 0zm448 0l0 256c0 17.7 14.3 32 32 32s32-14.3 32-32l0-256-64 0z"/></svg>
                            <h3 class="manu_name"> Orders </h3>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="reserv.php">
                        <button id="manu_btn3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#eceff1" class="svgcolor3" d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-384c0-35.3-28.7-64-64-64L64 0zM176 432l96 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-96 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/></svg>
                            <h3 class="manu_name"> Reservations </h3>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="logout.php">
                        <button id="manu_btn4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#eceff1" class="svgcolor4" d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/></svg>
                            <h3 class="manu_name"> Log-out </h3>
                        </button>
                    </a>
                </li>
            </ul>
        </div>
         <div class="sub_manu2">
            <div class="title1">
                <h1 class="title">Menu</h1>
                <a href="new.php"><button value="submit" class="new_item">Add New Item</button></a>
           </div>
           <hr>
           <div class="title2">
                <form method="POST" action="" style="display: flex;" class="manu1">
                    <select name="category" class="manu1" onchange="this.form.submit()">
                        <option value="">-- Filter by Category --</option>
                        <option value="Starter" <?php if(isset($_POST['category']) && $_POST['category'] == 'Starter') echo 'selected'; ?>>Starter</option>
                        <option value="Main Course" <?php if(isset($_POST['category']) && $_POST['category'] == 'Main Course') echo 'selected'; ?>>Main Course</option>
                        <option value="Side Dishes" <?php if(isset($_POST['category']) && $_POST['category'] == 'Side Dishes') echo 'selected'; ?>>Side Dishes</option>
                        <option value="Beverages" <?php if(isset($_POST['category']) && $_POST['category'] == 'Beverages') echo 'selected'; ?>>Beverages</option>
                        <option value="Desserts" <?php if(isset($_POST['category']) && $_POST['category'] == 'Desserts') echo 'selected'; ?>>Desserts</option>
                    </select>
                </form>
                <!-- <a href="admin.php"><button value="Admin" class="admin">Admin</button></a> -->
                <!-- <a href="logout.php"><button value="Log-out" class="logout admin">Log-out</button></a> -->
           </div>
           <div class="manu_items">
                <table>
                    <thead>
                        <tr class="hader1">
                            <th>id</th>
                            <th>Name</th>
                            <th></th>
                            <th>image</th>
                            <th>Price</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($qry)) {?>
                            <tr>
                                <td><?= $row['id']; ?> </td>
                                <td><img src='\project\php_project\admin_panel\pic\<?= htmlspecialchars($row['image']) ?>' class='images' height='80px' width='80px' style="object-fit:cover;"></td>
                                <td><?= $row['name']; ?></td>
                                <td><?= htmlspecialchars($row['discri']) ?></td>
                                <td><?= htmlspecialchars($row['price']) ?></td>
                                <td><?= $row['category']; ?></td>
                                <td><?= htmlspecialchars($row['satus']) ?></td>
                                <td>
                                    <a class='update' href="updatemenu.php?id=<?= $row['id']; ?>">update</a>
                                    <br>
                                    <br>
                                    <a class='delete' href="deletemenu.php?id=<?= $row['id']; ?>" onclick="return  confirm('Are you sure?');">delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
           </div>
        </div>
   </div>
</body>
</html>
</body>
</html>