<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='p'){
    header("location: ../login.php");
    exit();
}
include("../connection.php");

if(!isset($_POST["method"])){
    header("location: checkout.php");
    exit();
}

$method = $_POST["method"];
$useremail = $_SESSION["user"];
$patient_res = $database->query("SELECT pid FROM patient WHERE pemail='$useremail' LIMIT 1;");
$p = $patient_res->fetch_assoc();
$patient_id = $p["pid"];

$items = $database->query("
    SELECT cart.*, medicine.price, medicine.id AS mid 
    FROM cart 
    INNER JOIN medicine ON cart.medicine_id = medicine.id
    WHERE cart.patient_id='$patient_id';
");

$total = 0;
while($row = $items->fetch_assoc()){
    $total += $row["price"] * $row["quantity"];
}

// create order
$database->query("
    INSERT INTO orders (patient_id, total_amount, payment_method, payment_status)
    VALUES ('$patient_id', '$total', '$method', 'Paid');
");

$order_id = $database->insert_id;

// Insert order_items
$items = $database->query("
    SELECT cart.*, medicine.price, medicine.id AS mid 
    FROM cart 
    INNER JOIN medicine ON cart.medicine_id = medicine.id
    WHERE cart.patient_id='$patient_id';
");

while($row = $items->fetch_assoc()){
    $mid = $row["mid"];
    $qty = $row["quantity"];
    $price = $row["price"];
    $database->query("
        INSERT INTO order_items (order_id, medicine_id, quantity, price)
        VALUES ('$order_id', '$mid', '$qty', '$price');
    ");
}

// clear cart
$database->query("DELETE FROM cart WHERE patient_id='$patient_id';");

header("location: order_complete.php?id=$order_id");
