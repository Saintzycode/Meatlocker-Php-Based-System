<?php include 'functions.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add New Frozen Food</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="text" name="category" placeholder="Category">
        <input type="number" step="0.01" name="price" placeholder="Price (₱)">
        <input type="number" name="stock" placeholder="Stock">
        <button type="submit" name="save">Save</button>
    </form>
    <br>
    <a href="index.php" class="button">⬅ Back</a>

<?php
if (isset($_POST['save'])) {
    $products = loadProducts();
    $new = [
        'id' => count($products) ? end($products)['id'] + 1 : 1,
        'name' => $_POST['name'],
        'category' => $_POST['category'],
        'price' => $_POST['price'],
        'stock' => $_POST['stock']
    ];
    $products[] = $new;
    saveProducts($products);
    echo "<p>✅ Product added successfully!</p>";
}
?>
</div>
</body>
</html>
