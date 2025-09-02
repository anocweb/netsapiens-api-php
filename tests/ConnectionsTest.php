<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * ConnectionsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class ConnectionsTest extends TestCase
{
    private NetSapiensV2 $client;
    private Client|MockObject $mockClient;

    protected function setUp(): void
    {
        $this->mockClient = $this->createMock(Client::class);
        $this->client = new NetSapiensV2([
            'base_url' => 'https://test.example.com',
            'access_token' => 'test-token',
        ]);

        // Inject mock client using reflection
        $reflection = new \ReflectionClass($this->client);
        $clientProperty = $reflection->getProperty('client');
        $clientProperty->setAccessible(true);
        $clientProperty->setValue($this->client, $this->mockClient);
    }

    public function testGetConnection(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('connections'))
            ->willReturn($expectedResponse);

        $result = $this->client->getConnection();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateConnection(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('connections'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createConnection(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountAllConnections(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('connections/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countAllConnections();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteConnection(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//connections'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteConnection('test-domain', 'test-connection_orig_match_pattern');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateConnection(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//connections'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateConnection('test-domain', 'test-connection_orig_match_pattern', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
