<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * DialruleTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class DialruleTest extends TestCase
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

    public function testReadDialrules(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//dialplans//dialrules'))
            ->willReturn($expectedResponse);

        $result = $this->client->readDialrules('test-domain', 'test-dialplan');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateDialrule(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//dialplans//dialrules'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createDialrule('test-domain', 'test-dialplan', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadDialrule(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//dialplans//dialrules'))
            ->willReturn($expectedResponse);

        $result = $this->client->readDialrule('test-domain', 'test-dialplan', 'test-dialrule');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateDialrule(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//dialplans//dialrules'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateDialrule('test-domain', 'test-dialplan', 'test-dialrule', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteDialrule(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//dialplans//dialrules'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteDialrule('test-domain', 'test-dialplan', 'test-dialrule');

        $this->assertEquals($expectedResponse, $result);
    }
}
