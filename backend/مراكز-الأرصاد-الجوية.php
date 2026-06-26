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

// Define table name
$table_name = 'مراكز الأرصاد الجوية';

// Define columns
$columns = array('id', 'name', 'location');

// Define validation rules
$validation_rules = array(
    'name' => 'required',
    'location' => 'required'
);

// Validate input data
foreach ($validation_rules as $column => $rule) {
    if (!isset($input[$column]) || !$input[$column]) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
}

// Sanitize input data
foreach ($columns as $column) {
    $input[$column] = filter_var($input[$column], FILTER_SANITIZE_STRING);
}

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    // Select all records
    $stmt = $pdo->prepare("SELECT * FROM $table_name");
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    // Select one record
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare("SELECT * FROM $table_name WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($record) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($record);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Record not found'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_count') {
    // Select count of records
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM $table_name");
    $stmt->execute();
    $count = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($count);
}

// Handle POST request
if (isset($_POST['action']) && $_POST['action'] == 'create') {
    // Insert new record
    $stmt = $pdo->prepare("INSERT INTO $table_name (name, location) VALUES (:name, :location)");
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':location', $input['location']);
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error creating record'));
    }
}

// Handle PUT request
if (isset($_PUT['action']) && $_PUT['action'] == 'update') {
    // Update existing record
    $id = filter_var($_PUT['id'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare("UPDATE $table_name SET name = :name, location = :location WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':location', $input['location']);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error updating record'));
    }
}

// Handle DELETE request
if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete') {
    // Delete existing record
    $id = filter_var($_DELETE['id'], FILTER_SANITIZE_NUMBER_INT);
    $stmt = $pdo->prepare("DELETE FROM $table_name WHERE id = :id");
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Error deleting record'));
    }
}

// Check user role for edits/deletions
if (isset($_GET['action']) && in_array($_GET['action'], array('update', 'delete'))) {
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Output processing
http_response_code(200);
header('Content-Type: application/json');
echo json_encode(array('message' => 'Success'));



// Helper functions
function get_input() {
    return json_decode(file_get_contents('php://input'), true);
}

function get_post() {
    return $_POST;
}

function get_put() {
    return $_PUT;
}

function get_delete() {
    return $_DELETE;
}

function get_get() {
    return $_GET;
}

// Update the above code to use these helper functions