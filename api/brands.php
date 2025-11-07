<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT id, name FROM brands ORDER BY name";
$stmt = $db->prepare($query);
$stmt->execute();

$brands_arr = array();
$brands_arr["brands"] = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    array_push($brands_arr["brands"], $row);
}

echo json_encode($brands_arr);
?>