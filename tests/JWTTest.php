<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * JWTTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class JWTTest extends TestCase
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

    public function testCreateJwt(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('jwt'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createJwt(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testRevokeMyJWT(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('jwt'))
            ->willReturn($expectedResponse);

        $result = $this->client->revokeMyJWT();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetJwt(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('jwt'))
            ->willReturn($expectedResponse);

        $result = $this->client->getJwt();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testRevokeJWTbyUid(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('jwt'))
            ->willReturn($expectedResponse);

        $result = $this->client->revokeJWTbyUid('test-uid');

        $this->assertEquals($expectedResponse, $result);
    }
}
