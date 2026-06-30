<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define allowed roles for each operation
$allowedRoles = [
    'GET' => ['user'],
    'POST' => ['user'],
    'PUT' => ['admin'],
    'DELETE' => ['admin']
];

// Check if user has permission for the requested operation
if (isset($input['id']) && $input['action'] == 'edit') {
    $allowedRoles['PUT'] = ['admin'];
} elseif (isset($input['id']) && $input['action'] == 'delete') {
    $allowedRoles['DELETE'] = ['admin'];
}

if (!in_array($_SESSION['user_role'], $allowedRoles[$_SERVER['REQUEST_METHOD']])) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

// Validate input data
if (isset($input['name']) && !preg_match('/^[a-zA-Z ]+$/', $input['name'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid name']);
    exit;
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $stmt = $db->prepare('SELECT * FROM languages');
    $stmt->execute();
    $languages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($languages);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $db->prepare('INSERT INTO languages (name) VALUES (:name)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Language created successfully']);
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $stmt = $db->prepare('UPDATE languages SET name = :name WHERE id = :id');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Language updated successfully']);
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $stmt = $db->prepare('DELETE FROM languages WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Language deleted successfully']);
}

// Close database connection
$db = null;