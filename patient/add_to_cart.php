<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='p'){
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$useremail = $_SESSION["user"];
$patient_res = $database->query("SELECT pid FROM patient WHERE pemail='$useremail' LIMIT 1;");
$patient = $patient_res->fetch_assoc();
$patient_id = $patient["pid"];

if(!isset($_GET["id"])){
    header("location: medicine_shop.php");
    exit();
}

$medicine_id = $_GET["id"];

// Add one quantity to cart
$database->query("INSERT INTO cart (patient_id, medicine_id, quantity) VALUES ('$patient_id', '$medicine_id', 1);");

header("location: cart.php");
