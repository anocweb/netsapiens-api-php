<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * DevicesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class DevicesTest extends TestCase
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

    public function testGetDevices(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//devices'))
            ->willReturn($expectedResponse);

        $result = $this->client->getDevices('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateDevice(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//devices'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createDevice('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateDevice(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//devices'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateDevice('test-domain', 'test-user', 'test-device', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteDevice(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//devices'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteDevice('test-domain', 'test-user', 'test-device');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetDevice(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//devices'))
            ->willReturn($expectedResponse);

        $result = $this->client->getDevice('test-domain', 'test-user', 'test-device');

        $this->assertEquals($expectedResponse, $result);
    }
}
