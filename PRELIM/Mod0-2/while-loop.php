<?php
$counter = 1;
$packs = 10;
$price = 1.99;
?>
<?php require_once 'includes/header.php'; ?>

<h2>Prices for Multiple Packs</h2>
<p>
  <?php
  while ($counter < $packs) {
      echo $counter;
      echo ' packs cost $';
      echo $price * $counter;
      echo '<br>';
      $counter++;
  }
  ?>
</p>

<?php include 'includes/footer.php'; ?>
