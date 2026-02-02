<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    $query = "SELECT * FROM products ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($products);
}
elseif ($method == 'POST') {
    session_start();
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(["message" => "Unauthorized"]);
        exit;
    }

    $title = $_POST['title'] ?? '';
    $price = $_POST['price'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $description = $_POST['description'] ?? '';
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($price) || empty($phone)) {
        echo json_encode(["message" => "Tafadhali jaza taarifa zote muhimu."]);
        exit;
    }

    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../uploads/images/";
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = "../uploads/images/" . $file_name;
        }
    }

    $query = "INSERT INTO products (user_id, title, description, price, image_url, phone_number) VALUES (:user_id, :title, :description, :price, :image_url, :phone)";
    $stmt = $db->prepare($query);
    $stmt->execute([$user_id, $title, $description, $price, $image_url, $phone]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(["message" => "Bidhaa imewekwa kikamilifu."]);
    } else {
        echo json_encode(["message" => "Imeshindikana kuweka bidhaa."]);
    }
}
?>
