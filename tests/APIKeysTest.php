<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * APIKeysTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class APIKeysTest extends TestCase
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

    public function testReadMyApikey(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('apikeys/~'))
            ->willReturn($expectedResponse);

        $result = $this->client->readMyApikey();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateApikey(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('apikeys'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createApikey(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateApikey(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('apikeys'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateApikey('test-key_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testRevokeApikey(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('apikeys'))
            ->willReturn($expectedResponse);

        $result = $this->client->revokeApikey('test-key_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadApikey(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('apikeys'))
            ->willReturn($expectedResponse);

        $result = $this->client->readApikey('test-key_id');

        $this->assertEquals($expectedResponse, $result);
    }
}
