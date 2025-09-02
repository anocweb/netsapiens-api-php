<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * EventSubscriptionsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class EventSubscriptionsTest extends TestCase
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

    public function testReadSubscriptions(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('subscriptions'))
            ->willReturn($expectedResponse);

        $result = $this->client->readSubscriptions();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateSubscription(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('subscriptions'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createSubscription(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadSubscription(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('subscriptions'))
            ->willReturn($expectedResponse);

        $result = $this->client->readSubscription('test-id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateSubscription(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('subscriptions'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateSubscription('test-id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteSubscription(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('subscriptions'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteSubscription('test-id');

        $this->assertEquals($expectedResponse, $result);
    }
}
