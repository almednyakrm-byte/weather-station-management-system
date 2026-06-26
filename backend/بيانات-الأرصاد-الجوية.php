<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin for edits/deletions
if (in_array($userRole, array('guest', 'user')) && (isset($_POST['action']) && in_array($_POST['action'], array('edit', 'delete')))) {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get') {
    // Validate and sanitize input
    $limit = isset($inputData['limit']) ? (int)$inputData['limit'] : 10;
    $offset = isset($inputData['offset']) ? (int)$inputData['offset'] : 0;

    // SQL query
    $sql = "SELECT * FROM بيانات_الأرصاد_الجوية LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Output processing
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getById') {
    // Validate and sanitize input
    $id = isset($inputData['id']) ? (int)$inputData['id'] : 0;

    // SQL query
    $sql = "SELECT * FROM بيانات_الأرصاد_الجوية WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Output processing
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getAll') {
    // SQL query
    $sql = "SELECT * FROM بيانات_الأرصاد_الجوية";
    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
}

// Handle POST request
elseif (isset($_POST['action']) && $_POST['action'] == 'create') {
    // Validate and sanitize input
    $name = isset($inputData['name']) ? trim($inputData['name']) : '';
    $description = isset($inputData['description']) ? trim($inputData['description']) : '';

    // SQL query
    $sql = "INSERT INTO بيانات_الأرصاد_الجوية (name, description) VALUES (:name, :description)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->execute();

    // Output processing
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Data created successfully'));
}

// Handle PUT request
elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
    // Validate and sanitize input
    $id = isset($inputData['id']) ? (int)$inputData['id'] : 0;
    $name = isset($inputData['name']) ? trim($inputData['name']) : '';
    $description = isset($inputData['description']) ? trim($inputData['description']) : '';

    // SQL query
    $sql = "UPDATE بيانات_الأرصاد_الجوية SET name = :name, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->execute();

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Data updated successfully'));
}

// Handle DELETE request
elseif (isset($_POST['action']) && $_POST['action'] == 'delete') {
    // Validate and sanitize input
    $id = isset($inputData['id']) ? (int)$inputData['id'] : 0;

    // SQL query
    $sql = "DELETE FROM بيانات_الأرصاد_الجوية WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Data deleted successfully'));
}

// Handle unknown request
else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
}