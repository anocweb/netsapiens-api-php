<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * ConfigsConfigurationDefinitionsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class ConfigsConfigurationDefinitionsTest extends TestCase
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

    public function testGetConfigDefinition(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('config-definitions'))
            ->willReturn($expectedResponse);

        $result = $this->client->getConfigDefinition();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateConfigDefinition(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('config-definitions'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createConfigDefinition(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateConfigDefinition(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('config-definitions'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateConfigDefinition('test-config_name', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteConfigDefinition(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('config-definitions'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteConfigDefinition('test-config_name');

        $this->assertEquals($expectedResponse, $result);
    }
}
