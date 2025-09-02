<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * AgentActionsTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class AgentActionsTest extends TestCase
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

    public function testAgentLogin(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//callqueues//agents//login'))
            ->willReturn($expectedResponse);

        $result = $this->client->agentLogin('test-domain', 'test-callqueue', 'test-callqueue_agent_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testAgentLogout(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//callqueues//agents//logout'))
            ->willReturn($expectedResponse);

        $result = $this->client->agentLogout('test-domain', 'test-callqueue', 'test-callqueue_agent_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testAgentSingleCall(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//callqueues//agents//onecall'))
            ->willReturn($expectedResponse);

        $result = $this->client->agentSingleCall('test-domain', 'test-callqueue', 'test-callqueue_agent_id');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testAgentStatus(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//callqueues/all/agents'))
            ->willReturn($expectedResponse);

        $result = $this->client->agentStatus('test-domain', 'test-callqueue_agent_id', 'test-status');

        $this->assertEquals($expectedResponse, $result);
    }
}
