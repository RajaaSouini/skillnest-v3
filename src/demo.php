<?php
require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/classes/Course.php';

$category = new Category(1 , "Frontend" , "Voici la description de la premiere category");

$category2 = new Category(2 , "BACKEND","voici la description de la deuxieme category");

$categories = [$category, $category2];




$course1 = new Course(1, 'PHP objet', 'Les bases de la POO', 'Sara Alami',  Niveau::Debutant, Langue::En, 10, 300, 3, Statut::Brouillon, '2026-10-10', 23);
$course2 = new Course(2, 'PHP objet', 'Les bases de la POO', 'Sara Alami',  Niveau::Debutant, Langue::Fr, 10, 0, 3, Statut::Publie, '2026-10-10', 23);

$courses = [$course1, $course2];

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
        <p><?= htmlspecialchars($categ->getId())?> <?= htmlspecialchars($categ->getNom()) ?><?= htmlspecialchars($categ->getDescription()) ?></p>
    <?php endforeach; ?>

    <h2>Les courses</h2>
    <?php foreach($courses as $cour): ?>
        <p><?= htmlspecialchars($cour->getDescriptionCourse() . ' ' . $cour->getDate() . ' ' . $cour->getDuree() . ' ' . $cour->getLangue()->value ) ?></p>
    <?php endforeach; ?>


    <?php foreach ($courses as $cour): ?>
        <p><?= htmlspecialchars($cour->getDescriptionCourse()) ?> : <strong><?= htmlspecialchars($cour->getFormattedPrice()) ?></strong></p>
    <?php endforeach; ?>
</body>
</html>