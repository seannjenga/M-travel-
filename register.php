<?php
require_once 'config.php';

// If already logged in, redirect to home
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $username = strtolower($username);
    $email = trim($_POST['email'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif (!empty($phone_number) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $phone_number)) {
        $error = 'Invalid phone number format. Please enter a valid phone number.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        $conn = getDBConnection();
        
        // Check if username exists
        $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users WHERE LOWER(username) = LOWER(?)");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($cnt_user);
        $stmt->fetch();
        $stmt->close();
        
        if ($cnt_user > 0) {
            $error = 'Username is already taken.';
        } else {
            // Check if email exists
            $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($cnt_email);
            $stmt->fetch();
            $stmt->close();
            
            if ($cnt_email > 0) {
                $error = 'Email is already registered.';
            } else {
                // Check if phone number exists (if provided)
                if (!empty($phone_number)) {
                    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users WHERE phone_number = ?");
                    $stmt->bind_param("s", $phone_number);
                    $stmt->execute();
                    $stmt->bind_result($cnt_phone);
                    $stmt->fetch();
                    $stmt->close();
                    
                    if ($cnt_phone > 0) {
                        $error = 'Phone number is already registered.';
                    }
                }
                
                if (empty($error)) {
                    // Insert new user
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Use NULL for empty phone number to avoid duplicate key error
                    $phone_value = !empty($phone_number) ? $phone_number : NULL;
                    
                    $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, phone_number, password) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $full_name, $username, $email, $phone_value, $hashed_password);
                    
                    if ($stmt->execute()) {
                        // Registration successful, redirect to login page
                        $stmt->close();
                        $conn->close();
                        header('Location: login.php?registered=1');
                        exit();
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                    $stmt->close();
                }
            }
        }
        $conn->close();
    }
}

// If there's an error, redirect back to registration with error message
if (!empty($error)) {
    header('Location: registration.php?error=' . urlencode($error));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - M-Travel Bus and Travel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-container">
            <h1>M-Travel Bus and Travel</h1>
            <h2>Create New Account</h2>
            <?php if (isset($_GET['error'])): ?>
                <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required autofocus>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password (min 6 characters)</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                <button type="submit" class="btn btn-primary">Sign Up</button>
            </form>
            <p class="info-text">
                Already have an account? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Log In here</a>
            </p>
        </div>
    </div>
</body>
</html>
