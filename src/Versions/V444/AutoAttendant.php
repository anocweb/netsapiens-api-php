<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Auto Attendant Endpoints v44.4
 */
class AutoAttendant
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Create Auto Attendant
     *
     * @param string $domain Domain
     * @return CreateAutoAttendantConfig Fluent configuration object
     */
    public function createAutoAttendant(string $domain): CreateAutoAttendantConfig
    {
        return new CreateAutoAttendantConfig($this->client, '/domains/{domain}/autoattendants', 'post', ['domain' => $domain]);
    }

    /**
     * Read Auto Attendants
     *
     * @param string $domain Domain
     * @return ReadAutoAttendantsConfig Fluent configuration object
     */
    public function readAutoAttendants(string $domain): ReadAutoAttendantsConfig
    {
        return new ReadAutoAttendantsConfig($this->client, '/domains/{domain}/autoattendants', 'get', ['domain' => $domain]);
    }

    /**
     * Read Specific Auto Attendant
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $prompt Prompt
     * @return ReadSpecificAutoAttendantConfig Fluent configuration object
     */
    public function readSpecificAutoAttendant(string $domain, string $user, string $prompt): ReadSpecificAutoAttendantConfig
    {
        return new ReadSpecificAutoAttendantConfig($this->client, '/domains/{domain}/users/{user}/autoattendants/{prompt}', 'get', ['domain' => $domain, 'user' => $user, 'prompt' => $prompt]);
    }

    /**
     * Update Specific Auto Attendant
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $prompt Prompt
     * @return UpdateSpecificAutoAttendantConfig Fluent configuration object
     */
    public function updateSpecificAutoAttendant(string $domain, string $user, string $prompt): UpdateSpecificAutoAttendantConfig
    {
        return new UpdateSpecificAutoAttendantConfig($this->client, '/domains/{domain}/users/{user}/autoattendants/{prompt}', 'put', ['domain' => $domain, 'user' => $user, 'prompt' => $prompt]);
    }
}

class CreateAutoAttendantConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function attendant_name(string $value): self
    {
        $this->data['attendant-name'] = $value;
        return $this;
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function time_frame(string $value): self
    {
        $this->data['time-frame'] = $value;
        return $this;
    }

    public function auto_attendant(string $value): self
    {
        $this->data['auto-attendant'] = $value;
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

class UpdateSpecificAutoAttendantConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function attendant_name(string $value): self
    {
        $this->data['attendant-name'] = $value;
        return $this;
    }

    public function auto_attendant(string $value): self
    {
        $this->data['auto-attendant'] = $value;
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
