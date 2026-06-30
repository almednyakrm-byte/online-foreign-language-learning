<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    try {
        // Prepare SQL query to select all rows from 'معلمين' table
        $stmt = $pdo->prepare("SELECT * FROM معلمين");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return HTTP response with application/json Content-Type header and 200 OK status code
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($rows);
    } catch (PDOException $e) {
        // Return HTTP response with 500 Internal Server Error status code
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    try {
        // Validate input data
        if (!isset($input['id']) || !is_numeric($input['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Prepare SQL query to select one row from 'معلمين' table by ID
        $stmt = $pdo->prepare("SELECT * FROM معلمين WHERE id = :id");
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Return HTTP response with application/json Content-Type header and 200 OK status code
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($row);
    } catch (PDOException $e) {
        // Return HTTP response with 500 Internal Server Error status code
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'get_by_name') {
    try {
        // Validate input data
        if (!isset($input['name']) || empty($input['name'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Prepare SQL query to select one row from 'معلمين' table by name
        $stmt = $pdo->prepare("SELECT * FROM معلمين WHERE name = :name");
        $stmt->bindParam(':name', $input['name']);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Return HTTP response with application/json Content-Type header and 200 OK status code
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($row);
    } catch (PDOException $e) {
        // Return HTTP response with 500 Internal Server Error status code
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    try {
        // Validate input data
        if (!isset($input['name']) || empty($input['name']) || !isset($input['email']) || empty($input['email'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Sanitize input data
        $input['name'] = htmlspecialchars($input['name']);
        $input['email'] = htmlspecialchars($input['email']);
        
        // Prepare SQL query to insert new row into 'معلمين' table
        $stmt = $pdo->prepare("INSERT INTO معلمين (name, email) VALUES (:name, :email)");
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':email', $input['email']);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header and 201 Created status code
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'New row created successfully'));
    } catch (PDOException $e) {
        // Return HTTP response with 500 Internal Server Error status code
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    try {
        // Validate input data
        if (!isset($input['id']) || !is_numeric($input['id']) || !isset($input['name']) || empty($input['name']) || !isset($input['email']) || empty($input['email'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Sanitize input data
        $input['name'] = htmlspecialchars($input['name']);
        $input['email'] = htmlspecialchars($input['email']);
        
        // Prepare SQL query to update existing row in 'معلمين' table
        $stmt = $pdo->prepare("UPDATE معلمين SET name = :name, email = :email WHERE id = :id");
        $stmt->bindParam(':id', $input['id']);
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':email', $input['email']);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header and 200 OK status code
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Row updated successfully'));
    } catch (PDOException $e) {
        // Return HTTP response with 500 Internal Server Error status code
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    try {
        // Validate input data
        if (!isset($input['id']) || !is_numeric($input['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input'));
            exit;
        }
        
        // Prepare SQL query to delete row from 'معلمين' table
        $stmt = $pdo->prepare("DELETE FROM معلمين WHERE id = :id");
        $stmt->bindParam(':id', $input['id']);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header and 200 OK status code
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Row deleted successfully'));
    } catch (PDOException $e) {
        // Return HTTP response with 500 Internal Server Error status code
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}