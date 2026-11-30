<?php
$name = '';
$greeting = 'Hello';

if ($name) {
    $greeting = 'Welcome back, ' . $name;
}
?>
<?php require_once 'includes/header.php'; ?>

<h2><?= $greeting ?></h2>

<?php include 'includes/footer.php'; ?>
