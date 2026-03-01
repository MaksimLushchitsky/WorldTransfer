<?php

session_start();

use App\Model\Database;
use App\Model\Mail;
use Repository\BookingRepository;
use Repository\DriverRepository;
use Repository\UserRepository;

require_once '../app/Model/Database.php';
require_once '../app/Repository/UserRepository.php';
require_once '../app/Repository/BookingRepository.php';
require_once '../app/Repository/DriverRepository.php';
require_once '../app/Model/Mail.php';

$db = new Database();
$userRepo = new UserRepository($db);
$bookingRepository = new BookingRepository($db);
$driverRepository = new DriverRepository($db);
$mailClass = new Mail();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = $userRepo->getUserById($_SESSION['user_id']);

if (!$user) {
    echo "<p>User not found.</p>";
    exit;
}

if (isset($_POST['route_id'], $_POST['passengers_count'])) {
    $route_id = (int)$_POST['route_id'];
    $passengers_count = (int)$_POST['passengers_count'];
    $user_id = $user['id'];

    if ($user['role'] === 'Agency' && isset($_POST['user_id'])) {
        $user_id = (int)$_POST['user_id'];
    }

    $query = "SELECT ar.*, v.tariff 
              FROM available_routes ar 
              JOIN vehicles v ON ar.vehicle_id = v.id 
              WHERE ar.id = :route_id";
    $stmt = $db->getConnection()->prepare($query);
    $stmt->bindValue(':route_id', $route_id, PDO::PARAM_INT);

    try {
        $stmt->execute();
        $route = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$route) {
            echo "<p>Route not found.</p>";
            exit;
        }

        $total_price = $route['route_price'] * $route['tariff'] * $passengers_count;

        $driver_id = $driverRepository->getRandomDriver();

        if ($driver_id === null) {
            echo "<p>No available drivers for booking.</p>";
            exit;
        }

        $bookingRepository->saveBooking($user_id, $route_id, $driver_id, $total_price, $passengers_count);

        $mailClass->sendConfirmationEmail($user['email'], $route['start'], $route['destination'], $route['pick_up_time'], $total_price);

        header('Location: booking_success.php');
        exit;
    } catch (PDOException $e) {
        error_log("Error while fetching route: " . $e->getMessage());
        echo "<p>An error occurred while processing the request.</p>";
        exit;
    }
} else {
    echo "<p>Unable to create booking, route not selected or passengers count not provided.</p>";
    exit;
}
