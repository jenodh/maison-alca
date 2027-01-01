<?php

declare(strict_types=1);

// Set up project and database connection
require_once dirname(__DIR__) . '/config/init.php';
require_once dirname(__DIR__) . '/config/database.php';


// Insert feature categories
$categories = ["alca signatures", "media", "games"];

foreach ($categories as $categoryName) {
    $query = "SELECT id FROM features WHERE category_name = :category_name";

    $statement = $pdo->prepare($query);
    $statement->bindParam(":category_name", $categoryName, PDO::PARAM_STR);
    $statement->execute();

    $result = $statement->fetch();

    if ($result === false) {
        $query = "INSERT INTO features (category_name) VALUES (:category_name)";

        $statement = $pdo->prepare($query);
        $statement->bindParam(":category_name", $categoryName, PDO::PARAM_STR);
        $statement->execute();
    }
}

// Retrieve feature category IDs
$categoryName = "alca signatures";

$query = "SELECT id FROM features WHERE category_name = :category_name";

$statement = $pdo->prepare($query);
$statement->bindParam(":category_name", $categoryName, PDO::PARAM_STR);
$statement->execute();

$result = $statement->fetch();
$alcaSignaturesId = $result["id"];

$categoryName = "media";
$statement->execute();

$result = $statement->fetch();
$mediaId = $result["id"];

$categoryName = "games";
$statement->execute();

$result = $statement->fetch();
$gamesId = $result["id"];

// Insert feature options

$featureOptions = [
    [
        "feature_id" => $alcaSignaturesId,
        "tier" => "economy",
        "option_name" => "french countryside picnic",
        "price" => 3
    ],
    [
        "feature_id" => $alcaSignaturesId,
        "tier" => "basic",
        "option_name" => "pottery workshop",
        "price" => 6
    ],
    [
        "feature_id" => $alcaSignaturesId,
        "tier" => "premium",
        "option_name" => "guided wine tasting",
        "price" => 10
    ],
    [
        "feature_id" => $alcaSignaturesId,
        "tier" => "superior",
        "option_name" => "signature spa treatment",
        "price" => 14
    ],
    [
        "feature_id" => $mediaId,
        "tier" => "economy",
        "option_name" => "mp3 player",
        "price" => 2
    ],
    [
        "feature_id" => $mediaId,
        "tier" => "premium",
        "option_name" => "small cinema",
        "price" => 8
    ],
    [
        "feature_id" => $gamesId,
        "tier" => "economy",
        "option_name" => "yahtzee",
        "price" => 2
    ]
];

foreach ($featureOptions as $featureOption) {
    $featureId = $featureOption["feature_id"];
    $tier = $featureOption["tier"];
    $optionName = $featureOption["option_name"];
    $price = $featureOption["price"];

    $query = "SELECT id FROM feature_options WHERE feature_id = :feature_id AND tier = :tier AND option_name = :option_name";

    $statement = $pdo->prepare($query);

    $statement->bindParam(":feature_id", $featureId, PDO::PARAM_INT);
    $statement->bindParam(":tier", $tier, PDO::PARAM_STR);
    $statement->bindParam(":option_name", $optionName, PDO::PARAM_STR);

    $statement->execute();

    $result = $statement->fetch();

    if ($result === false) {
        $query = "INSERT INTO feature_options (feature_id, tier, option_name, price) VALUES (:feature_id, :tier, :option_name, :price)";

        $statement = $pdo->prepare($query);

        $statement->bindParam(":feature_id", $featureId, PDO::PARAM_INT);
        $statement->bindParam(":tier", $tier, PDO::PARAM_STR);
        $statement->bindParam(":option_name", $optionName, PDO::PARAM_STR);
        $statement->bindParam(":price", $price, PDO::PARAM_INT);

        $statement->execute();
    }
}
