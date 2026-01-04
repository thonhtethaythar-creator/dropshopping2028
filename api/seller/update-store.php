<?php
// api/seller/update-store.php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $query = "UPDATE stores SET store_name=?, description=?, phone=?, address=? WHERE id=?";
    $stmt = $db->prepare($query);
    if($stmt->execute([$data->store_name, $data->description, $data->phone, $data->address, $data->id])) {
        echo json_encode(["message" => "Store updated successfully."]);
    }
}
?>