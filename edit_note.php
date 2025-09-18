<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$db = new Database();
$conn = $db->conn;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $note_id = $conn->real_escape_string($_POST['note_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    // Ensure note belongs to user
    $check_query = "SELECT id FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
    $check_result = $conn->query($check_query);
    
    if ($check_result->num_rows > 0) {
        // Update note
        $update_query = "UPDATE notes SET title = '$title', content = '$content' WHERE id = '$note_id'";
        
        if ($conn->query($update_query)) {
            // Handle file attachment if present
            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
                $file_name = $_FILES['attachment']['name'];
                $file_size = $_FILES['attachment']['size'];
                $file_tmp = $_FILES['attachment']['tmp_name'];
                $file_type = $_FILES['attachment']['type'];
                
                // Create uploads directory if it doesn't exist
                $upload_dir = 'uploads/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                // Generate unique filename to prevent overwriting
                $file_path = $upload_dir . uniqid() . '_' . $file_name;
                
                // Move uploaded file to destination
                if (move_uploaded_file($file_tmp, $file_path)) {
                    // Insert attachment info into database
                    $safe_filename = $conn->real_escape_string($file_name);
                    $safe_filepath = $conn->real_escape_string($file_path);
                    
                    $attachment_query = "INSERT INTO attachments (note_id, filename, filepath, uploaded_at) 
                                        VALUES ('$note_id', '$safe_filename', '$safe_filepath', NOW())";
                    
                    if (!$conn->query($attachment_query)) {
                        // If attachment insertion fails, log the error (but continue with note update)
                        error_log("Failed to save attachment: " . $conn->error);
                    }
                }
            }
            
            header("Location: allNotes.php");
            exit();
        } else {
            echo "Error updating note: " . $conn->error;
        }
    } else {
        echo "Error: You don't have permission to edit this note.";
    }
}
?>