<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if ($input === null) {
    $input = $_POST;
}

// Validate input data
if (!isset($input['id']) && !isset($input['name']) && !isset($input['description'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    // Select all devices
    $stmt = $db->prepare('SELECT * FROM devices');
    $stmt->execute();
    $devices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($devices);
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    // Select device by id
    $stmt = $db->prepare('SELECT * FROM devices WHERE id = :id');
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $device = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($device) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($device);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Device not found'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_by_name') {
    // Select device by name
    $stmt = $db->prepare('SELECT * FROM devices WHERE name = :name');
    $stmt->bindParam(':name', $_GET['name']);
    $stmt->execute();
    $device = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($device) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($device);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Device not found'));
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Insert new device
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    $stmt = $db->prepare('INSERT INTO devices (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Device created successfully'));
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    // Update device
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('UPDATE devices SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Device updated successfully'));
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Delete device
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('DELETE FROM devices WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Device deleted successfully'));
}

// Close database connection
$db = null;