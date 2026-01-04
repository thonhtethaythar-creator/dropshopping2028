<?php
// api/admin/approve-seller.php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->store_id)) {
    $query = "UPDATE stores SET status = 'approved' WHERE id = ?";
    $stmt = $db->prepare($query);
    if($stmt->execute([$data->store_id])) {
        echo json_encode(["message" => "Seller approved successfully."]);
    }
}
?>