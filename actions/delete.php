<?php
/**
 * Delete Task Endpoint
 * 
 * Deletes a task from the database.
 * 
 * Method: POST
 * URL: /actions/delete.php
 * Parameters: 
 *   - id (required)
 * 
 * Success Response:
 * {
 *   "success": true
 * }
 * 
 * Error Response:
 * {
 *   "success": false,
 *   "error": "not found"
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

// Check if ID parameter is provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
    sendJsonResponse(false, null, 'missing required parameter: id', 400);
}

// Get and validate ID
$id = intval($_POST['id']);

if ($id <= 0) {
    sendJsonResponse(false, null, 'invalid id', 400);
}

// Get database connection
$conn = getDbConnection();

// First, check if the task exists
$checkStmt = $conn->prepare("SELECT id FROM tasks WHERE id = ?");
$checkStmt->bind_param("i", $id);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows === 0) {
    $checkStmt->close();
    $conn->close();
    sendJsonResponse(false, null, 'not found', 404);
}
$checkStmt->close();

// Prepare DELETE statement
$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);

// Execute query
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();
    sendJsonResponse(false, null, 'failed to delete task', 500);
}

// Close connections
$stmt->close();
$conn->close();

// Send success response
sendJsonResponse(true);
?>
