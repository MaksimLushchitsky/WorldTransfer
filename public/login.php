<?php

session_start();

use App\Model\Database;
use Repository\UserRepository;

require_once '../app/Model/Database.php';
require_once '../app/Repository/UserRepository.php';

$db = new Database();
$userRepository = new UserRepository($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $userRepository->loginUser($email, $password);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: dashboard.php');
        exit();
    } else {
        echo "<p class='error'>Invalid email or password!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles/login.css">
</head>
<body>
<div class="login-container">
    <form method="POST" class="login-form">
        <h2>Login</h2>
        <?php if (!empty($error)) {
            echo "<p class='error'>$error</p>";
        } ?>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required placeholder="Enter email"
                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required placeholder="Enter password">
        </div>
        <button type="submit" class="btn-submit">Login</button>
    </form>
    <div class="register-link">
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>
</body>
</html>