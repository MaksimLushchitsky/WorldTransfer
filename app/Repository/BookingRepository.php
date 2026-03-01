<?php

namespace Repository;

use App\Model\Database;
use PDO;

class BookingRepository
{
    private $pdo;

    public function __construct(Database $db)
    {
        $this->pdo = $db->getConnection();
    }

    public function saveBooking($userId, $routeId, $driverId, $totalPrice, $passengersCount)
    {
        $query = "INSERT INTO bookings (user_id, route_id, driver_id, total_price, passengers_count) 
                  VALUES (:user_id, :route_id, :driver_id, :total_price, :passengers_count)";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':route_id', $routeId, PDO::PARAM_INT);
        $stmt->bindValue(':driver_id', $driverId, PDO::PARAM_INT);
        $stmt->bindValue(':total_price', $totalPrice, PDO::PARAM_STR);
        $stmt->bindValue(':passengers_count', $passengersCount, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getBookingsByUserId($userId)
    {
        $query = "SELECT * FROM bookings WHERE user_id = :user_id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllBookings()
    {
        $stmt = $this->pdo->query("SELECT * FROM bookings");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}