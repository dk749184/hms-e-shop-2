<?php
session_start();
if(!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

$total = $_POST["total"] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Demo Payment</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f1f1;
}

.payment-box {
    width: 350px;
    background: #fff;
    margin: 80px auto;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
}

.payment-box h2 {
    margin-bottom: 10px;
}

input[type=text] {
    width: 90%;
    padding: 10px;
    margin-top: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.pay-btn {
    margin-top: 18px;
    padding: 12px 20px;
    width: 100%;
    background: #2b69f0;
    border: none;
    color: #fff;
    font-size: 17px;
    border-radius: 6px;
    cursor: pointer;
}

.cancel-btn {
    margin-top: 12px;
    padding: 10px 20px;
    width: 100%;
    background: #777;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
}
</style>

</head>
<body>

<div class="payment-box">
    <h2>Demo Payment</h2>
    <p>Amount: <b>₹<?php echo $total; ?></b></p>

    <input type="text" placeholder="Card Number (Demo)">
    <input type="text" placeholder="Expiry (MM/YY)">
    <input type="text" placeholder="CVV">

    <form action="payment_success.php" method="POST">
        <input type="hidden" name="amount" value="<?php echo $total; ?>">
        <button class="pay-btn">Pay Now (Demo)</button>
    </form>

    <button onclick="history.back()" class="cancel-btn">Cancel</button>
</div>

</body>
</html>
