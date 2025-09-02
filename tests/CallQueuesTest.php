<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * CallQueuesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class CallQueuesTest extends TestCase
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

    public function testReadCallqueues(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//callqueues'))
            ->willReturn($expectedResponse);

        $result = $this->client->readCallqueues('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateCallqueue(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//callqueues'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createCallqueue('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateCallqueue(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//callqueues'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateCallqueue('test-domain', 'test-callqueue', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteCallqueue(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//callqueues'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteCallqueue('test-domain', 'test-callqueue');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadCallqueue(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//callqueues'))
            ->willReturn($expectedResponse);

        $result = $this->client->readCallqueue('test-domain', 'test-callqueue');

        $this->assertEquals($expectedResponse, $result);
    }
}
