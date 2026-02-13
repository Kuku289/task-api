<?php
/**
 * Update Task Endpoint
 * 
 * Updates an existing task in the database.
 * 
 * Method: POST
 * URL: /actions/update.php
 * Parameters: 
 *   - id (required)
 *   - title (optional)
 *   - description (optional)
 *   - status (optional)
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

// Check if ID is provided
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

// Build UPDATE query dynamically based on provided fields
$updateFields = [];
$params = [];
$types = '';

if (isset($_POST['title']) && !empty(trim($_POST['title']))) {
    $updateFields[] = "title = ?";
    $params[] = trim($_POST['title']);
    $types .= 's';
}

if (isset($_POST['description'])) {
    $updateFields[] = "description = ?";
    $params[] = trim($_POST['description']);
    $types .= 's';
}

if (isset($_POST['status']) && !empty(trim($_POST['status']))) {
    $status = trim($_POST['status']);
    // Validate status
    $allowedStatuses = ['pending', 'in_progress', 'completed'];
    if (!in_array($status, $allowedStatuses)) {
        $conn->close();
        sendJsonResponse(false, null, 'invalid status value', 400);
    }
    $updateFields[] = "status = ?";
    $params[] = $status;
    $types .= 's';
}

// Check if at least one field is being updated
if (empty($updateFields)) {
    $conn->close();
    sendJsonResponse(false, null, 'no fields to update', 400);
}

// Add ID to params
$params[] = $id;
$types .= 'i';

// Prepare UPDATE query
$sql = "UPDATE tasks SET " . implode(", ", $updateFields) . " WHERE id = ?";
$stmt = $conn->prepare($sql);

// Bind parameters dynamically
$stmt->bind_param($types, ...$params);

// Execute query
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();
    sendJsonResponse(false, null, 'failed to update task', 500);
}

// Close connections
$stmt->close();
$conn->close();

// Send success response
sendJsonResponse(true);
?>
