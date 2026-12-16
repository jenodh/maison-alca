<?php

declare(strict_types=1);

return [
    "name" => "Maison d'Alca",
    "env" => $_ENV['APP_ENV'] ?? "production",
    "debug" => ($_ENV['APP_ENV'] ?? "production") === "development",
    "timezone" => "Europe/Stockholm",
];
