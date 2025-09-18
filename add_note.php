<?php
session_start();
require_once 'database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->conn;

    $user_id = $_SESSION['user_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    $sql = "INSERT INTO notes (user_id, title, content) VALUES ('$user_id', '$title', '$content')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Note added successfully!";
        header("Location: allNotes.php");
    } else {
        $_SESSION['error_message'] = "Error adding note: " . $conn->error;
        header("Location: allNotes.php");
    }

    $db->closeConnection();
    exit();
} else {
    header("Location: allNotes.php");
    exit();
}
?>