<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='p'){
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if(isset($_GET["id"])){
    $id = $_GET["id"];
    $database->query("DELETE FROM cart WHERE id='$id';");
}

header("location: cart.php");
