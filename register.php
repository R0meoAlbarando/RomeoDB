<?php
session_start();
require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->conn;

    // Collect form data
    $name = $conn->real_escape_string($_POST['name']);
    $age = $conn->real_escape_string($_POST['age']);
    $birthday = $conn->real_escape_string($_POST['birthday']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $email = $conn->real_escape_string($_POST['email']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $gender = $conn->real_escape_string($_POST['gender']);
    $civil_status = $conn->real_escape_string($_POST['status']);

    // Insert user into database
    $sql = "INSERT INTO users (name, age, birthday, phone, address, email, username, password, gender, civil_status) 
            VALUES ('$name', '$age', '$birthday', '$phone', '$address', '$email', '$username', '$password', '$gender', '$civil_status')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_message'] = "Registration successful! Please sign in.";
        header("Location: signin.php");
        exit();
    } else {
        $error_message = "Error: " . $sql . "<br>" . $conn->error;
    }

    $db->closeConnection();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/register.css">
    <title>Registration</title>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>Note<span>It!</span></h1>
                <div class="navbar">
                    <ul>
                        <li><a href="index.php">HOME</a></li>
                        <li><a class="active" href="register.php">REGISTER</a></li>
                        <li><a href="signin.php">SIGN IN</a></li>
                    </ul>
                </div>
            </div>
            <div class="contain">
                <div class="details">
                    <?php if(isset($error_message)): ?>
                        <div class="error-message"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    <form class="line1" method="POST" action="register.php">
                        <h1>Registration Form</h1>
                        <div class="form-columns">
                            <div class="form-column">
                                <label for="name">Name</label>
                                <input type="text" id="name" name="name" placeholder="Enter Your Name.." required>
                                
                                <label for="age">Age</label>
                                <input type="number" id="age" name="age" placeholder="Enter Your Age.." required>
                                
                                <label for="birthday">Birthday</label>
                                <input type="date" id="birthday" name="birthday" required>
                                
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="Enter Your Phone Number.." required>
                                
                                <label for="address">Address</label>
                                <input type="text" id="address" name="address" placeholder="Enter Your Address.." required>
                            </div>
                            
                            <div class="form-column">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="Enter Your Email Address.." required>
                                
                                <label for="username">Username</label>
                                <input type="text" id="username" name="username" placeholder="Enter Your Username.." required>
                                
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" placeholder="Enter Your Password.." required>
                                
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" required>
                                    <option value="">Choose Your Gender..</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="LGBTQA">LGBTQA</option>
                                </select>
                                
                                <label for="status">Civil Status</label>
                                <select id="status" name="status" required>
                                    <option value="">Choose Your Status..</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Divorce">Divorce</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="button-container">
                            <button type="submit" class="button">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>