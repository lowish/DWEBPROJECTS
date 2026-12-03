<?php
$stock = 0;
$message = ($stock > 0) ? 'In stock' : 'More stock coming soon';
?>
<?php require_once 'includes/header.php'; ?>

<h2>Chocolate</h2>
<p><?= $message ?></p>

<?php include 'includes/footer.php'; ?>
