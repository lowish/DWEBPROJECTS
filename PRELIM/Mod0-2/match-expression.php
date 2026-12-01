<?php
$day = 'Saturday';

$offer = match ($day) {
    'Monday'              => '20% off Chocolate',
    'Tuesday'             => '20% off Gummy Bears',
    'Saturday', 'Sunday'  => 'Weekend sale: 10% off everything',
    default               => 'Buy one pack, get one free',
};
?>
<?php require_once 'includes/header.php'; ?>

<h2>Offers on <?= $day ?></h2>
<p class="offer"><?= $offer ?></p>

<?php include 'includes/footer.php'; ?>
