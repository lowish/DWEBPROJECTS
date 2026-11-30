<?php
$lessons = [
    'if-statement.php'        => 'If Statement',
    'if-else-statement.php'   => 'If Else Statement',
    'ternary-operator.php'    => 'Ternary Operator',
    'if-elseif-statement.php' => 'If Elseif Statement',
    'switch-statement.php'    => 'Switch Statement',
    'match-expression.php'    => 'Match Expression',
    'while-loop.php'          => 'While Loop',
    'do-while-loops.php'      => 'Do While Loop',
    'for-loops.php'           => 'For Loop',
    'for-loops-discount.php'  => 'For Loop (Bulk Packs)',
    'for-each-loop.php'       => 'Foreach Loop',
    'candy.php'               => 'Include Files',
];
?>
<?php require_once 'includes/header.php'; ?>

<h2>Module 2 Lessons</h2>
<?php foreach ($lessons as $file => $title) { ?>
  <p><a href="<?= $file ?>"><?= $title ?></a></p>
<?php } ?>

<?php include 'includes/footer.php'; ?>
