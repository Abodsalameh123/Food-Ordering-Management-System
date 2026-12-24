<?php
namespace Src\System;
require_once __DIR__ . "/../../bootstrap.php";
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
class Auth0JwtVerifier
{
    private Client $httpClient;
    private string $domain;
    private string $audience;
    public function __construct()
    {
        $this->domain = $_ENV["AUTH0_DOMAIN"];
        $this->audience = $_ENV["AUTH0_AUDIENCE"];
        $this->httpClient = new Client([
            'timeout' => 10
        ]);
    }
    private function getSigningKey(): array
    {
        $response = $this->httpClient->get("https://{$this->domain}/.well-known/jwks.json");
        $jwks = json_decode(
            (string) $response->getBody(),
            true
        );
        return $jwks;
    }
    private function getTokenHeader(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new \Exception('Invalid JWT format');
        }
        $header = json_decode(
            base64_decode(
                strtr($parts[0], '-_', '+/')
            ),
            true
        );

        if (!is_array($header)) {
            throw new \Exception('Invalid JWT header');
        }

        return $header;
    }
    private function getMatchingKey(string $token): array
    {
        $header = $this->getTokenHeader($token);
        $keys = JWK::parseKeySet($this->getSigningKey());
        $kid = $header['kid'] ?? null;
        if (!$kid || !isset($keys[$kid])) {
            throw new \Exception('Signing key not found');
        }

        return [$kid => $keys[$kid]];
    }
    public function verifyToken(string $token): object
    {
        $keys = $this->getMatchingKey($token);

        $decoded = JWT::decode($token, $keys);

        $issuer = "https://{$this->domain}/";

        if ($decoded->iss !== $issuer) {
            throw new \Exception('Invalid token issuer');
        }

        $tokenAudience = $decoded->aud ?? [];

        if (!in_array($this->audience, (array) $tokenAudience, true)) {
            throw new \Exception('Invalid token audience');
        }

        return $decoded;
    }
    public function hasScope(object $decoded, string $requiredScope): bool
    {
        $scopes = explode(' ', $decoded->scope ?? '');

        return in_array($requiredScope, $scopes, true);
    }

}













?>