<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * SMS Numbers Endpoints v44.4
 */
class SMSNumbers
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get All SMS Numbers for System
     *
     * @return GetAllSmsNumbersForSystemConfig Fluent configuration object
     */
    public function getAllSmsNumbersForSystem(): GetAllSmsNumbersForSystemConfig
    {
        return new GetAllSmsNumbersForSystemConfig($this->client, '/smsnumbers', 'get', []);
    }

    /**
     * Get SMS Numbers for Domain
     *
     * @param string $domain Domain
     * @return GetSmsNumbersForDomainConfig Fluent configuration object
     */
    public function getSmsNumbersForDomain(string $domain): GetSmsNumbersForDomainConfig
    {
        return new GetSmsNumbersForDomainConfig($this->client, '/domains/{domain}/smsnumbers', 'get', ['domain' => $domain]);
    }

    /**
     * Create SMS Number
     *
     * @param string $domain Domain
     * @return CreateSmsNumberConfig Fluent configuration object
     */
    public function createSmsNumber(string $domain): CreateSmsNumberConfig
    {
        return new CreateSmsNumberConfig($this->client, '/domains/{domain}/smsnumbers', 'post', ['domain' => $domain]);
    }

    /**
     * Update SMS Number Copy
     *
     * @param string $domain Domain
     * @param string $smsnumber Smsnumber
     * @return UpdateSmsNumberCopyConfig Fluent configuration object
     */
    public function updateSmsNumberCopy(string $domain, string $smsnumber): UpdateSmsNumberCopyConfig
    {
        return new UpdateSmsNumberCopyConfig($this->client, '/domains/{domain}/smsnumbers/{smsnumber}', 'put', ['domain' => $domain, 'smsnumber' => $smsnumber]);
    }

    /**
     * Delete an SMS Number
     *
     * @param string $domain Domain
     * @param string $smsnumber Smsnumber
     * @return DeleteAnSmsNumberConfig Fluent configuration object
     */
    public function deleteAnSmsNumber(string $domain, string $smsnumber): DeleteAnSmsNumberConfig
    {
        return new DeleteAnSmsNumberConfig($this->client, '/domains/{domain}/smsnumbers/{smsnumber}', 'delete', ['domain' => $domain, 'smsnumber' => $smsnumber]);
    }

    /**
     * Get SMS Numbers for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetSmsNumbersForUserConfig Fluent configuration object
     */
    public function getSmsNumbersForUser(string $domain, string $user): GetSmsNumbersForUserConfig
    {
        return new GetSmsNumbersForUserConfig($this->client, '/domains/{domain}/users/{user}/smsnumbers', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Count SMS Numbers for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CountSmsNumbersForUserConfig Fluent configuration object
     */
    public function countSmsNumbersForUser(string $domain, string $user): CountSmsNumbersForUserConfig
    {
        return new CountSmsNumbersForUserConfig($this->client, '/domains/{domain}/users/{user}/smsnumbers/count', 'get', ['domain' => $domain, 'user' => $user]);
    }
}

class CreateSmsNumberConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function number(string $value): self
    {
        $this->data['number'] = $value;
        return $this;
    }

    public function application(string $value): self
    {
        $this->data['application'] = $value;
        return $this;
    }

    public function dest(string $value): self
    {
        $this->data['dest'] = $value;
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

class UpdateSmsNumberCopyConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function application(string $value): self
    {
        $this->data['application'] = $value;
        return $this;
    }

    public function dest(string $value): self
    {
        $this->data['dest'] = $value;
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
