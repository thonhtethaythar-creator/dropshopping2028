<?php
// api/admin/all-sellers.php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT s.*, u.full_name as seller_name FROM stores s 
          JOIN users u ON s.seller_id = u.id ORDER BY s.id DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$sellers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($sellers);
?>