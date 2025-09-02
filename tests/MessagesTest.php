<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * MessagesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class MessagesTest extends TestCase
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

    public function testGetMessageSessionsForUser(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//messagesessions'))
            ->willReturn($expectedResponse);

        $result = $this->client->getMessageSessionsForUser('test-domain', 'test-user');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testGetMessagesForMessagesession(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//messagesessions//messages'))
            ->willReturn($expectedResponse);

        $result = $this->client->getMessagesForMessagesession('test-domain', 'test-user', 'test-messagesession');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testSendMessageChat(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('domains//users//messagesessions//messages'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->sendMessageChat('test-domain', 'test-user', 'test-messagesession', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateMessageSessionParticipants(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//messagesessions'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateMessageSessionParticipants('test-domain', 'test-user', 'test-messagesession', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteMessagesession(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//messagesessions'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteMessagesession('test-domain', 'test-user', 'test-messagesession');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testLeaveMessagesession(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('domains//users//messagesessions//leave'))
            ->willReturn($expectedResponse);

        $result = $this->client->leaveMessagesession('test-domain', 'test-user', 'test-messagesession');

        $this->assertEquals($expectedResponse, $result);
    }
}
