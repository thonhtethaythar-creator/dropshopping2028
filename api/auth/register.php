<?php
// api/auth/register.php
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->full_name) && !empty($data->email) && !empty($data->password)) {
    // Check if email already exists
    $check_query = "SELECT id FROM users WHERE email = ? LIMIT 1";
    $stmt = $db->prepare($check_query);
    $stmt->execute([$data->email]);
    
    if($stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(["message" => "Email already registered."]);
    } else {
        $query = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        
        $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
        $role = !empty($data->role) ? $data->role : 'buyer';

        if($stmt->execute([$data->full_name, $data->email, $password_hash, $role])) {
            http_response_code(201);
            echo json_encode(["message" => "User registered successfully."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Unable to register user."]);
        }
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data."]);
}
?>