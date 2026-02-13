<?php
/**
 * Database Configuration File
 * 
 * This file handles the database connection for the Task Management API.
 * Update the credentials according to your MySQL server settings.
 */

// Database credentials - UPDATE THESE WITH YOUR ACTUAL VALUES
define('DB_HOST', 'localhost');          // Database host (usually 'localhost')
define('DB_USER', 'root');      // Your MySQL username
define('DB_PASS', '');      // Your MySQL password
define('DB_NAME', 'task_db');            // Database name

/**
 * Get database connection
 * 
 * @return mysqli Database connection object
 * @throws Exception if connection fails
 */
function getDbConnection() {
    // Create connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        // Return JSON error instead of dying
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Database connection failed'
        ]);
        exit();
    }
    
    // Set charset to utf8 to handle special characters
    $conn->set_charset("utf8");
    
    return $conn;
}

/**
 * Send JSON response and exit
 * 
 * @param bool $success Whether the operation was successful
 * @param mixed $data Data to return (can be array, object, etc.)
 * @param string $error Error message (if applicable)
 * @param int $httpCode HTTP status code (default 200)
 */
function sendJsonResponse($success, $data = null, $error = null, $httpCode = 200) {
    header('Content-Type: application/json');
    http_response_code($httpCode);
    
    $response = ['success' => $success];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    if ($error !== null) {
        $response['error'] = $error;
    }
    
    echo json_encode($response);
    exit();
}
?>
