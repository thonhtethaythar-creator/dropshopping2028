<?php
// api/admin/dashboard-stats.php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$stats = [];
$stats['total_users'] = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['pending_stores'] = $db->query("SELECT COUNT(*) FROM stores WHERE status='pending'")->fetchColumn();
$stats['approved_stores'] = $db->query("SELECT COUNT(*) FROM stores WHERE status='approved'")->fetchColumn();

echo json_encode($stats);
?>