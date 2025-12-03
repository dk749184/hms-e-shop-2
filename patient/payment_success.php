<?php
session_start();
if(!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

$amount = $_POST["amount"] ?? 0;

// Clear cart after payment
include("../connection.php");
$userid = $_SESSION["userid"] ?? 0;
$database->query("DELETE FROM cart WHERE patient_id='$userid'");
?>
<!DOCTYPE html>
<html>
<head>
<title>Payment Success</title>

<style>
body {
    font-family: Arial;
    background: #e8ffe8;
}
.box {
    width: 400px;
    margin: 100px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.box h2 {
    color: #28a745;
}
.btn {
    padding: 12px 20px;
    background: #2b69f0;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="box">
    <h2>Payment Successful!</h2>
    <p>You have paid: <b>₹<?php echo $amount; ?></b></p>
    <p>Your order has been placed.</p>

    <a href="my_orders.php" class="btn">View My Orders</a>
</div>

</body>
</html>
