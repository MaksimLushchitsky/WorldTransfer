<?php

session_start();

use App\Model\Database;
use Repository\UserRepository;

require_once '../app/Model/Database.php';
require_once '../app/Model/User.php';
require_once '../app/Repository/UserRepository.php';

$db = new Database();
$userRepository = new UserRepository($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 4) {
        $error = "Password must be at least 4 characters long!";
    } else {
        if ($userRepository->registerUser($username, $email, $password, $role)) {
            header('Location: login.php');
            exit();
        } else {
            $error = "Registration error!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="styles/register.css">
</head>
<body>
<div class="register-container">
    <form method="POST" class="register-form">
        <h2>Registration</h2>
        <?php if (!empty($error)) {
            echo "<p class='error'>$error</p>";
        } ?>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required placeholder="Enter username"
                   value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required placeholder="Enter email"
                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required placeholder="Enter password">
        </div>
        <div class="form-group">
            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="Private User" <?php echo isset($role) && $role == 'Private User' ? 'selected' : ''; ?>>
                    Private User
                </option>
                <option value="Agency" <?php echo isset($role) && $role == 'Agency' ? 'selected' : ''; ?>>Agency
                </option>
            </select>
        </div>
        <button type="submit" class="btn-submit">Register</button>
    </form>
    <div class="login-link">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>
</body>
</html>