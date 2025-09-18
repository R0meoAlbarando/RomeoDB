<?php
session_start();
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->conn;

    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: allNotes.php");
            exit();
        } else {
            $error_message = "Invalid password";
        }
    } else {
        $error_message = "User not found";
    }

    $db->closeConnection();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/signin.css">
    <title>SignIn!</title>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>Note<span>It!</span></h1>
                <div class="navbar">
                    <ul>
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="register.php">REGISTER</a></li>
                        <li><a class="active" href="signin.php">SIGN IN</a></li>
                    </ul>
                </div>
            </div>
            <div class="content">
                <div class="textfield">
                    <h1><b class="note">Note<span class="it">It!</span></b></h1>

                    <?php if (isset($error_message)): ?>
                        <div class="error-message"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="success-message"><?php echo $_SESSION['success_message']; ?></div>
                        <?php unset($_SESSION['success_message']); ?>
                    <?php endif; ?>

                    <form method="POST" action="signin.php">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                        
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        
                        <div class="text1">
                            <div class="checkbox">   
                                <input type="checkbox" id="signin" name="signin" value="signin">    
                                <label for="signin">Remember Me</label>
                            </div>
                            <span class="right">Forgot Password?</span>
                        </div>
                        
                        <div>
                            <button type="submit">SIGN IN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>