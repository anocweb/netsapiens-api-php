<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Authentication Endpoints v44.4
 */
class Authentication
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Access Token From Refresh
     *
     * This API will accept username and password along with a passcode generated via a authenticator application and generate a Access token
     *
     * @return GetAccessTokenFromRefreshConfig Fluent configuration object
     */
    public function getAccessTokenFromRefresh(): GetAccessTokenFromRefreshConfig
    {
        return new GetAccessTokenFromRefreshConfig($this->client, '/tokens', 'post', []);
    }

    /**
     * Get Access Token From User/Pass
     *
     * This API will accept username and password along with a passcode generated via a authenticator application and generate a Access token
     *
     * @return GetAccessTokenFromUserpassConfig Fluent configuration object
     */
    public function getAccessTokenFromUserpass(): GetAccessTokenFromUserpassConfig
    {
        return new GetAccessTokenFromUserpassConfig($this->client, '/tokens', 'post', []);
    }

    /**
     * Get Access Token after MFA request
     *
     * This API will accept username and password along with a passcode generated via a authenticator application and generate a Access token
     *
     * @return GetAccessTokenAfterMfaRequestConfig Fluent configuration object
     */
    public function getAccessTokenAfterMfaRequest(): GetAccessTokenAfterMfaRequestConfig
    {
        return new GetAccessTokenAfterMfaRequestConfig($this->client, '/tokens', 'post', []);
    }
}

class GetAccessTokenFromRefreshConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function grant_type(string $value): self
    {
        $this->data['grant_type'] = $value;
        return $this;
    }

    public function client_id(string $value): self
    {
        $this->data['client_id'] = $value;
        return $this;
    }

    public function client_secret(string $value): self
    {
        $this->data['client_secret'] = $value;
        return $this;
    }

    public function refresh_token(string $value): self
    {
        $this->data['refresh_token'] = $value;
        return $this;
    }

    public function request(): Response
    {
        $endpoint = $this->path;
        foreach ($this->pathParams as $key => $value) {
            $endpoint = str_replace('{' . $key . '}', $value, $endpoint);
        }
        return $this->client->request($this->httpMethod, $endpoint, $this->data);
    }
}

class GetAccessTokenFromUserpassConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function grant_type(string $value): self
    {
        $this->data['grant_type'] = $value;
        return $this;
    }

    public function client_id(string $value): self
    {
        $this->data['client_id'] = $value;
        return $this;
    }

    public function client_secret(string $value): self
    {
        $this->data['client_secret'] = $value;
        return $this;
    }

    public function username(string $value): self
    {
        $this->data['username'] = $value;
        return $this;
    }

    public function password(string $value): self
    {
        $this->data['password'] = $value;
        return $this;
    }

    public function request(): Response
    {
        $endpoint = $this->path;
        foreach ($this->pathParams as $key => $value) {
            $endpoint = str_replace('{' . $key . '}', $value, $endpoint);
        }
        return $this->client->request($this->httpMethod, $endpoint, $this->data);
    }
}

class GetAccessTokenAfterMfaRequestConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function grant_type(string $value): self
    {
        $this->data['grant_type'] = $value;
        return $this;
    }

    public function client_id(string $value): self
    {
        $this->data['client_id'] = $value;
        return $this;
    }

    public function client_secret(string $value): self
    {
        $this->data['client_secret'] = $value;
        return $this;
    }

    public function username(string $value): self
    {
        $this->data['username'] = $value;
        return $this;
    }

    public function password(string $value): self
    {
        $this->data['password'] = $value;
        return $this;
    }

    public function mfa_type(string $value): self
    {
        $this->data['mfa_type'] = $value;
        return $this;
    }

    public function mfa_vendor(string $value): self
    {
        $this->data['mfa_vendor'] = $value;
        return $this;
    }

    public function ns_id_type(string $value): self
    {
        $this->data['ns_id_type'] = $value;
        return $this;
    }

    public function passcode(string $value): self
    {
        $this->data['passcode'] = $value;
        return $this;
    }

    public function access_token(string $value): self
    {
        $this->data['access_token'] = $value;
        return $this;
    }

    public function request(): Response
    {
        $endpoint = $this->path;
        foreach ($this->pathParams as $key => $value) {
            $endpoint = str_replace('{' . $key . '}', $value, $endpoint);
        }
        return $this->client->request($this->httpMethod, $endpoint, $this->data);
    }
}
