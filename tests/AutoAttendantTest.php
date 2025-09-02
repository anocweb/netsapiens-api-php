<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * AutoAttendantTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class AutoAttendantTest extends TestCase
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

    public function testCreateAutoattendant(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//autoattendants'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createAutoattendant('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetAutoattendant(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//autoattendants'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAutoattendant('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateAutoattendant(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//autoattendants'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateAutoattendant('test-domain', 'test-user', 'test-prompt', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
