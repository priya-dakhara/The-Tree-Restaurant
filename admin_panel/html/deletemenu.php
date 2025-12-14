<?php
include("connection.php");

$message = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // delete record
    $sql = "DELETE FROM addmenu WHERE id=$id";
    if ($con->query($sql)) {
        $message = "Record deleted successfully!";
    } else {
        $message = "Error deleting record: " . $con->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Record</title>
    <link rel="stylesheet" href="\project\php_project\admin_panel\css\deletemenu.css">
</head>
<body>

<div class="box">
    <h2>Delete Record</h2>
    <?php if ($message != "") { ?>
        <p class="<?= (strpos($message, 'successfully') !== false) ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </p>
    <?php } ?>
    <a href="dash1.php">Back to Admin Panel</a>
</div>

</body>
</html>