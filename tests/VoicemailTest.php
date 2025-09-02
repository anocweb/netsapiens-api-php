<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use GuzzleHttp\Client;
use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * VoicemailTest
 *
 * Auto-generated test class for NetSapiens API v2
 */
class VoicemailTest extends TestCase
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

    public function testReadVoicemails(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//voicemails'))
            ->willReturn($expectedResponse);

        $result = $this->client->readVoicemails('test-domain', 'test-user', 'test-folder');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testReadVoicemail(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('GET', $this->stringContains('domains//users//voicemails'))
            ->willReturn($expectedResponse);

        $result = $this->client->readVoicemail('test-domain', 'test-user', 'test-folder', 'test-filename');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testDeleteVoicemail(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('DELETE', $this->stringContains('domains//users//voicemails'))
            ->willReturn($expectedResponse);

        $result = $this->client->deleteVoicemail('test-domain', 'test-user', 'test-folder', 'test-filename');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testSaveVoicemail(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//users//voicemails///save'))
            ->willReturn($expectedResponse);

        $result = $this->client->saveVoicemail('test-domain', 'test-user', 'test-folder', 'test-filename');

        $this->assertEquals($expectedResponse, $result);
    }

    public function testForwardVoicemail(): void
    {
        $expectedResponse = ['success' => true, 'data' => ['id' => 123]];
        $this->mockClient->expects($this->once())
            ->method('request')
            ->with('PATCH', $this->stringContains('domains//users//voicemails///forward'), $this->isType('array'))
            ->willReturn($expectedResponse);

        $result = $this->client->forwardVoicemail('test-domain', 'test-user', 'test-folder', 'test-filename', ['test' => 'data']);

        $this->assertEquals($expectedResponse, $result);
    }
}
