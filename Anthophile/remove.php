<?php
include_once('model.php');
$obj = new model();

$id = $_GET['id'];
$obj->delete('cart',"cart_id='$id'");

header("location:cart.php");
