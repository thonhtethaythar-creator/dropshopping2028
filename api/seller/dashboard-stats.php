<?php
// api/seller/dashboard-stats.php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : die();

// ဆိုင်အခြေအနေ၊ ရောင်းရငွေနဲ့ အော်ဒါအရေအတွက်ကို တစ်ခါတည်း ဆွဲထုတ်ခြင်း
$query = "SELECT 
            s.status, 
            s.id as store_id,
            w.available_balance,
            (SELECT COUNT(*) FROM orders WHERE store_id = s.id) as total_orders
          FROM stores s
          LEFT JOIN seller_wallets w ON s.id = w.store_id
          WHERE s.user_id = ? LIMIT 1";

$stmt = $db->prepare($query);
$stmt->execute([$user_id]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $stats ?: ["status" => "no_store"]
]);
?>