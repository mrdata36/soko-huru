<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));
$action = $_GET['action'] ?? '';

if ($action == 'register' && !empty($data->username) && !empty($data->password) && !empty($data->email)) {
    $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $db->prepare($query);
    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
    
    $stmt->bindParam(":username", $data->username);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":password", $password_hash);

    try {
        if($stmt->execute()) {
            echo json_encode(["message" => "User registered successfully."]);
        }
    } catch (PDOException $e) {
        // Check for unique constraint violation (PostgreSQL code 23505)
        if ($e->getCode() == '23505') {
            echo json_encode(["message" => "Username or Email already exists."]);
        } else {
            echo json_encode(["message" => "Registration failed: " . $e->getMessage()]);
        }
    }
} 
elseif ($action == 'login' && !empty($data->email) && !empty($data->password)) {
    $query = "SELECT id, username, password FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":email", $data->email);
    $stmt->execute();
    
    if($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if(password_verify($data->password, $row['password'])) {
            session_start();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            echo json_encode(["message" => "Login successful", "user_id" => $row['id'], "username" => $row['username']]);
        } else {
            echo json_encode(["message" => "Invalid password."]);
        }
    } else {
        echo json_encode(["message" => "User not found."]);
    }
}
elseif ($action == 'logout') {
    session_start();
    session_destroy();
    echo json_encode(["message" => "Logged out successfully"]);
}
?>
