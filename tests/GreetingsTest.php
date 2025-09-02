<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * GreetingsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class GreetingsTest extends TestCase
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

    public function testReadGreetings(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//greetings'))
            ->willReturn($expectedResponse);

        $result = $this->client->readGreetings('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateGreetingTTS(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//greetings'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createGreetingTTS('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadGreeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//greetings'))
            ->willReturn($expectedResponse);

        $result = $this->client->readGreeting('test-domain', 'test-user', 'test-index');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteGreeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//greetings'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteGreeting('test-domain', 'test-user', 'test-index');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateGreetingTTS(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//greetings'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateGreetingTTS('test-domain', 'test-user', 'test-index', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
