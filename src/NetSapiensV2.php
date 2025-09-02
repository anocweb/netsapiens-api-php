<?php

namespace NetSapiens;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use InvalidArgumentException;

class NetSapiensV2
{
    protected string $baseUrl;
    protected string $accessToken;
    protected Client $client;
    protected string $version;
    protected array $endpoints = [];

    public function __construct(array $config = [], string $version = ApiVersion::V44_4)
    {
        $this->baseUrl = $config['base_url'] ?? $_ENV['NETSAPIENS_BASE_URL'] ?? '';
        $this->accessToken = $config['access_token'] ?? $_ENV['NETSAPIENS_ACCESS_TOKEN'] ?? '';
        $this->version = $version;
        $this->client = new Client();

        if (empty($this->baseUrl)) {
            throw new InvalidArgumentException('NetSapiens base URL is required');
        }

        if (empty($this->accessToken)) {
            throw new InvalidArgumentException('NetSapiens access token is required');
        }
    }

    public function __get(string $name): object
    {
        if (!isset($this->endpoints[$name])) {
            $className = 'NetSapiens\\Versions\\V' . str_replace('.', '', $this->version) . '\\' . ucfirst($name);
            if (class_exists($className)) {
                $this->endpoints[$name] = new $className($this);
            } else {
                throw new InvalidArgumentException("Endpoint '{$name}' not found for version {$this->version}");
            }
        }
        return $this->endpoints[$name];
    }

    public function request(string $method, string $endpoint, ?array $data = null): array
    {
        $fullUrl = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');

        $options = [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'timeout' => 30,
            'verify' => false,
            'http_errors' => false,
        ];

        if ($data && in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
            $options['json'] = $data;
        }

        try {
            $response = $this->client->request($method, $fullUrl, $options);
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            if ($statusCode >= 200 && $statusCode < 300) {
                return [
                    'success' => true,
                    'status' => $statusCode,
                    'data' => json_decode($body, true),
                ];
            } else {
                return [
                    'success' => false,
                    'status' => $statusCode,
                    'error' => "HTTP {$statusCode}: " . $body,
                ];
            }
        } catch (GuzzleException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
