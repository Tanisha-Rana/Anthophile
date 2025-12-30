<?php
include_once('model.php');
$obj = new model();

$id = $_GET['id'];
$type = $_GET['type'];

$cart = $obj->select_where('cart',"cart_id='$id'");
$qty = $cart[0]->quantity;

if($type == 'plus'){
    $qty++;
}
else if($type == 'minus' && $qty > 1){
    $qty--;
}

$obj->update('cart',['quantity'=>$qty],"cart_id='$id'");
header("location:cart.php");
