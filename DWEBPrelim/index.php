<?php
// Manjot Chamdal WD-201
$user = "Mason";
$pagbati = "Hello Mason, Welcome to our shop";
$offer = [
    'Sneakers' => 20,
    'quantity' => 1,
    'Price' => 500,
    'Discount' => 50,
];

$reg_price = $offer['quantity'] * $offer['price'];
$offer_price = $offer['quantity'] * $offer['Discount'];
$saving = $offer_price - $reg_price;
require 'header.php';
Include 'footer.php';
?>

<!DOCTYPE html>
<html>
  <head>
    <title>J&K SHOE STORE</title>
    <link rel="stylesheet" href="css/styles.css">
  </head>
  <body>
    <h1><?php echo "Hello Mason Welcome to our shop;"?></h1>
    <p> Welcome to our store where you can buy various types of Shoes.</p>
    <p><? $offer_price?></p>
    <P><? $casual_price?></P>












