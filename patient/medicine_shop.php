<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" || $_SESSION['usertype']!='p'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}

include("../connection.php");

$useremail = $_SESSION["user"];

// get patient data
$userdata = $database->query("SELECT * FROM patient WHERE pemail='$useremail' LIMIT 1;");
$userdata_fetch = $userdata->fetch_assoc();
$userid   = $userdata_fetch["pid"];
$username = $userdata_fetch["pname"];

// get medicines
$meds = $database->query("SELECT * FROM medicine ORDER BY id DESC;");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Medicine Shop</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css"></head>
<body>
<div class="container">
    <!-- LEFT MENU -->
    <div class="menu">
        <table class="menu-container" border="0">
            <tr>
                <td style="padding:10px" colspan="2">
                    <table border="0" class="profile-container">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                            </td>
                            <td style="padding:0;margin:0;">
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

            <tr class="menu-row">
                <td class="menu-btn menu-icon-home">
                    <a href="index.php" class="non-style-link-menu">
                        <div><p class="menu-text">Home</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor">
                    <a href="doctors.php" class="non-style-link-menu">
                        <div><p class="menu-text">All Doctors</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-session">
                    <a href="schedule.php" class="non-style-link-menu">
                        <div><p class="menu-text">Scheduled Sessions</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="appointment.php" class="non-style-link-menu">
                        <div><p class="menu-text">My Bookings</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings">
                    <a href="settings.php" class="non-style-link-menu">
                        <div><p class="menu-text">Settings</p></div>
                    </a>
                </td>
            </tr>
            <!-- MEDICINE SHOP ACTIVE -->
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings menu-active menu-icon-home-active">
                    <a href="medicine_shop.php" class="non-style-link-menu non-style-link-menu-active">
                        <div><p class="menu-text">Medicine Shop</p></div>
                    </a>
                </td>
            </tr>
            
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings">
                    <a href="my_orders.php" class="non-style-link-menu"><div><p class="menu-text">My Orders</p></div></a>
                </td>
            </tr>
        </table>
    </div>

    <!-- RIGHT BODY -->
    <div class="dash-body" style="margin-top:15px">
        <table border="0" width="100%" style="border-spacing:0;margin:0;padding:0;">
            <tr>
                <td colspan="1" class="nav-bar">
                    <p style="font-size:23px;padding-left:12px;font-weight:600;margin-left:20px;">
                        Medicine Shop
                    </p>
                </td>
                <td width="25%"></td>
                <td width="15%">
                    <p style="font-size:14px;color:rgb(119,119,119);padding:0;margin:0;text-align:right;">
                        Today's Date
                    </p>
                    <p class="heading-sub12" style="padding:0;margin:0;">
                        <?php
                        date_default_timezone_set('Asia/Kolkata');
                        $today = date('Y-m-d');
                        echo $today;
                        ?>
                    </p>
                </td>
                <td width="10%">
                    <button class="btn-label" style="display:flex;justify-content:center;align-items:center;">
                        <img src="../img/calendar.svg" width="100%">
                    </button>
                </td>
            </tr>

            <tr>
                <td colspan="4">
                    <center>
                        <table class="filter-container doctor-header patient-header" style="border:none;width:95%;" border="0">
                            <tr>
                                <td>
                                    <h3>Welcome!</h3>
                                    <h1><?php echo $username; ?>.</h1>
                                    <p>
                                        Browse medicines and add them to your cart.<br>
                                        You can review your cart and place an order with Cash on Delivery or demo online payment.
                                    </p>
                                    <a href="cart.php" class="non-style-link">
                                        <button class="btn-primary btn" style="margin-top:10px;">🛒 View Cart</button>
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <table width="95%" border="0" style="margin-top:25px;">
                            <tr>
                                <td>
                                    <p class="heading-main12" style="margin-left:20px;">Available Medicines</p>
                                </td>
                                <td style="text-align:right;padding-right:20px;">
                                    <!-- you can add search/filter here later -->
                                </td>
                            </tr>
                        </table>

                        <div class="abc scroll" style="width:95%; max-height:480px; overflow-y:auto;">
                            <table width="100%" class="sub-table scrolldown" border="0">
                                <thead>
                                <tr>
                                    <th class="table-headin">Name</th>
                                    <th class="table-headin">Mode</th>
                                    <th class="table-headin">Make Date</th>
                                    <th class="table-headin">Expiry Date</th>
                                    <th class="table-headin">Price (₹)</th>
                                    <th class="table-headin">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if($meds->num_rows == 0){
                                    echo '<tr><td colspan="6"><br><br><center>No medicines available.</center><br><br></td></tr>';
                                } else {
                                    while($m = $meds->fetch_assoc()){
                                        echo '<tr>
                                            <td>'.$m["name"].'</td>
                                            <td>'.$m["mode"].'</td>
                                            <td>'.$m["make_date"].'</td>
                                            <td>'.$m["expire_date"].'</td>
                                            <td>'.$m["price"].'</td>
                                            <td>
                                                <a href="add_to_cart.php?id='.$m["id"].'" class="non-style-link">
                                                    <button class="btn-primary-soft btn">Add to Cart</button>
                                                </a>
                                            </td>
                                        </tr>';
                                    }
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>

                    </center>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
