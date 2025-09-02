<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * PhonesMacsSupportedModelsAndServersTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class PhonesMacsSupportedModelsAndServersTest extends TestCase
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

    public function testGetSupportedModels(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('phones/models'))
            ->willReturn($expectedResponse);

        $result = $this->client->getSupportedModels();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetProvisionableServers(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('phones/servers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getProvisionableServers();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetProvisionableServer(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('phones/servers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getProvisionableServer('test-server');

        $this->assertEquals($expectedResponse, $result);
    }
}
