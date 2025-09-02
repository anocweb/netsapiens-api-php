<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * MeetingsEventLogsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class MeetingsEventLogsTest extends TestCase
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

    public function testCreateLog(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//meetings//instance//log'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createLog('test-domain', 'test-user', 'test-id', 'test-instance', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetLog(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//meetings//instance//log'))
            ->willReturn($expectedResponse);

        $result = $this->client->getLog('test-domain', 'test-user', 'test-id', 'test-instance');

        $this->assertEquals($expectedResponse, $result);
    }
}
