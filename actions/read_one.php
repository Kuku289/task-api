<?php
/**
 * Read One Task Endpoint
 * 
 * Retrieves a single task by its ID.
 * 
 * Method: GET
 * URL: /actions/read_one.php?id=1
 * Parameters: id (required)
 * 
 * Success Response:
 * {
 *   "success": true,
 *   "data": {"id": 1, "title": "Task 1", "description": "...", "status": "pending", "created_at": "..."}
 * }
 * 
 * Error Response (not found):
 * {
 *   "success": false,
 *   "error": "not found"
 * }
 */

// Include database configuration
require_once '../config/database.php';

// Set response header to JSON
header('Content-Type: application/json');

// Check if ID parameter is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    sendJsonResponse(false, null, 'missing required parameter: id', 400);
}

// Get and validate ID
$id = intval($_GET['id']);

if ($id <= 0) {
    sendJsonResponse(false, null, 'invalid id', 400);
}

// Get database connection
$conn = getDbConnection();

// Prepare SQL query with prepared statement (prevents SQL injection)
$stmt = $conn->prepare("SELECT id, title, description, status, created_at FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);

// Execute query
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();
    sendJsonResponse(false, null, 'Database query failed', 500);
}

// Get result
$result = $stmt->get_result();

// Check if task was found
if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    sendJsonResponse(false, null, 'not found', 404);
}

// Fetch task data
$task = $result->fetch_assoc();

// Close connections
$stmt->close();
$conn->close();

// Send success response
sendJsonResponse(true, $task);
?>
