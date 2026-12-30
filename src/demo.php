<?php
require_once __DIR__ . '/classes/Category.php';

$category = new Category();
$category->nom_category = "FRONTEND";

echo $category->nom_category;
?>