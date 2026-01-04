<?php
// api/seller/get-store.php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$seller_id = isset($_GET['seller_id']) ? $_GET['seller_id'] : die();

$query = "SELECT * FROM stores WHERE seller_id = ? LIMIT 1";
$stmt = $db->prepare($query);
$stmt->execute([$seller_id]);
$store = $stmt->fetch(PDO::FETCH_ASSOC);

if($store) {
    echo json_encode($store);
} else {
    echo json_encode(["message" => "Store not found."]);
}
?>