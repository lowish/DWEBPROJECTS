<?php
include 'header.php';

$username = "Ivy";
$pagbati = 'Hello' . $username;
$offer = ['Chocolates', 5, 5, 4];
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price- $offer_price;


include 'footer.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Candy Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
 
            <h2>MULTI-BUY OFFER</h2>
            <p><?= $pagbati; ?></p>
            <p>Buy 5 packs of Chocolate $20 <br>(usual price $50)</p>

</body>
</html>

