<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Timeframe Endpoints v44.4
 */
class Timeframe
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Timeframes for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadTimeframesForAUserConfig Fluent configuration object
     */
    public function readTimeframesForAUser(string $domain, string $user): ReadTimeframesForAUserConfig
    {
        return new ReadTimeframesForAUserConfig($this->client, '/domains/{domain}/users/{user}/timeframes', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create Timeframe for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateTimeframeForAUserConfig Fluent configuration object
     */
    public function createTimeframeForAUser(string $domain, string $user): CreateTimeframeForAUserConfig
    {
        return new CreateTimeframeForAUserConfig($this->client, '/domains/{domain}/users/{user}/timeframes', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Read Timeframes for a Domain (Shared)
     *
     * @param string $domain Domain
     * @return ReadTimeframesForADomainSharedConfig Fluent configuration object
     */
    public function readTimeframesForADomainShared(string $domain): ReadTimeframesForADomainSharedConfig
    {
        return new ReadTimeframesForADomainSharedConfig($this->client, '/domains/{domain}/timeframes', 'get', ['domain' => $domain]);
    }

    /**
     * Create Timeframe for a Domain (Shared)
     *
     * @param string $domain Domain
     * @return CreateTimeframeForADomainSharedConfig Fluent configuration object
     */
    public function createTimeframeForADomainShared(string $domain): CreateTimeframeForADomainSharedConfig
    {
        return new CreateTimeframeForADomainSharedConfig($this->client, '/domains/{domain}/timeframes', 'post', ['domain' => $domain]);
    }

    /**
     * Update Timeframe for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $timeframe Timeframe
     * @return UpdateTimeframeForAUserConfig Fluent configuration object
     */
    public function updateTimeframeForAUser(string $domain, string $user, string $timeframe): UpdateTimeframeForAUserConfig
    {
        return new UpdateTimeframeForAUserConfig($this->client, '/domains/{domain}/users/{user}/timeframes/{timeframe}', 'put', ['domain' => $domain, 'user' => $user, 'timeframe' => $timeframe]);
    }

    /**
     * Delete Timeframe for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $timeframe Timeframe
     * @return DeleteTimeframeForAUserConfig Fluent configuration object
     */
    public function deleteTimeframeForAUser(string $domain, string $user, string $timeframe): DeleteTimeframeForAUserConfig
    {
        return new DeleteTimeframeForAUserConfig($this->client, '/domains/{domain}/users/{user}/timeframes/{timeframe}', 'delete', ['domain' => $domain, 'user' => $user, 'timeframe' => $timeframe]);
    }

    /**
     * Read Specific Timeframe for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $timeframe Timeframe
     * @return ReadSpecificTimeframeForAUserConfig Fluent configuration object
     */
    public function readSpecificTimeframeForAUser(string $domain, string $user, string $timeframe): ReadSpecificTimeframeForAUserConfig
    {
        return new ReadSpecificTimeframeForAUserConfig($this->client, '/domains/{domain}/users/{user}/timeframes/{timeframe}', 'get', ['domain' => $domain, 'user' => $user, 'timeframe' => $timeframe]);
    }

    /**
     * Update Timeframe for a Domain (Shared)
     *
     * @param string $domain Domain
     * @param string $timeframe Timeframe
     * @return UpdateTimeframeForADomainSharedConfig Fluent configuration object
     */
    public function updateTimeframeForADomainShared(string $domain, string $timeframe): UpdateTimeframeForADomainSharedConfig
    {
        return new UpdateTimeframeForADomainSharedConfig($this->client, '/domains/{domain}/timeframes/{timeframe}', 'put', ['domain' => $domain, 'timeframe' => $timeframe]);
    }

    /**
     * Delete Timeframe for a Domain (Shared)
     *
     * @param string $domain Domain
     * @param string $timeframe Timeframe
     * @return DeleteTimeframeForADomainSharedConfig Fluent configuration object
     */
    public function deleteTimeframeForADomainShared(string $domain, string $timeframe): DeleteTimeframeForADomainSharedConfig
    {
        return new DeleteTimeframeForADomainSharedConfig($this->client, '/domains/{domain}/timeframes/{timeframe}', 'delete', ['domain' => $domain, 'timeframe' => $timeframe]);
    }

    /**
     * Read Specific Timeframe for a Domain (Shared)
     *
     * @param string $domain Domain
     * @param string $timeframe Timeframe
     * @return ReadSpecificTimeframeForADomainSharedConfig Fluent configuration object
     */
    public function readSpecificTimeframeForADomainShared(string $domain, string $timeframe): ReadSpecificTimeframeForADomainSharedConfig
    {
        return new ReadSpecificTimeframeForADomainSharedConfig($this->client, '/domains/{domain}/timeframes/{timeframe}', 'get', ['domain' => $domain, 'timeframe' => $timeframe]);
    }
}

class CreateTimeframeForAUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function syncrhonous(string $value): self
    {
        $this->data['syncrhonous'] = $value;
        return $this;
    }

    public function time_frame(string $value): self
    {
        $this->data['time-frame'] = $value;
        return $this;
    }

    public function time_range_data(array $value): self
    {
        $this->data['time-range-data'] = $value;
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

class CreateTimeframeForADomainSharedConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function syncrhonous(string $value): self
    {
        $this->data['syncrhonous'] = $value;
        return $this;
    }

    public function time_frame(string $value): self
    {
        $this->data['time-frame'] = $value;
        return $this;
    }

    public function time_range_data(array $value): self
    {
        $this->data['time-range-data'] = $value;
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

class UpdateTimeframeForAUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function syncrhonous(string $value): self
    {
        $this->data['syncrhonous'] = $value;
        return $this;
    }

    public function time_range_data(array $value): self
    {
        $this->data['time-range-data'] = $value;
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

class UpdateTimeframeForADomainSharedConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function time_frame(string $value): self
    {
        $this->data['time-frame'] = $value;
        return $this;
    }

    public function time_range_data(array $value): self
    {
        $this->data['time-range-data'] = $value;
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
