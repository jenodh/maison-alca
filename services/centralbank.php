<?php

declare(strict_types=1);

use GuzzleHttp\Client;

// Create Centralbank Client
function getCentralbankClient()
{
    $client = new Client([
        'base_uri' => 'https://yrgopelago.se/centralbank/',
    ]);

    return $client;
}

// Handle Centralbank API requests
function centralbankRequest($endpoint, $params = [])
{
    $client = getCentralbankClient();
    $defaultParams = [
        "user" => $_ENV['API_USER'],
        "api_key" => $_ENV['API_KEY']
    ];

    $formParams = array_merge($defaultParams, $params);

    $response = $client->request('POST', $endpoint, [
        "form_params" => $formParams
    ]);

    return json_decode($response->getBody()->getContents(), true);
}

// Centralbank API functions
function getIslandFeatures()
{
    return centralbankRequest('islandFeatures');
}

function getAccountInfo()
{
    return centralbankRequest('accountInfo.php');
}

function validateTransferCode($transferCode, $totalCost)
{
    $transferCodeData = [
        "transferCode" => $transferCode,
        "totalCost" => $totalCost
    ];

    $client = getCentralbankClient();
    $response = $client->request('POST', 'transferCode', [
        "json" => $transferCodeData
    ]);

    return json_decode($response->getBody()->getContents(), true);
}

function sendReceipt($guestName, $arrivalDate, $departureDate, $featuresUsed, $starRating)
{
    $receiptData = [
        "user" => $_ENV['API_USER'],
        "api_key" => $_ENV['API_KEY'],
        "guest_name" => $guestName,
        "arrival_date" => $arrivalDate,
        "departure_date" => $departureDate,
        "features_used" => $featuresUsed,
        "star_rating" => $starRating
    ];

    $client = getCentralbankClient();
    $response = $client->request('POST', 'receipt', [
        "json" => $receiptData
    ]);

    return json_decode($response->getBody()->getContents(), true);
}

function depositPayment($transferCode)
{
    $depositData = [
        "user" => $_ENV['API_USER'],
        "transferCode" => $transferCode
    ];

    $client = getCentralbankClient();
    $response = $client->request('POST', 'deposit', [
        "json" => $depositData
    ]);

    return json_decode($response->getBody()->getContents(), true);
}

function updateIsland($islandData)
{
    $client = getCentralbankClient();
    $response = $client->request('POST', 'islands', [
        "json" => $islandData
    ]);

    return json_decode($response->getBody()->getContents(), true);
}

$islandData = [
    "islandName" => "Alca",
    "hotelName" => "Maison d'Alca",
    "url" => "https://maison-alca.jennyodh.se",
    "user" => $_ENV['API_USER'],
    "api_key" => $_ENV['API_KEY'],
    "stars" => 1,
    "hotel_specific_name" => "Alca Signatures",
    "features" => [
        "hotel-specific" => [
            "economy" => "welcome glass of local wine",
            "basic" => "french country breakfast",
            "premium" => "signature spa treatment",
            "superior" => "private sunset dinner"
        ],
        "media" => [
            "premium" => "small cinema"
        ],
        "water" => [
            "basic" => "scuba diving",
            "economy" => "pool"
        ]
    ]
];
