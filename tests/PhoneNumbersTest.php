<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * PhoneNumbersTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class PhoneNumbersTest extends TestCase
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

    public function testGetPhonenumbers(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('phonenumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getPhonenumbers();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetDomainPhonenumbers(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//phonenumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getDomainPhonenumbers('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreatePhonenumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//phonenumbers'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createPhonenumber('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdatePhonenumberQueue(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//phonenumbers'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updatePhonenumberQueue('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeletePhonenumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//phonenumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->deletePhonenumber('test-domain', 'test-phonenumber');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdatePhonenumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//phonenumbers'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updatePhonenumber('test-domain', 'test-phonenumber', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetPhonenumber(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//phonenumbers'))
            ->willReturn($expectedResponse);

        $result = $this->client->getPhonenumber('test-domain', 'test-phonenumber');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdatePhonenumberOffnet(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//phonenumbersHACKHACK2'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updatePhonenumberOffnet('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
