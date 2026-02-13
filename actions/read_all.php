<?php
/**
 * Read All Tasks Endpoint
 * 
 * Retrieves all tasks from the database.
 * 
 * Method: GET
 * URL: /actions/read_all.php
 * 
 * Response Format:
 * {
 *   "success": true,
 *   "data": [
 *     {"id": 1, "title": "Task 1", "description": "...", "status": "pending", "created_at": "..."},
 *     {"id": 2, "title": "Task 2", "description": "...", "status": "completed", "created_at": "..."}
 *   ]
 * }
 */

// Include database configuration
require_once '../config/database.php';

// Set response header to JSON
header('Content-Type: application/json');

// Get database connection
$conn = getDbConnection();

// Prepare SQL query to get all tasks
$sql = "SELECT id, title, description, status, created_at FROM tasks ORDER BY id ASC";

// Execute query
$result = $conn->query($sql);

// Check if query was successful
if (!$result) {
    sendJsonResponse(false, null, 'Database query failed', 500);
}

// Fetch all results as associative array
$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}

// Close connection
$conn->close();

// Send success response with data
sendJsonResponse(true, $tasks);
?>
