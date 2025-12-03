<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='p'){
    header("location: ../login.php");
    exit();
}
include("../connection.php");

if(!isset($_GET["id"])){ header("location: my_orders.php"); exit(); }

$order_id = $_GET["id"];
$useremail = $_SESSION["user"];
$patient = $database->query("SELECT * FROM patient WHERE pemail='$useremail' LIMIT 1;")->fetch_assoc();
$userid   = $patient["pid"];
$username = $patient["pname"];

$order_res = $database->query("SELECT * FROM orders WHERE id='$order_id' AND patient_id='$userid' LIMIT 1;");
if($order_res->num_rows == 0){
    echo "Order not found!";
    exit();
}
$order = $order_res->fetch_assoc();

$items = $database->query("
    SELECT order_items.*, medicine.name 
    FROM order_items 
    INNER JOIN medicine ON order_items.medicine_id = medicine.id
    WHERE order_items.order_id='$order_id';
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order #<?php echo $order_id; ?> Invoice</title>
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="container">
    <!-- MENU same as medicine_shop.php -->
    <div class="dash-body" style="margin-top:15px">
        <center>
            <h2>Invoice for Order #<?php echo $order_id; ?></h2>
            <p>Patient: <b><?php echo $username; ?></b></p>
            <p>Payment Method: <b><?php echo $order["payment_method"]; ?></b> |
               Status: <b><?php echo $order["payment_status"]; ?></b></p>
            <p>Date: <?php echo $order["order_date"]; ?></p>

            <div class="abc scroll" style="width:80%; max-height:480px; overflow-y:auto; margin-top:25px;">
                <table width="100%" class="sub-table scrolldown" border="0">
                    <thead>
                        <tr>
                            <th class="table-headin">Medicine</th>
                            <th class="table-headin">Price (₹)</th>
                            <th class="table-headin">Quantity</th>
                            <th class="table-headin">Total (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grand = 0;
                        while($i = $items->fetch_assoc()){
                            $sub = $i["price"] * $i["quantity"];
                            $grand += $sub;
                            echo '<tr>
                                <td>'.$i["name"].'</td>
                                <td>'.$i["price"].'</td>
                                <td>'.$i["quantity"].'</td>
                                <td>'.$sub.'</td>
                            </tr>';
                        }
                        ?>
                        <tr>
                            <td colspan="3"><b>Grand Total</b></td>
                            <td><b>₹<?php echo $grand; ?></b></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <br>
            <button onclick="window.print()" class="btn-primary-soft btn">🖨 Print Invoice</button>
            <a href="my_orders.php" class="non-style-link">
                <button class="btn-primary btn">Back to Orders</button>
            </a>
        </center>
    </div>
</div>
</body>
</html>
