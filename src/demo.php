<?php
require_once __DIR__ . '/classes/Category.php';

$category = new Category(1 , "Frontend" , "Voici la description de la premiere category");

$category2 = new Category(2 , "BACKEND","voici la description de la deuxieme category");

$categories = [$category, $category2];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Les catégories</h1>
    <?php 
    foreach($categories as $categ):?>
        <p><?= htmlspecialchars($categ->id_category)?> <?= htmlspecialchars($categ->nom_category) ?><?= htmlspecialchars($categ->description_category) ?></p>
    <?php endforeach; ?>
</body>
</html>