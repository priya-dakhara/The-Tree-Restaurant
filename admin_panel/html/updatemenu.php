<?php
    session_start();
    include('connection.php');
    if (strlen($_SESSION['aid']==0)) {
    header('location: logout.php');
    }else{
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id <= 0) {
            // Invalid ID, redirect or show error
            echo "Invalid blog ID";
            exit;
        }
         $result = mysqli_query($con, "SELECT * FROM addmenu WHERE id = $id");
        if (!$result || mysqli_num_rows($result) == 0) {
            echo "addmenu not found";
            exit;
        }
        $row = mysqli_fetch_assoc($result);
        if (isset($_POST['update'])) {
            $name=mysqli_real_escape_string($con, $_POST['iname']);
            $dicri=mysqli_real_escape_string($con, $_POST['dname']);
            $staus=mysqli_real_escape_string($con, $_POST['cname']);
            $price=mysqli_real_escape_string($con, $_POST['pname']);
            $category=mysqli_real_escape_string($con, $_POST['menu']);

            $image_name = $row['image'];

            if (!empty($_FILES['image']['name'])) {
                $img_tmp = $_FILES['image']['tmp_name'];
                $img_name = basename($_FILES['image']['name']);  // Use basename for safety
                $target_dir = __DIR__ . '\pic';  // Fixed path with slash and forward slash
                $target_file = $target_dir . $img_name;

                // Check if uploaded file is an image
                if (getimagesize($img_tmp)) {
                    if (move_uploaded_file($img_tmp, $target_file)) {
                        $image_name = $img_name; // Update image name to the new uploaded file
                    } else {
                        echo '<script>alert("Image upload failed.");</script>';
                        exit;
                    }
                } else {
                    echo '<script>alert("File is not a valid image.");</script>';
                    exit;
                }
            }
            // Run update query
            $query = mysqli_query($con, "UPDATE addmenu SET name='$name',image='$image_name',price='$price',category='$category',satus='$staus',discri='$dicri' WHERE id = $id");

            if ($query) {
                echo '<script>alert("menu items updated successfully.");</script>';
                echo "<script>window.location.href='manu.php'</script>";
                exit;
            } else {
                echo '<script>alert("Something went wrong. Please try again.");</script>';
                exit;
            }


        }
        if (isset($_POST['cancel'])) {
            header("location: manu.php");
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oreder Page</title>
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\new.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">

        </div>
        <div>
            <a href="admin.php" class="admin1">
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
                <!-- <li>
                    <a href="logout.php">
                        <button id="manu_btn4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#eceff1" class="svgcolor4" d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/></svg>
                            <!-- <h3 class="manu_name"> Log-out </h3>
                        </button>
                    </a>
                </li> -->
            </ul>
        </div>
         <div class="sub_manu2">
            <div class="title1">
                <h1 class="title">Add New Items</h1>
                <!-- <a href="admin.php"><button value="Admin" class="admin">Admin</button></a> -->
                <a href="logout.php"><button value="Log-out" class="logout">Log-out</button></a>
           </div>
           <hr>
           <form method="post" class="box2" style="background-color: rgb(207, 226, 243);" encttype="multipart/from-data">
                <!-- <div class="box2" style="background-color: rgb(207, 226, 243);"> -->
                    <label>ID</label>
                    <br>
                    <input type="text" name="id" placeholder="Enter Item ID" class="name" value="<?= htmlspecialchars($row['id']); ?>" readonly>
                    <br>
                    <img src="\project\php_project\admin_panel\pic\<?= htmlspecialchars($row['image']); ?>" class="image1" width="80px" height="80px" id="priv" alt="select image">
                    <br>
                    <input type="file" value="<?= htmlspecialchars($row['image']); ?>" name="image" class="file1"  id="image" require>
                    <br>
                    <label>Name</label>
                    <br>
                    <input type="text" name="iname" value="<?= htmlspecialchars($row['name']); ?>" placeholder="Enter Item Name" class="name" require>
                    <br>
                    <label>Description</label>
                    <br>
                    <input type="text" name="dname" value="<?= htmlspecialchars($row['discri']); ?>" placeholder="Enter Item Description" class="name" require>
                    <br>
                    <label>Status</label>
                    <br>
                    <input type="text" name="cname" value="<?= htmlspecialchars($row['satus']); ?>" placeholder="Enter Item Status" class="name" require>
                    <br>
                    <label class="p1">Price</label>
                    <label>Category</label>
                    <br>
                    <input type="text" name="pname" value="<?= htmlspecialchars($row['price']); ?>" class="price" require>
                    <select class="manus" name='menu' value="<?= htmlspecialchars($row['category']); ?>" require>
                        <option>Select Category</option>
                        <option value="Starter">Starter</option>
                        <option value="Main Course">Main Course</option>
                        <option value="Side Dishes">Side Dishes</option>
                        <option value="Beverages">Beverages</option>
                        <option value="Desserts">Desserts</option>
                    </select>
                    <br>
                    <input type="submit" name="update" value="Save" class="btn"/>
                    <input type="submit" name='cancel' value="Cancel" class="btn1"/>
                <!-- </div> -->
           </form>
        </div>
   </div>
   <script>
        const input = document.getElementById('image');
        const prive = document.getElementById('priv');
        input.addEventListener('change', (e) => {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.addEventListener('load', (e) => {
                    prive.src = reader.result;
                });
                reader.readAsDataURL(file);  
            }
        });
   </script>
</body>
</html>