<?php
$day = 'Monday';

switch ($day) {
    case 'Monday':
        $offer = '20% off Chocolate';
        break;
    case 'Tuesday':
        $offer = '20% off Gummy Bears';
        break;
    case 'Wednesday':
        $offer = 'Buy 2 Lollipops, get 1 free';
        break;
    default:
        $offer = 'Buy one pack, get one free';
}
?>
<?php require_once 'includes/header.php'; ?>

<h2>Offers on <?= $day ?></h2>
<p class="offer"><?= $offer ?></p>

<?php include 'includes/footer.php'; ?>
