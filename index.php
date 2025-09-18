<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css">
    <title>Home</title>
</head>
<body>
    <div class="wrap">
        <div class="container">
            <div class="header">
                <h1>Note<span>It!</span></h1>
                <div class="navbar">
                    <ul>
                        <li><a class="active" href="index.php">HOME</a></li>
                        <?php if (isset($_SESSION['user_id'])) { ?>
                        <li><a href="logout.php">LOGOUT</a></li>
                            <?php } else { ?>
                                <li><a href="register.php">REGISTER</a></li>
                                <li><a href="signin.php">SIGN IN</a></li>
                            <?php } ?>
                    </ul>
                </div>
            </div>
            <div class="content">
                <div class="image">
                    <img src="images/background.png" alt="logo">
                </div>
                <div class="content-logo">
                    <h1>Note<span>It!</span></h1>
                    <p>Meet NoteIt!, the modernized app that makes<br>
                        note-taking a breeze. Jot down ideas<br>
                        effortlessly, organize them with ease, and<br>
                        retrieve information lighting-fast. Its<br>
                        formatting options and ideal<br>
                        sharing capabilities make NoteIt! an<br>
                        indispensable tool for maximizing your <br> 
                        efficiency.
                    </p>
                    <br>
                    <?php if(!isset($_SESSION['user_id'])): ?>
                        <button class="button"> <a href="signin.php" style="text-decoration: none;">Sign In</a></button>
                    <?php endif; ?>
                </div>    
            </div>
        </div>
    </div>
</body>
</html>