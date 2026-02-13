<?php
/**
 * Create Task Endpoint
 * 
 * Creates a new task in the database.
 * 
 * Method: POST
 * URL: /actions/create.php
 * Parameters: 
 *   - title (required)
 *   - description (optional)
 *   - status (optional, default: 'pending')
 * 
 * Success Response:
 * {
 *   "success": true,
 *   "data": {"id": 10}
 * }
 * 
 * Error Response:
 * {
 *   "success": false,
 *   "error": "missing required fields"
 * }
 */

// Include database configuration
require_once '../config/database.php';

// Set response header to JSON
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse(false, null, 'method not allowed', 405);
}

// Check if required fields are provided
if (!isset($_POST['title']) || empty(trim($_POST['title']))) {
    sendJsonResponse(false, null, 'missing required fields', 400);
}

// Get and sanitize input data
$title = trim($_POST['title']);
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$status = isset($_POST['status']) ? trim($_POST['status']) : 'pending';

// Validate status (must be one of the allowed values)
$allowedStatuses = ['pending', 'in_progress', 'completed'];
if (!in_array($status, $allowedStatuses)) {
    sendJsonResponse(false, null, 'invalid status value', 400);
}

// Get database connection
$conn = getDbConnection();

// Prepare SQL insert statement
$stmt = $conn->prepare("INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $title, $description, $status);

// Execute query
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();
    sendJsonResponse(false, null, 'failed to create task', 500);
}

// Get the ID of the newly created task
$newId = $conn->insert_id;

// Close connections
$stmt->close();
$conn->close();

// Send success response with new ID
sendJsonResponse(true, ['id' => $newId], null, 201);
?>
