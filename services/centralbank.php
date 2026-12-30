<?php

declare(strict_types=1);

use GuzzleHttp\Client;

function getCentralbankClient()
{
    $client = new Client([
        'base_uri' => 'https://yrgopelago.se/centralbank/',
    ]);

    return $client;
}

function getIslandFeatures()
{
    $client = getCentralbankClient();

    $response = $client->request('POST', 'islandFeatures', [
        "form_params" => [
            "user" => $_ENV['API_USER'],
            "api_key" => $_ENV['API_KEY']
        ]
    ]);

    return json_decode($response->getBody()->getContents(), true);
}
