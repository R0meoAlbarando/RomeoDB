<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

if (!isset($_GET['id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Note ID not provided']);
    exit();
}

$db = new Database();
$conn = $db->conn;

$user_id = $_SESSION['user_id'];
$note_id = $conn->real_escape_string($_GET['id']);

// Fetch the note ensuring it belongs to the current user
$query = "SELECT * FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $note = $result->fetch_assoc();
    header('Content-Type: application/json');
    echo json_encode([
        'id' => $note['id'],
        'title' => $note['title'],
        'content' => $note['content'],
        'is_favorite' => $note['is_favorite'],
        'is_archived' => $note['is_archived']
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Note not found or access denied']);
}
?>