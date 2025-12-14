<?php
    include('connection.php');
    $order_id = $_GET['order_id'];
    $sql = mysqli_query($con, "SELECT * FROM orders WHERE order_id = $order_id");
    $row = mysqli_fetch_assoc($sql);
    $content = "---------BILL RECEIPT-----------\n";
    $content .="OrderID: ".
    $row['order_id']."\n";
    $content .="Order Item Name: ".
    $row['name']."\n";
    $content .="Order Date: ". 
    $row['created_at']."\n";
    $content .="Total Amount: ".
    $row['total_amount']."\n";
    $content .="Status: ".
    $row['status']."\n";
    $content .="-----------------------------------\n\n ";
    $content .="Thank you for your purchase!";
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="bill_'.$order_id.'.txt"');
    echo $content;
    exit;
?>