<?php

declare(strict_types=1);

namespace NetSapiens\Tests;

use NetSapiens\NetSapiensV2;
use PHPUnit\Framework\TestCase;

/**
 * Simple test to verify the SDK works
 */
class SimpleTest extends TestCase
{
    public function testSdkCanBeInstantiated(): void
    {
        $client = new NetSapiensV2([
            'base_url' => 'https://test.example.com',
            'access_token' => 'test-token',
        ]);

        $this->assertInstanceOf(NetSapiensV2::class, $client);
    }

    public function testFluentMethodsExist(): void
    {
        $client = new NetSapiensV2([
            'base_url' => 'https://test.example.com',
            'access_token' => 'test-token',
        ]);

        // Test that fluent authentication methods exist
        $this->assertTrue(method_exists($client->authentication, 'getAccessTokenFromUserpass'));
        $this->assertTrue(method_exists($client->authentication, 'getAccessTokenFromRefresh'));

        // Test fluent configuration returns config objects
        $config = $client->authentication->getAccessTokenFromUserpass();
        $this->assertInstanceOf('NetSapiens\\Versions\\V444\\GetAccessTokenFromUserpassConfig', $config);

        // Test config object has fluent methods
        $this->assertTrue(method_exists($config, 'grant_type'));
        $this->assertTrue(method_exists($config, 'client_id'));
        $this->assertTrue(method_exists($config, 'request'));
    }
}
