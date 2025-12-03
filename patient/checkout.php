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

$sql = $database->query("
    SELECT cart.quantity, medicine.price 
    FROM cart 
    INNER JOIN medicine ON cart.medicine_id = medicine.id
    WHERE cart.patient_id='$userid';
");

$total = 0;
while($row = $sql->fetch_assoc()){
    $total += $row["price"] * $row["quantity"];
}
if(isset($_POST["pay"])){

    $method = $_POST["method"];

    if($method == "Online Payment (Demo)"){
        echo "<form id='redirect' action='payment_demo.php' method='POST'>
                <input type='hidden' name='total' value='$total'>
              </form>
              <script>document.getElementById('redirect').submit();</script>";
        exit();
    }

    if($method == "Cash on Delivery"){
        header("Location: payment_success.php");
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">

<style>
/* ---------- IMPROVED CHECKOUT DESIGN ---------- */

.checkout-box {
    width: 70%;
    background: #ffffff;
    padding: 30px;
    margin: 30px auto;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
}

.checkout-box h2 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #333;
}

.checkout-box p {
    font-size: 18px;
    margin-bottom: 20px;
}

.checkout-box label {
    font-size: 17px;
    margin-top: 10px;
    display: block;
}

.checkout-box .btn-primary {
    margin-top: 20px;
    padding: 12px 25px;
    font-size: 18px;
    border-radius: 8px;
}

.empty-cart-text {
    font-size: 20px;
    color: #888;
    margin-top: 20px;
}
</style>

</head>
<body>

<div class="container">
   <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo substr($username,0,13)  ?>..</p>
                                    <p class="profile-subtitle"><?php echo substr($useremail,0,22)  ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="../logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                </tr>

                <tr class="menu-row">
                    <td class="menu-btn menu-icon-home menu-active menu-icon-home-active">
                        <a href="index.php" class="non-style-link-menu non-style-link-menu-active">
                            <div><p class="menu-text">Home</p></a></div>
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

                <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings">
                        <a href="medicine_shop.php" class="non-style-link-menu">
                            <div><p class="menu-text">Medicine Shop</p></div>
                        </a>
                    </td>
                </tr>

                <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings">
                        <a href="my_orders.php" class="non-style-link-menu">
                            <div><p class="menu-text">My Orders</p></div>
                        </a>
                    </td>
                </tr>

            </table>
        </div>

        <div class="dash-body" style="margin-top:15px">
            <table border="0" width="100%" style="border-spacing:0;margin:0;padding:0;">

                <tr>
                    <td colspan="1" class="nav-bar">
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Check Out</p>
                    </td>

                    <td width="25%"></td>

                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                        <?php 
                            date_default_timezone_set('Asia/Kolkata');
                            $today = date('Y-m-d');
                            echo $today;
                        ?>
                        </p>
                    </td>

                    <td width="10%">
                        <button class="btn-label" style="display: flex;justify-content: center;align-items: center;">
                            <img src="../img/calendar.svg" width="100%">
                        </button>
                    </td>
                </tr>

                <!-- CHECKOUT BOX -->
                <tr>
                    <td colspan="4">

                        <div class="checkout-box">

                            <h2>Total Amount: ₹<?php echo $total; ?></h2>

                            <?php if($total == 0){ ?>
                                <p class="empty-cart-text">Your cart is empty.</p>

                            <?php } else { ?>

                                <form action="process_payment.php" method="POST">
                                    <p>Select Payment Method</p>

                                    <label>
                                        <input type="radio" name="method" value="Cash on Delivery" required>
                                        Cash on Delivery
                                    </label>

                                    <label style="margin-top:10px;">
                                        <input type="radio" name="method" value="Online Payment (Demo)">
                                        Online Payment (Demo)
                                    </label>

                                    <button type="submit" class="btn-primary btn">Complete Payment</button>
                                </form>
                                <!-- <form action="" method="POST">
                                    <p>Select Payment Method</p>

                                    <label>
                                        <input type="radio" name="method" value="Cash on Delivery" required>
                                        Cash on Delivery
                                    </label>

                                    <label>
                                        <input type="radio" name="method" value="Online Payment (Demo)">
                                        Online Payment (Demo)
                                    </label>

                                    <br>

                                    <button type="submit" name="pay" class="btn-primary btn">Continue</button>
                                </form> -->

                            <?php } ?>

                        </div>

                    </td>
                </tr>

            </table>
        </div>

</div>

</body>
</html>
