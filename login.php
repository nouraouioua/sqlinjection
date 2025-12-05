<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'vulnerable_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed. Make sure XAMPP is running and the database exists.',
        'error' => $conn->connect_error
    ]);
    exit();
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

try {
    $result = $conn->query($query);
    
    if ($result === false) {
        echo json_encode([
            'success' => false,
            'message' => 'SQL query failed',
            'error' => $conn->error,
            'query' => $query
        ]);
        exit();
    }
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'query' => $query
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username or password',
            'query' => $query
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred',
        'error' => $e->getMessage(),
        'query' => $query
    ]);
}

$conn->close();
?>
