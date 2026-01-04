<?php
// api/seller/setup-store.php
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->store_name) && !empty($data->seller_id)) {
    $query = "INSERT INTO stores (seller_id, store_name, description, phone, address, status) VALUES (?, ?, ?, ?, ?, 'pending')";
    $stmt = $db->prepare($query);

    if($stmt->execute([
        $data->seller_id,
        $data->store_name,
        $data->description,
        $data->phone,
        $data->address
    ])) {
        http_response_code(201);
        echo json_encode(["message" => "Store setup request submitted. Waiting for approval."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Store setup failed."]);
    }
}
?>