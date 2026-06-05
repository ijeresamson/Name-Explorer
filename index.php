<?php
require __DIR__ . '/inc/all.inc.php';
$alphabet = get_alphabet();

$char = (string) ($_GET['char'] ?? '');
if(strlen($char) > 1){
    $char = $char[0];
} 
$char = strtoupper($char);
$names = fetch_all_names($char);
?>

<?php require __DIR__ . '/views/header.php'; ?>

<ul>
    <?php foreach ($names AS $name): ?>   
    <li> <a href="name.php?<?php echo http_build_query(['name' => $name]); ?>">
<?php echo e($name); ?>
</a>
</li>
<?php endforeach; ?>
</ul>
<?php require __DIR__ . '/views/footer.php'; ?>