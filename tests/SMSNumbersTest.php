<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * SMSNumbersTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class SMSNumbersTest extends TestCase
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

    public function testGetAllSMSNumbersSystem(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('smsnumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAllSMSNumbersSystem();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetSmsNumbersForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//smsnumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getSmsNumbersForDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateSMSNumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//smsnumbers'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createSMSNumber('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateSMSNumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//smsnumbers'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateSMSNumber('test-domain', 'test-smsnumber', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteSMSNumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//smsnumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteSMSNumber('test-domain', 'test-smsnumber');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetSmsNumbersForUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//smsnumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getSmsNumbersForUser('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountSmsNumbers(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//smsnumbers/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countSmsNumbers('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }
}
