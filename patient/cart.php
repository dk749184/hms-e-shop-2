<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='p'){
    header("location: ../login.php");
    exit();
}
include("../connection.php");

$useremail = $_SESSION["user"];
$userdata = $database->query("SELECT * FROM patient WHERE pemail='$useremail' LIMIT 1;");
$u = $userdata->fetch_assoc();
$userid   = $u["pid"];
$username = $u["pname"];

$cart = $database->query("
    SELECT cart.id, cart.quantity, medicine.name, medicine.price
    FROM cart
    INNER JOIN medicine ON cart.medicine_id = medicine.id
    WHERE cart.patient_id = '$userid';
");

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Cart</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container">
    <!-- LEFT MENU (same as before) -->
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
                    <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor">
                    <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">All Doctors</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-session">
                    <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Scheduled Sessions</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings">
                    <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings">
                        <a href="medicine_shop.php" class="non-style-link-menu"><div><p class="menu-text">Medicine Shop</p></div></a>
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
                <td width="13%" >
                    <a href="medicine_shop.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                <td >
                <td colspan="1" class="nav-bar">
                    <p style="font-size:23px;padding-left:12px;font-weight:600;margin-left:20px;">
                        My Cart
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
                        echo date('Y-m-d');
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
                        <div class="abc scroll" style="width:95%; max-height:480px; overflow-y:auto; margin-top:25px;">
                            <table width="100%" class="sub-table scrolldown" border="0">
                                <thead>
                                <tr>
                                    <th class="table-headin">Medicine</th>
                                    <th class="table-headin">Price (₹)</th>
                                    <th class="table-headin">Quantity</th>
                                    <th class="table-headin">Total (₹)</th>
                                    <th class="table-headin">Remove</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                if($cart->num_rows == 0){
                                    echo '<tr><td colspan="5"><br><br><center>Your cart is empty.</center><br><br></td></tr>';
                                } else {
                                    while($c = $cart->fetch_assoc()){
                                        $sub = $c["price"] * $c["quantity"];
                                        $total += $sub;
                                        echo '<tr>
                                            <td>'.$c["name"].'</td>
                                            <td>'.$c["price"].'</td>
                                            <td>'.$c["quantity"].'</td>
                                            <td>'.$sub.'</td>
                                            <td>
                                                <a href="remove_cart.php?id='.$c["id"].'" class="non-style-link">
                                                    <button class="btn-primary-soft btn">Remove</button>
                                                </a>
                                            </td>
                                        </tr>';
                                    }
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>

                        <br>
                        <h3>Total Amount: ₹<?php echo $total; ?></h3>
                        <?php if($total > 0){ ?>
                            <a href="checkout.php" class="non-style-link">
                                <button class="btn-primary btn">Proceed to Checkout</button>
                            </a>
                        <?php } ?>

                    </center>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
