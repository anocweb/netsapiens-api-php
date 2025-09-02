<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * JWT Endpoints v44.4
 */
class JWT
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Create JWT token From User/Pass
     *
     * This API will accept username and password along with a passcode generated via a authenticator application and generate a JWT token
     *
     * @return CreateJwtTokenFromUserpassConfig Fluent configuration object
     */
    public function createJwtTokenFromUserpass(): CreateJwtTokenFromUserpassConfig
    {
        return new CreateJwtTokenFromUserpassConfig($this->client, '/jwt', 'post', []);
    }

    /**
     * Revoke current JWT
     *
     * This API requires a valid JWT and will revoke it by JTI of the current Token. It will then prevent its use moving forward.
     *
     * @return RevokeCurrentJwtConfig Fluent configuration object
     */
    public function revokeCurrentJwt(): RevokeCurrentJwtConfig
    {
        return new RevokeCurrentJwtConfig($this->client, '/jwt', 'delete', []);
    }

    /**
     * Read Current JWT
     *
     * @return ReadCurrentJwtConfig Fluent configuration object
     */
    public function readCurrentJwt(): ReadCurrentJwtConfig
    {
        return new ReadCurrentJwtConfig($this->client, '/jwt', 'get', []);
    }

    /**
     * Create JWT token after MFA request
     *
     * This API will accept username and password along with a passcode generated via a authenticator application and generate a JWT token
     *
     * @return CreateJwtTokenAfterMfaRequestConfig Fluent configuration object
     */
    public function createJwtTokenAfterMfaRequest(): CreateJwtTokenAfterMfaRequestConfig
    {
        return new CreateJwtTokenAfterMfaRequestConfig($this->client, '/jwt', 'post', []);
    }

    /**
     * Create JWT token For Delegated  Access
     *
     * This API will accept username and password along with a passcode generated via a authenticator application and generate a JWT token
     *
     * @return CreateJwtTokenForDelegatedAccessConfig Fluent configuration object
     */
    public function createJwtTokenForDelegatedAccess(): CreateJwtTokenForDelegatedAccessConfig
    {
        return new CreateJwtTokenForDelegatedAccessConfig($this->client, '/jwt', 'post', []);
    }

    /**
     * Revoke JWT(s) by UID (user@domain)
     *
     * @param string $uid Uid
     * @return RevokeJwtsByUidUserdomainConfig Fluent configuration object
     */
    public function revokeJwtsByUidUserdomain(string $uid): RevokeJwtsByUidUserdomainConfig
    {
        return new RevokeJwtsByUidUserdomainConfig($this->client, '/jwt/{uid}', 'delete', ['uid' => $uid]);
    }

    /**
     * Revoke JWT by JTI (JWT ID)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $jti Jti
     * @return RevokeJwtByJtiJwtIdConfig Fluent configuration object
     */
    public function revokeJwtByJtiJwtId(string $jti): RevokeJwtByJtiJwtIdConfig
    {
        return new RevokeJwtByJtiJwtIdConfig($this->client, '/jwt/{jti}', 'delete', ['jti' => $jti]);
    }
}

class CreateJwtTokenFromUserpassConfig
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

class CreateJwtTokenAfterMfaRequestConfig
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

class CreateJwtTokenForDelegatedAccessConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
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
