<?php

session_start();

use App\Model\Database;
use App\Model\User;
use Repository\UserRepository;

require_once '../app/Model/Database.php';
require_once '../app/Model/User.php';
require_once '../app/Model/Booking.php';
require_once '../app/Repository/UserRepository.php';

$db = new Database();
$user = new User($db);
$userRepository = new UserRepository($db);

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = $userRepository->getUserById($_SESSION['user_id']);

if (!$user) {
    echo "<p>User not found.</p>";
    exit;
}

$route = null;
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start'], $_POST['destination'], $_POST['pick_up_time'])) {
    $start = filter_var(trim($_POST['start']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $destination = filter_var(trim($_POST['destination']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $pick_up_time = trim($_POST['pick_up_time']);

    if (empty($start) || empty($destination) || empty($pick_up_time)) {
        $message = "Please fill in all fields.";
    } else {
        $query = "SELECT * FROM available_routes WHERE start = :start AND destination = :destination AND pick_up_time = :pick_up_time";
        $stmt = $db->getConnection()->prepare($query);

        $stmt->bindValue(':start', $start, PDO::PARAM_STR);
        $stmt->bindValue(':destination', $destination, PDO::PARAM_STR);
        $stmt->bindValue(':pick_up_time', $pick_up_time, PDO::PARAM_STR);

        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) > 0) {
            $route = $result[0];
        } else {
            $message = "Routes not found for the selected points and time.";
        }
    }
}

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/dashboard.css">
    <title>Dashboard</title>
</head>
<body>

<form method="POST" action="" class="logout-form">
    <button type="submit" name="logout" class="btn-logout">Log out</button>
</form>

<div class="dashboard-header">
    <h1>Welcome, <?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>!</h1>
    <h2>Route Search</h2>
</div>

<form method="POST">
    <label for="start">Start of the route:</label>
    <select id="start" name="start" required>
        <option value="">Select start point</option>
        <option value="50670 Cologne, Hansaring 115">50670 Cologne, Hansaring 115</option>
        <option value="Airport Cologne/Bonn">Airport Cologne/Bonn</option>
        <option value="Airport Düsseldorf">Airport Düsseldorf</option>
        <option value="53332 Bornheim, Hauptweg 2">53332 Bornheim, Hauptweg 2</option>
        <option value="Cologne Main Station">Cologne Main Station</option>
        <option value="Düsseldorf Main Station">Düsseldorf Main Station</option>
    </select><br><br>

    <label for="destination">Destination:</label>
    <select id="destination" name="destination" required>
        <option value="">Select destination point</option>
        <option value="50670 Cologne, Hansaring 115">50670 Cologne, Hansaring 115</option>
        <option value="Airport Cologne/Bonn">Airport Cologne/Bonn</option>
        <option value="Airport Düsseldorf">Airport Düsseldorf</option>
        <option value="53332 Bornheim, Hauptweg 2">53332 Bornheim, Hauptweg 2</option>
        <option value="Cologne Main Station">Cologne Main Station</option>
        <option value="Düsseldorf Main Station">Düsseldorf Main Station</option>
    </select><br><br>

    <label for="pick_up_time">Pick-up time:</label>
    <input type="datetime-local" id="pick_up_time" name="pick_up_time" required><br><br>

    <button type="submit">Search</button>
</form>

<?php if (isset($message)) { echo "<p>$message</p>"; } ?>

<?php if ($route): ?>
    <div class="route-details">
        <h3>Route found:</h3>
        <p>Start: <?php echo htmlspecialchars($route['start'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Destination: <?php echo htmlspecialchars($route['destination'], ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Price: <?php echo htmlspecialchars($route['route_price'], ENT_QUOTES, 'UTF-8'); ?> EUR</p>

        <form action="book_route.php" method="POST" class="book-transfer">
            <input type="hidden" name="route_id" value="<?php echo htmlspecialchars($route['id'], ENT_QUOTES, 'UTF-8'); ?>">

            <label for="passengers_count">Number of passengers:</label>
            <input type="number" id="passengers_count" name="passengers_count" min="1" required><br><br>

            <?php if ($user['role'] === 'Agency'): ?>
                <!-- Field to select a user, if the role is Agency -->
                <label for="user_id">Select a user:</label>
                <select id="user_id" name="user_id" required>
                    <option value="">Select a user</option>
                    <?php
                    $stmt = $db->getConnection()->prepare("SELECT id, username FROM users WHERE id != :user_id");
                    $stmt->bindValue(':user_id', $user['id'], PDO::PARAM_INT);
                    $stmt->execute();
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($users as $u) {
                        echo "<option value='" . htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') . "</option>";
                    }
                    ?>
                </select><br><br>
            <?php endif; ?>

            <button type="submit">Book</button>
        </form>
    </div>
<?php endif; ?>
</body>
</html>