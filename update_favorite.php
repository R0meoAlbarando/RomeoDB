<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$db = new Database();
$conn = $db->conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['note_id']) && isset($_POST['action'])) {
    $user_id = $_SESSION['user_id'];
    $note_id = $conn->real_escape_string($_POST['note_id']);
    $action = $conn->real_escape_string($_POST['action']);
    
    // Ensure note belongs to user
    $check_query = "SELECT id FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
    $check_result = $conn->query($check_query);
    
    if ($check_result->num_rows > 0) {
        // Update favorite status
        $is_favorite = ($action === 'favorite') ? 1 : 0;
        $update_query = "UPDATE notes SET is_favorite = '$is_favorite' WHERE id = '$note_id'";
        
        if ($conn->query($update_query)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Note updated successfully']);
        } else {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Failed to update note: ' . $conn->error]);
        }
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Note not found or access denied']);
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>