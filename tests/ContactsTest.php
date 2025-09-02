<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * ContactsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class ContactsTest extends TestCase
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

    public function testGetContact(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//contacts'))
            ->willReturn($expectedResponse);

        $result = $this->client->getContact('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateContact(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//contacts'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createContact('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateContact(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//contacts'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateContact('test-domain', 'test-user', 'test-contact_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteContact(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//contacts'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteContact('test-domain', 'test-user', 'test-contact_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountContact(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//contacts/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countContact('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetMyContact(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains/~/users/~/contacts'))
            ->willReturn($expectedResponse);

        $result = $this->client->getMyContact();

        $this->assertEquals($expectedResponse, $result);
    }
}
