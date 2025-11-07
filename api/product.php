<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config.php';
include_once '../Product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

$product->id = isset($_GET['id']) ? $_GET['id'] : die();

if($product->readOne()) {
    $product_arr = array(
        "id" => $product->id,
        "name" => $product->name,
        "description" => $product->description,
        "price" => $product->price,
        "brand_id" => $product->brand_id,
        "category_id" => $product->category_id,
        "gender" => $product->gender,
        "featured" => $product->featured,
        "in_stock" => $product->in_stock,
        "images" => $product->images,
        "sizes" => $product->sizes
    );
    
    echo json_encode($product_arr);
} else {
    echo json_encode(array("message" => "Товар не найден."));
}
?>