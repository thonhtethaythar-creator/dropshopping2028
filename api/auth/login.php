<?php
// api/auth/login.php
session_start();
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->email) && !empty($data->password)) {
  $query = "SELECT id, full_name, password, role FROM users WHERE email = ? LIMIT 1";
  $stmt = $db->prepare($query);
  $stmt->execute([$data->email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($data->password, $user['password'])) {
    // Token တစ်ခုခု (ဥပမာ JWT သို့မဟုတ် Random String) ထုတ်ပေးပါ
    $token = bin2hex(random_bytes(32));

    echo json_encode([
    "success" => true,
    "data" => [
    "token" => $token,
    "user" => [
    "id" => $user['id'],
    "full_name" => $user['full_name'],
    "role" => $user['role'],
    "store_status" => $user['store_status'] // Table မှာ ဒါပါဖို့လိုမယ်
    ]
    ]
    ]);
  } else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid email or password."]);
  }
} else {
  http_response_code(400);
  echo json_encode(["message" => "Incomplete login data."]);
}
?>