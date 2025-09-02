<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * MeetingsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class MeetingsTest extends TestCase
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

    public function testCreateMeeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//meetings'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createMeeting('test-domain', 'test-user', 'test-id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetMeeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//meetings'))
            ->willReturn($expectedResponse);

        $result = $this->client->getMeeting('test-domain', 'test-user', 'test-id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountMeeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//meetings/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countMeeting('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateRegister(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('meetings/register'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createRegister('test-meeting_registration_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateMeeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//meetings'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateMeeting('test-domain', 'test-user', 'test-meeting', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteMeeting(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//meetings'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteMeeting('test-domain', 'test-user', 'test-meeting', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateGetId(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//meetings/getId'))
            ->willReturn($expectedResponse);

        $result = $this->client->createGetId('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }
}
