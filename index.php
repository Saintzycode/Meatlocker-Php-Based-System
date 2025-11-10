<?php include 'functions.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Frozen Foods Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>🧊 Frozen Foods Inventory</h2>
    <a href="create.php" class="button">➕ Add New Product</a>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Category</th><th>Price (₱)</th><th>Stock</th><th>Actions</th>
        </tr>
        <?php
        $products = loadProducts();
        foreach ($products as $product) {
            echo "<tr>
                    <td>{$product['id']}</td>
                    <td>{$product['name']}</td>
                    <td>{$product['category']}</td>
                    <td>₱{$product['price']}</td>
                    <td>{$product['stock']}</td>
                    <td>
                        <a href='update.php?id={$product['id']}'>Edit</a> | 
                        <a href='delete.php?id={$product['id']}'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
