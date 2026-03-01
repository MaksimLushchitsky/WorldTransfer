<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

/**
 * Model Booking
 *
 * @property int $id
 * @property DateTimeImmutable $booking_date_time
 * @property int $total_price
 * @property int $passengers_count
 */
class Booking
{
    private Database $db;
    private DateTimeImmutable $booking_date_time;
    private int $total_price;
    private int $passengers_count;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getBookingDate(): DateTimeImmutable
    {
        return $this->booking_date_time;
    }

    public function setBookingDate(DateTimeImmutable $booking_date_time): Booking
    {
        $this->booking_date_time = $booking_date_time;

        return $this;
    }

    public function getTotalPrice(): int
    {
        return $this->total_price;
    }

    public function setTotalPrice(int $total_price): Booking
    {
        $this->total_price = $total_price;

        return $this;
    }

    public function getPassengerCount(): int
    {
        return $this->passengers_count;
    }

    public function setPassengerCount(int $passengers_count): Booking
    {
        $this->passengers_count = $passengers_count;

        return $this;
    }
}
