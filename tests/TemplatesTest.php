<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * TemplatesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class TemplatesTest extends TestCase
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

    public function testReadTemplate(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('templates'))
            ->willReturn($expectedResponse);

        $result = $this->client->readTemplate('test-filename');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateTemplateBase64(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('templates'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createTemplateBase64('test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteTemplate(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('templates'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteTemplate('test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateTemplateBase64(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('templates'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateTemplateBase64('test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
