<?php
function loadProducts() {
    $data = file_get_contents("database/products.json");
    return json_decode($data, true);
}

function saveProducts($products) {
    file_put_contents("database/products.json", json_encode($products, JSON_PRETTY_PRINT));
}
?>
