<?php include 'functions.php'; 
$products = loadProducts();
$id = $_GET['id'];

foreach ($products as $p) {
    if ($p['id'] == $id) {
        $product = $p;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Edit Frozen Food</h2>
<form method="POST">
    <input type="text" name="name" value="<?= $product['name'] ?>" required>
    <input type="text" name="category" value="<?= $product['category'] ?>">
    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>">
    <input type="number" name="stock" value="<?= $product['stock'] ?>">
    <button type="submit" name="update">Update</button>
</form>
<br>
<a href="index.php" class="button">⬅ Back</a>

<?php
if (isset($_POST['update'])) {
    foreach ($products as &$p) {
        if ($p['id'] == $id) {
            $p['name'] = $_POST['name'];
            $p['category'] = $_POST['category'];
            $p['price'] = $_POST['price'];
            $p['stock'] = $_POST['stock'];
            break;
        }
    }
    saveProducts($products);
    echo "<p>✅ Updated successfully!</p>";
}
?>
</div>
</body>
</html>
