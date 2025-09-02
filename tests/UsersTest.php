<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * UsersTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class UsersTest extends TestCase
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

    public function testSearchUsers(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users'))
            ->willReturn($expectedResponse);

        $result = $this->client->searchUsers('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createUser('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountUsers(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countUsers('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteUser('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateUser('test-domain', 'test-user', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users'))
            ->willReturn($expectedResponse);

        $result = $this->client->getUser('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetMyUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains/~/users/~'))
            ->willReturn($expectedResponse);

        $result = $this->client->getMyUser();

        $this->assertEquals($expectedResponse, $result);
    }
}
