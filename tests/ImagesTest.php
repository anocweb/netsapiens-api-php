<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * ImagesTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class ImagesTest extends TestCase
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

    public function testReadImage(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('images'))
            ->willReturn($expectedResponse);

        $result = $this->client->readImage('test-filename');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testCreateImageBase64(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('POST', $this->stringContains('images'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->createImageBase64('test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteImage(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('images'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteImage('test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }

    public function testUpdateImageFileUpload(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PUT', $this->stringContains('images'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->updateImageFileUpload('test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
