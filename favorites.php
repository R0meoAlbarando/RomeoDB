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

// Fetch user's favorite notes
$user_id = $_SESSION['user_id'];
$notes_query = "SELECT * FROM notes WHERE user_id = '$user_id' AND is_favorite = 1 ORDER BY created_at DESC";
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
    <title>NoteIt - Favorites</title>
    <style>
        /* Dropdown menu styles - integrating with existing style.css */
        /* Notes grid layout */
.grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
    width: 100%;
}

.note-card {
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    padding: 20px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border-top: 4px solid #0aab85;
}

.note-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.12);
}

.note-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.note-title {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin: 0;
    padding-right: 30px;
    word-break: break-word;
    display: flex;
    align-items: center;
}

.favorite-indicator {
    color: gold;
    font-size: 18px;
    margin-left: 8px;
}

.note-content {
    color: #555;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 15px;
    flex-grow: 1;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 6;
    -webkit-box-orient: vertical;
}

.note-date {
    color: #888;
    font-size: 12px;
    margin: 0;
    text-align: right;
}

.note-actions {
    position: absolute;
    top: 15px;
    right: 15px;
}

/* Adjustments for existing dropdown menu */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    right: 0;
    top: 25px;
    min-width: 160px;
}

/* Empty state styling */
.no-notes {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
    background-color: white;
    border-radius: 12px;
    color: #555;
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
                        <li><a href="favorites.php" class="active"><img src="images/favorites.png" alt="" style="width:18px;height:18px;" />Favorites</a></li><br>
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
                    <h2 class="section-title">Favorite Notes</h2>
                        <input type="text" class="search" placeholder="Search">
                    </div>
                </div>
                <div class="grid-container">
    <?php if ($notes_result->num_rows > 0): ?>
        <?php while($note = $notes_result->fetch_assoc()): ?>
            <div class="note-card">
                <div class="note-header">
                    <h3 class="note-title">
                        <?php echo htmlspecialchars($note['title']); ?>
                        <span class="favorite-indicator">★</span>
                    </h3>
                </div>
                <div class="note-actions">
                    <span class="dropdown">
                        <img class="menu-icon" src="images/icons8-menu-24.png" alt="" onclick="toggleDropdown(<?php echo $note['id']; ?>)">
                        <div id="dropdown-<?php echo $note['id']; ?>" class="dropdown-content">
                            <a onclick="editNote(<?php echo $note['id']; ?>)">Edit</a>
                            <a onclick="removeFromFavorites(<?php echo $note['id']; ?>)">Remove from Favorites</a>
                        </div>
                    </span>
                </div>
                <div class="note-content">
                    <?php echo nl2br(htmlspecialchars($note['content'])); ?>
                </div>
                <p class="note-date"><?php echo date('F d, Y', strtotime($note['created_at'])); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-notes">
            <p>No favorite notes found. Add notes to favorites from the All Notes section.</p>
        </div>
    <?php endif; ?>
</div>
            </div>
        </div>
    </div>

    <!-- Add Note Modal -->
    <div id="add-note-modal" class="modal" style="display:none;">
        <div class="modal-content">
            <form id="add-note-form" method="POST" action="add_note.php">
                <input type="text" name="title" placeholder="Note Title" required>
                <textarea name="content" placeholder="Note Content" required></textarea>
                <div class="button-container">
                    <button type="submit">Save Note</button>
                    <button type="button" id="close-modal">Cancel</button>
                </div>
            </form>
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
        
        // Function to remove note from favorites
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
                    // Remove the note from the current view
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Function to archive note
        function archiveNote(noteId) {
            fetch('update_archive.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'note_id=' + noteId + '&action=archive'
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Note archived!');
                    // Remove the note from the current view
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Modal handling for adding notes
        document.getElementById('add-note-btn').addEventListener('click', function() {
            document.getElementById('add-note-modal').style.display = 'flex';
        });

        document.getElementById('close-modal').addEventListener('click', function() {
            document.getElementById('add-note-modal').style.display = 'none';
        });
        
        // Modal handling for editing notes
        document.getElementById('close-edit-modal').addEventListener('click', function() {
            document.getElementById('edit-note-modal').style.display = 'none';
        });

        // Close modal when clicking outside of it
        window.addEventListener('click', function(event) {
            var addModal = document.getElementById('add-note-modal');
            var editModal = document.getElementById('edit-note-modal');
            
            if (event.target == addModal) {
                addModal.style.display = 'none';
            }
            
            if (event.target == editModal) {
                editModal.style.display = 'none';
            }
        });
    </script>
</body>
</html>