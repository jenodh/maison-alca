<?php

declare(strict_types=1);

function getFeatureOptions(PDO $pdo): array
{
    $query = "SELECT feature_options.id AS option_id, feature_options.feature_id, feature_options.tier, feature_options.option_name, feature_options.price, features.category_name FROM feature_options JOIN features ON feature_options.feature_id = features.id";
    $statement = $pdo->prepare($query);
    $statement->execute();

    $featureOptions = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $featureOptions;
}
