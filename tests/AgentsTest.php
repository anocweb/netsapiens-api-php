<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * AgentsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class AgentsTest extends TestCase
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

    public function testReadAgents(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//callqueues//agents'))
            ->willReturn($expectedResponse);

        $result = $this->client->readAgents('test-domain', 'test-callqueue');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateAgent(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//callqueues//agents'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createAgent('test-domain', 'test-callqueue', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadAgentsDomain(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//agents'))
            ->willReturn($expectedResponse);

        $result = $this->client->readAgentsDomain('test-domain');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadAgent(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//callqueues//agents'))
            ->willReturn($expectedResponse);

        $result = $this->client->readAgent('test-domain', 'test-callqueue', 'test-callqueue_agent_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateAgent(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//callqueues//agents'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateAgent('test-domain', 'test-callqueue', 'test-callqueue_agent_id', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteAgent(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//callqueues//agents'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteAgent('test-domain', 'test-callqueue', 'test-callqueue_agent_id');

        $this->assertEquals($expectedResponse, $result);
    }
}
