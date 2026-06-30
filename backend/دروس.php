<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM دروس WHERE id = :id");
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
    }
} elseif (isset($_GET['all'])) {
    $stmt = $pdo->prepare("SELECT * FROM دروس");
    $stmt->execute();
    $rows = $stmt->fetchAll();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rows);
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad Request'));
}

// Handle POST request
if (isset($input['name']) && isset($input['description'])) {
    // Validate and sanitize input data
    if (empty($input['name']) || empty($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    $name = $pdo->quote($input['name']);
    $description = $pdo->quote($input['description']);
    
    // Insert data into database
    $stmt = $pdo->prepare("INSERT INTO دروس (name, description) VALUES ($name, $description)");
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Created successfully'));
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad Request'));
}

// Handle PUT request
if (isset($input['id']) && isset($input['name']) && isset($input['description'])) {
    // Validate and sanitize input data
    if (empty($input['name']) || empty($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    $id = $input['id'];
    $name = $pdo->quote($input['name']);
    $description = $pdo->quote($input['description']);
    
    // Update data in database
    $stmt = $pdo->prepare("UPDATE دروس SET name = $name, description = $description WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad Request'));
}

// Handle DELETE request
if (isset($_GET['id'])) {
    // Delete data from database
    $stmt = $pdo->prepare("DELETE FROM دروس WHERE id = :id");
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Bad Request'));
}
?>