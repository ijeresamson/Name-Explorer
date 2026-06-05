<?php require __DIR__ . '/inc/all.inc.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="./styles/simple.css" />
    <link rel="stylesheet" type="text/css" href="./styles/custom.css" />
    <title>Name explorer</title>
</head>
<body>
    <header>
        <h1>Name explorer</h1>
        <p>Explore and find names</p>
    </header>
    
    <main>
<a href="index.php"><button>Back</button></a> 

<?php 
$name = $_GET['name'] ?? '';
if(empty($name)){
    header('location: index.php');
    die();
}
$entries = fetch_all_entries($name);
?>

<table>
    <h3> Statistics Of the name:: <?php echo e($name); ?></h3>
  <tr>
    
    <th>Names</th>
    <th>years</th>
    <th>Number of babies born</th>
    <?php if(!empty($entries)): ?>
    
  </tr>
   <?php foreach ($entries as $entry): ?>
        <tr>
            <td><?php echo  e(($entry['name'])); ?></td>
            <td><?php echo  e(($entry['year'])); ?></td>
            <td><?php echo e(($entry['count'])); ?></td>
        </tr>
    <?php endforeach; ?>
    <?php else:?>
        <h3> No file Found </h3>
        <?php endif; ?>
</table>



<?php require __DIR__ . '/views/footer.php'; ?>