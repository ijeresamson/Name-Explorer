<?php 
declare(strict_types= 1);

// To Fetch all data name from the database
// SELECT All data Query
function fetch_all_names(string $char): array {
    
 global $pdo;
$stm = $pdo->prepare('SELECT DISTINCT `name` FROM `names` WHERE `name` LIKE :expr ORDER BY `name` ASC');
$stm->bindValue(':expr', "{$char}%");
$stm->execute();
$names = [];
$results = $stm->fetchAll(PDO::FETCH_ASSOC);
foreach($results AS $result){
    $names[] = $result["name"];
}
return $names;
}

// To get a name, id, date  from query
function fetch_all_entries(string $name): array {
    global $pdo;
    $stm = $pdo->prepare('SELECT * FROM `names` WHERE `name` = :name ORDER BY `year` ASC');
    $stm->bindValue(':name', $name);
    $stm->execute();
    return $stm->fetchAll(PDO::FETCH_ASSOC);
}
