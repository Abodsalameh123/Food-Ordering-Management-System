<?php
require_once __DIR__ . '/../bootstrap.php';
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
$domain = $_ENV['AUTH0_DOMAIN'];

$clientId = $_ENV['AUTH0_CLIENT_ID'];

$clientSecret = $_ENV['AUTH0_CLIENT_SECRET'];

$audience = $_ENV['AUTH0_AUDIENCE'];
$informationAuth = [
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'audience' => $audience,
    'grant_type' => 'client_credentials'
];

$client = new Client([
    'timeout' => 15
]);
try {

    $response = $client->post(
        "https://{$domain}/oauth/token",
        [
            'json' => $informationAuth
        ]
    );

    $tokenData = json_decode($response->getBody(), true);

    $accessToken = $tokenData['access_token'];
    $apiResponse = $client->post(
        'http://localhost:8000/person',
        [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Accept' => 'application/json'
            ],
            'json' => [
                'firstname' => 'Ahmad',
                'lastname' => 'Salameh',
                'firstparent_id' => null,
                'secondparent_id' => null
            ]
        ]
    );

    echo $apiResponse->getBody();
} catch (\GuzzleHttp\Exception\ClientException $e) {

    echo "Status Code: " . $e->getResponse()->getStatusCode();

    echo "\n";

    echo "Auth0 Error: " . $e->getResponse()->getBody();

}

