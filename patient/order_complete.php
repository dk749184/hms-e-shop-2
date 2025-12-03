<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='p'){
    header("location: ../login.php");
    exit();
}
include("../connection.php");

if(!isset($_GET["id"])){ header("location: medicine_shop.php"); exit(); }

$order_id = $_GET["id"];
$useremail = $_SESSION["user"];
$u = $database->query("SELECT pname FROM patient WHERE pemail='$useremail' LIMIT 1;")->fetch_assoc();
$username = $u["pname"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container">
    <div class="menu">
        <table class="menu-container" border="0">
            <tr>
                <td style="padding:10px" colspan="2">
                    <table border="0" class="profile-container">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" width="100%" style="border-radius:50%">
                            </td>
                            <td>
                                <p class="profile-title"><?php echo substr($username,0,13); ?>..</p>
                                <p class="profile-subtitle"><?php echo substr($useremail,0,22); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <a href="../logout.php">
                                    <input type="button" value="Log out" class="logout-btn btn-primary-soft btn">
                                </a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-home"><a href="index.php" class="non-style-link-menu"><p class="menu-text">Home</p></a></td></tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-doctor"><a href="doctors.php" class="non-style-link-menu"><p class="menu-text">All Doctors</p></a></td></tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-session"><a href="schedule.php" class="non-style-link-menu"><p class="menu-text">Scheduled Sessions</p></a></td></tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-appoinment"><a href="appointment.php" class="non-style-link-menu"><p class="menu-text">My Bookings</p></a></td></tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-settings"><a href="settings.php" class="non-style-link-menu"><p class="menu-text">Settings</p></a></td></tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-settings"><a href="medicine_shop.php" class="non-style-link-menu"><p class="menu-text">Medicine Shop</p></a></td></tr>
            <tr class="menu-row"><td class="menu-btn menu-icon-settings"><a href="my_orders.php" class="non-style-link-menu"><p class="menu-text">My Orders</p></a></td></tr>
        </table>
    </div>

    <div class="dash-body" style="margin-top:15px">

        <!-- DATE RIGHT CORNER -->
        <td width="15%">
            <p style="font-size:14px;color:gray;text-align:right;">Today's Date</p>
            <p class="heading-sub12" style="margin:0;">
                <?php 
                date_default_timezone_set('Asia/Kolkata');
                echo date('Y-m-d'); 
                ?>
            </p>
        </td>

        <!-- SUCCESS MESSAGE BOX -->
        <center>
        <div style="
            background:#e8fff1;
            border:2px solid #38c172;
            padding:25px;
            width:60%;
            border-radius:15px;
            margin-top:40px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.1);">

            <h2 style="color:#2e7d32;">✔ Order Successful</h2>

            <p style="font-size:18px;">
                Thank you, <b><?php echo $username; ?></b>!<br>
                Your order has been placed successfully.
            </p>

            <p style="font-size:20px;margin-top:10px;">
                <b>Order ID :</b> #<?php echo $order_id; ?>
            </p>

            <p style="color:#555;margin-top:10px;">
                <b>Order Time :</b> 
                <?php echo date("h:i A"); ?> 
                (Indian Standard Time)
            </p>

            <br>

            <a href="my_orders.php" class="non-style-link">
                <button class="btn-primary btn">View My Orders</button>
            </a>

            <a href="medicine_shop.php" class="non-style-link">
                <button class="btn-primary-soft btn">Continue Shopping</button>
            </a>
        </div>
        </center>

    </div>
</div>
</body>
</html>
