<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * RoutesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class RoutesTest extends TestCase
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

    public function testGetRoutes(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('routes'))
            ->willReturn($expectedResponse);

        $result = $this->client->getRoutes();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateRoute(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('routes'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createRoute(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateRoute(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('routes'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateRoute(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetRoutecon(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('routecon'))
            ->willReturn($expectedResponse);

        $result = $this->client->getRoutecon();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateRoutecon(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('routecon'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createRoutecon(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteRoute(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('routes/frm'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteRoute('test-forward_request_match');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountRoutes(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('routes/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countRoutes();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountRoutecon(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('routecon/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countRoutecon();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateRoutecon(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('routecon'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateRoutecon(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
