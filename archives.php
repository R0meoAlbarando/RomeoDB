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

// Fetch user's archived notes
$user_id = $_SESSION['user_id'];
$notes_query = "SELECT * FROM notes WHERE user_id = '$user_id' AND is_archived = 1 ORDER BY created_at DESC";
$notes_result = $conn->query($notes_query);

// Fetch user details
$user_query = "SELECT name FROM users WHERE id = '$user_id'";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>NoteIt - Archives</title>
    <style>
        /* Dropdown menu styles - integrating with existing style.css */
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 140px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 1;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            transform: translateY(10px);
            opacity: 0;
        }
        
        .dropdown-content.show {
            display: block;
            transform: translateY(0);
            opacity: 1;
        }
        
        .dropdown-content a {
            color: #555;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .dropdown-content a:last-child {
            border-bottom: none;
        }
        
        .dropdown-content a:hover {
            background-color: #f9f9f9;
            color: #0aab85;
        }
        
        .menu-icon {
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .menu-icon:hover {
            transform: rotate(90deg);
        }
        
        /* Edit note modal styles to match add note modal */
        #edit-note-form {
            display: flex;
            flex-direction: column;
        }
        
        #edit-note-form input[type="text"],
        #edit-note-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
            transition: border-color 0.3s;
        }
        
        #edit-note-form input[type="text"]:focus,
        #edit-note-form textarea:focus {
            border-color: #0aab85;
            outline: none;
            box-shadow: 0 0 5px rgba(10, 171, 133, 0.2);
        }
        
        #edit-note-form textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        #edit-note-form button {
            background-color: #0aab85;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin-right: 10px;
            font-weight: bold;
        }
        
        #edit-note-form button:hover {
            background-color: #079272;
            transform: translateY(-2px);
        }
        
        #close-edit-modal {
            background-color: #f44336 !important;
        }
        
        #close-edit-modal:hover {
            background-color: #d32f2f !important;
        }
        
        /* Animation for dropdown menu */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .show {
            animation: fadeIn 0.3s ease forwards;
        }
        
        /* Favorite indicator */
        .favorite-indicator {
            color: gold;
            font-size: 14px;
            margin-left: 10px;
        }
        
        /* Archives page specific */
        .page-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            padding-left: 20px;
            padding-top: 20px;
        }
        
        .archived-badge {
            background-color: #f0f0f0;
            color: #777;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            margin-left: 10px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="sidebar">
                <h1>Note<span>It!</span></h1>
                <div class="navbar">
                    <ul>
                        <li><a href="allNotes.php"><img src="images/AllNotes.png" alt="" style="width:18px;height:18px;" />All Notes</a></li><br>
                        <li><a href="favorites.php"><img src="images/favorites.png" alt="" style="width:18px;height:18px;" />Favorites</a></li><br>
                        <li><a href="archives.php"><img src="images/archive.png" alt="" style="width:18px;height:18px;" />Archives</a></li><br>
                        <li><a href="logout.php"><img src="images/logout.png" alt="" style="width:18px;height:18px;" />Logout</a></li><br>
                    </ul>
                </div>
                <div class="great">
                    <div class="greatings">
                        <span>Hi <?php echo htmlspecialchars($user['name']); ?>!</span><br><span>Welcome Back.</span>
                    </div>
                </div>
            </div>
            <div class="flex-container">
                <div class="top-head">
                    <div class="actions">
                        <img class="logo-head" src="images/logo.png" alt="logo">
                        <input type="text" class="search" placeholder="Search">
                        <h2 class="page-title">Archives</h2>
                    </div>
                </div>
                <div class="grid-container">
                    <?php if ($notes_result->num_rows > 0): ?>
                        <?php while($note = $notes_result->fetch_assoc()): ?>
                            <div class="grid-item">
                                <h1>
                                    <?php echo htmlspecialchars($note['title']); ?>
                                    <?php if ($note['is_favorite'] == 1): ?>
                                        <span class="favorite-indicator">★</span>
                                    <?php endif; ?>
                                    <span class="archived-badge">Archived</span>
                                    <span class="dropdown">
                                        <img class="row-1 menu-icon" src="images/icons8-menu-24.png" alt="" onclick="toggleDropdown(<?php echo $note['id']; ?>)">
                                        <div id="dropdown-<?php echo $note['id']; ?>" class="dropdown-content">
                                            <a onclick="editNote(<?php echo $note['id']; ?>)">Edit</a>
                                            <a onclick="unarchiveNote(<?php echo $note['id']; ?>)">Unarchive</a>
                                            <?php if ($note['is_favorite'] == 1): ?>
                                                <a onclick="removeFromFavorites(<?php echo $note['id']; ?>)">Remove from Favorites</a>
                                            <?php endif; ?>
                                        </div>
                                    </span>
                                </h1>
                                <p><?php echo nl2br(htmlspecialchars($note['content'])); ?></p>
                                <h5><?php echo date('F d, Y', strtotime($note['created_at'])); ?></h5>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-notes">
                            <p>No archived notes found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Note Modal -->
    <div id="edit-note-modal" class="modal" style="display:none;">
        <div class="modal-content">
            <form id="edit-note-form" method="POST" action="edit_note.php">
                <input type="hidden" id="edit-note-id" name="note_id">
                <input type="text" id="edit-note-title" name="title" placeholder="Note Title" required>
                <textarea id="edit-note-content" name="content" placeholder="Note Content" required></textarea>
                <div class="button-container">
                    <button type="submit">Update Note</button>
                    <button type="button" id="close-edit-modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Show/hide dropdown menu when three dots are clicked
        function toggleDropdown(noteId) {
            var dropdown = document.getElementById("dropdown-" + noteId);
            dropdown.classList.toggle("show");
            
            // Close all other dropdowns
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.id !== "dropdown-" + noteId && openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
            
            // Prevent the event from bubbling up
            event.stopPropagation();
        }
        
        // Close dropdowns when clicking elsewhere on the page
        window.onclick = function(event) {
            if (!event.target.matches('.menu-icon')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
        
        // Function to edit note
        function editNote(noteId) {
            fetch('get_note.php?id=' + noteId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit-note-id').value = noteId;
                    document.getElementById('edit-note-title').value = data.title;
                    document.getElementById('edit-note-content').value = data.content;
                    document.getElementById('edit-note-modal').style.display = 'flex';
                })
                .catch(error => console.error('Error:', error));
        }
        
        // Function to unarchive note
        function unarchiveNote(noteId) {
            fetch('update_archive.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'note_id=' + noteId + '&action=unarchive'
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Note unarchived!');
                    // Remove the note from the archives view
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Function to add note to favorites
        function addToFavorites(noteId) {
            fetch('update_favorite.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'note_id=' + noteId + '&action=favorite'
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Note added to favorites!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Function to remove from favorites
        function removeFromFavorites(noteId) {
            fetch('update_favorite.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'note_id=' + noteId + '&action=unfavorite'
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Note removed from favorites!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Modal handling for editing notes
        document.getElementById('close-edit-modal').addEventListener('click', function() {
            document.getElementById('edit-note-modal').style.display = 'none';
        });

        // Close modal when clicking outside of it
        window.addEventListener('click', function(event) {
            var editModal = document.getElementById('edit-note-modal');
            
            if (event.target == editModal) {
                editModal.style.display = 'none';
            }
        });
    </script>
</body>
</html>