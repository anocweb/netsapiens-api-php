<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * DomainsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class DomainsTest extends TestCase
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

    public function testGetDomains(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains'))
            ->willReturn($expectedResponse);

        $result = $this->client->getDomains();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createDomain(['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountDomains(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains/count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countDomains();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains'))
            ->willReturn($expectedResponse);

        $result = $this->client->getDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateDomain('test-domain', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDomainBilling(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//billing'))
            ->willReturn($expectedResponse);

        $result = $this->client->domainBilling('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetMyDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains/~'))
            ->willReturn($expectedResponse);

        $result = $this->client->getMyDomain();

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCountDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//count'))
            ->willReturn($expectedResponse);

        $result = $this->client->countDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }
}
