<?php
    session_start();
    include('connection.php');
    if (strlen($_SESSION['a_id']==0)) {
    header('location: registration.php');
    }else{
        $user_id = $_SESSION['a_id'];

        // Fetch user details
        $user = mysqli_query($con, "SELECT * FROM register1 WHERE id=$user_id");
        $userData = mysqli_fetch_assoc($user);

        // Fetch reservations for this user
        $reservations = mysqli_query($con, "SELECT * FROM reserv WHERE user_id=$user_id ORDER BY date DESC");

        $roder = mysqli_query($con, "SELECT * FROM orders WHERE user_id = $user_id  ORDER BY created_at DESC");
        
    }

    
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\profile.css">
    <link rel="stylesheet" href="C:\Users\Lenovo\Desktop\bootstrap-5.3.3-dist\bootstrap-5.3.3-dist\css\bootstrap.min.css">
</head>
<body>
    <div class="profile-box">
        <h2>Welcome, <?php echo $userData['fullname']; ?> 👋</h2>
        <p><strong>Email:</strong> <?php echo $userData['email']; ?></p>
        <p><strong>Phone:</strong> <?php echo $userData['phone']; ?></p>
        <p><strong>password:</strong> <?php echo $userData['password']; ?></p>
        <h3>My Reservations</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>email</th>
                <th>Phone</th>
                <th>Person NO:</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
            <?php
            if(mysqli_num_rows($reservations) > 0){
                while($row = mysqli_fetch_assoc($reservations)){
                    $statusClass = strtolower($row['status']);
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['person']}</td>
                            <td>{$row['date']}</td>
                            <td>{$row['time']}</td>
                            <td class='$statusClass'>{$row['status']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No reservations found.</td></tr>";
            }
            ?>
        </table>
        <h3>My Orders</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Item_name</th>
                <th>Amount</th>
                <th>Time and Date</th>
                <th>Status</th>
                <th>Bill Available</th>
            </tr>
            <?php
            if(mysqli_num_rows($roder) > 0){
                while($rows = mysqli_fetch_assoc($roder)){
                    $statusClass = strtolower($rows['status']);
                    echo "<tr>
                            <td>{$rows['user_id']}</td>
                            <td>{$rows['cust_name']}</td>
                            <td>{$rows['name']}</td>
                            <td>{$rows['total_amount']}</td>
                            <td>{$rows['created_at']}</td>
                            <td class='$statusClass'>{$rows['status']}</td>";
                            echo "<td>";
                                if (isset($rows['status']) && $rows['status'] == 'Confirmed') {
                                    echo '<a href="bill.php?order_id='.$rows['order_id'].'" class="btn btn-primary">Download</a>';
                                }else {
                                    echo "<p style='color:red;'> Bill available after confirmation</p>";
                                }
                            echo "</td>";
                         echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No Oredrs found.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>