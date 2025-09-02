<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * CallsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class CallsTest extends TestCase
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

    public function testGetCall(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//calls'))
            ->willReturn($expectedResponse);

        $result = $this->client->getCall('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountCall(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//calls/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countCall('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateCall(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//calls'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createCall('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteCall(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//calls'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteCall('test-domain', 'test-user', 'test-call_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateTransfer(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//users//calls//transfer'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateTransfer('test-domain', 'test-user', 'test-call_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateAnswer(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//users//calls//answer'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateAnswer('test-domain', 'test-user', 'test-call_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateHold(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//users//calls//hold'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateHold('test-domain', 'test-user', 'test-call_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateUnhold(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//users//calls//unhold'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateUnhold('test-domain', 'test-user', 'test-call_id');

        $this->assertEquals($expectedResponse, $result);
    }
}
