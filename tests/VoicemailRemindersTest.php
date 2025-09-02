<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * VoicemailRemindersTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class VoicemailRemindersTest extends TestCase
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

    public function testGetVmailnag(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//vmailnag'))
            ->willReturn($expectedResponse);

        $result = $this->client->getVmailnag('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteVmailnag(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//vmailnag'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteVmailnag('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateVmailnag(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//vmailnag'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createVmailnag('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateVmailnag(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//vmailnag'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateVmailnag('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
