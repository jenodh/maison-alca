<?php

declare(strict_types=1);

function getRooms(PDO $pdo): array
{
    $query = "SELECT * FROM rooms";
    $statement = $pdo->prepare($query);
    $statement->execute();

    $rooms = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $rooms;
}
