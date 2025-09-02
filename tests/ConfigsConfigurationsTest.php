<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * ConfigsConfigurationsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class ConfigsConfigurationsTest extends TestCase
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

    public function testReadSpecificConfiguration(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('configurations'))
            ->willReturn($expectedResponse);

        $result = $this->client->readSpecificConfiguration('test-config_name');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteConfiguration(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('configurations'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteConfiguration('test-config_name', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadAllConfigurations(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('configurations'))
            ->willReturn($expectedResponse);

        $result = $this->client->readAllConfigurations();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateConfiguration(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('configurations'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createConfiguration(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateConfiguration(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('configurations'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateConfiguration(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
