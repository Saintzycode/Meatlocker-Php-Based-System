<?php
include 'functions.php';
$products = loadProducts();
$id = $_GET['id'];

$products = array_filter($products, fn($p) => $p['id'] != $id);
saveProducts(array_values($products)); // reindex array
header("Location: index.php");
exit;
?>
