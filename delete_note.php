<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

// Check if note ID is provided
if (isset($_GET['id'])) {
    $note_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    $db = new Database();
    $conn = $db->conn;
    
    // Secure against SQL injection
    $note_id = $conn->real_escape_string($note_id);
    
    // First verify this note belongs to the current user
    $verify_query = "SELECT * FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
    $verify_result = $conn->query($verify_query);
    
    if ($verify_result->num_rows > 0) {
        // Delete the note
        $delete_query = "DELETE FROM notes WHERE id = '$note_id'";
        
        if ($conn->query($delete_query) === TRUE) {
            // Redirect back to all notes page
            header("Location: allNotes.php");
            exit();
        } else {
            echo "Error deleting note: " . $conn->error;
        }
    } else {
        // Note doesn't belong to this user or doesn't exist
        echo "Access denied or note not found.";
    }
} else {
    // No note ID provided
    header("Location: allNotes.php");
    exit();
}
?>