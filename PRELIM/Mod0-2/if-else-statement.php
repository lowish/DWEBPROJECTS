<?php
$stock = 0;

if ($stock > 0) {
    $message = 'In stock';
} else {
    $message = 'More stock coming soon';
}
?>
<?php require_once 'includes/header.php'; ?>

<h2>Chocolate</h2>
<p><?= $message ?></p>

<?php include 'includes/footer.php'; ?>
