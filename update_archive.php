<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

// Check if required parameters are set
if (!isset($_POST['note_id']) || !isset($_POST['action'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

$db = new Database();
$conn = $db->conn;

$note_id = $conn->real_escape_string($_POST['note_id']);
$action = $conn->real_escape_string($_POST['action']);
$user_id = $_SESSION['user_id'];

// Verify the note belongs to the current user
$verify_query = "SELECT id FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
$verify_result = $conn->query($verify_query);

if ($verify_result->num_rows === 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Note not found or unauthorized access']);
    exit();
}

// Perform the requested action
if ($action === 'archive') {
    // Archive the note (set is_archived = 1)
    $update_query = "UPDATE notes SET is_archived = 1 WHERE id = '$note_id' AND user_id = '$user_id'";
} elseif ($action === 'unarchive') {
    // Unarchive the note (set is_archived = 0)
    $update_query = "UPDATE notes SET is_archived = 0 WHERE id = '$note_id' AND user_id = '$user_id'";
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit();
}

// Execute the update query
if ($conn->query($update_query)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Note status updated successfully']);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error updating note: ' . $conn->error]);
}

$conn->close();
?>