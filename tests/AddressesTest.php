<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * AddressesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class AddressesTest extends TestCase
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

    public function testGetAddressesForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//addresses'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAddressesForDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateAddressForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//addresses'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createAddressForDomain('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testValidateAddress(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//addresses/validate'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->validateAddress('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateAddressForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//addresses'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateAddressForDomain('test-domain', 'test-emergency_address_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteAddressForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//addresses'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteAddressForDomain('test-domain', 'test-emergency_address_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateAddressForUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//addresses'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateAddressForUser('test-domain', 'test-user', 'test-emergency_address_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetAddressUsingAddressID(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//addresses'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAddressUsingAddressID('test-domain', 'test-user', 'test-emergency_address_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateAddressEndpoint(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//addresses/endpoints'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateAddressEndpoint('test-domain', 'test-endpoint', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteAddressEndpoint(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//addresses/endpoints'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteAddressEndpoint('test-domain', 'test-endpoint', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateAddressForUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//addresses'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createAddressForUser('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetAddressesForUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//addresses'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAddressesForUser('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteAddressForUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//addresses'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteAddressForUser('test-domain', 'test-user', 'test-address_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateAddressEndpoint(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//addresses/endpoints'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createAddressEndpoint('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetAddressEndpointsForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//addresses/endpoints'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAddressEndpointsForDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetAddressesCountForDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//addresses/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->getAddressesCountForDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }
}
