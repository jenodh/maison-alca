<?php

declare(strict_types=1);

function createBooking(PDO $pdo, string $guestName, int $roomId, string $arrivalDate, string $departureDate): int
{
    $query = "INSERT INTO guests (name) VALUES (:name)";

    $statement = $pdo->prepare($query);
    $statement->bindParam(":name", $guestName, PDO::PARAM_STR);
    $statement->execute();

    $guestId = (int) $pdo->lastInsertId();

    $query = "INSERT INTO bookings (room_id, guest_id, arrival_date, departure_date) VALUES (:room_id, :guest_id, :arrival_date, :departure_date)";

    $statement = $pdo->prepare($query);

    $statement->bindParam(":room_id", $roomId, PDO::PARAM_INT);
    $statement->bindParam(":guest_id", $guestId, PDO::PARAM_INT);
    $statement->bindParam(":arrival_date", $arrivalDate, PDO::PARAM_STR);
    $statement->bindParam(":departure_date", $departureDate, PDO::PARAM_STR);

    $statement->execute();

    $bookingId = (int) $pdo->lastInsertId();
    return $bookingId;
}

function getBookings(PDO $pdo): array
{
    $query = "SELECT bookings.id, bookings.arrival_date, bookings.departure_date, guests.name AS guest_name, rooms.name AS room_name, rooms.category FROM bookings INNER JOIN guests ON bookings.guest_id = guests.id INNER JOIN rooms ON bookings.room_id = rooms.id";

    $statement = $pdo->prepare($query);
    $statement->execute();

    $bookings = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $bookings;
}
