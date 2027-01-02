<?php

declare(strict_types=1);

require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/services/centralbank.php';
require_once __DIR__ . '/services/rooms.php';
require_once __DIR__ . '/services/features.php';
require_once __DIR__ . '/services/bookings.php';

$rooms = getRooms($pdo);

foreach ($rooms as $room) { ?>
    <article>
        <h2><?php echo $room["name"]; ?></h2>
        <p><?php echo $room["category"]; ?></p>
        <p><?php echo $room["price"]; ?></p>
        <p><?php echo $room["description"]; ?></p>
    </article>
<?php
}

$featureOptions = getFeatureOptions($pdo);
