<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * PhonesMacsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class PhonesMacsTest extends TestCase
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

    public function testGetPhone(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('phones'))
            ->willReturn($expectedResponse);

        $result = $this->client->getPhone();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreatePhone(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('phones'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createPhone(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdatePhone(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('phones'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updatePhone(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeletePhone(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('phones'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->deletePhone(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
