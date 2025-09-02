<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * MediaHoldMessagesDomainTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class MediaHoldMessagesDomainTest extends TestCase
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

    public function testReadMsgDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//msg'))
            ->willReturn($expectedResponse);

        $result = $this->client->readMsgDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateMsgDomainFileUpload(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//msg'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createMsgDomainFileUpload('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateMsgDomainFileUpload(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//msg'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateMsgDomainFileUpload('test-domain', 'test-index', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteMsgDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//msg'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteMsgDomain('test-domain', 'test-index');

        $this->assertEquals($expectedResponse, $result);
    }
}
