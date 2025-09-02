<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Meetings/Event Logs Endpoints v44.4
 */
class MeetingsEventLogs
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Create a Meeting Log Event
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $id Id
     * @param string $instance Instance
     * @return CreateAMeetingLogEventConfig Fluent configuration object
     */
    public function createAMeetingLogEvent(string $domain, string $user, string $id, string $instance): CreateAMeetingLogEventConfig
    {
        return new CreateAMeetingLogEventConfig($this->client, '/domains/{domain}/users/{user}/meetings/{id}/instance/{instance}/log', 'post', ['domain' => $domain, 'user' => $user, 'id' => $id, 'instance' => $instance]);
    }

    /**
     * Read Meeting Events
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $id Id
     * @param string $instance Instance
     * @return ReadMeetingEventsConfig Fluent configuration object
     */
    public function readMeetingEvents(string $domain, string $user, string $id, string $instance): ReadMeetingEventsConfig
    {
        return new ReadMeetingEventsConfig($this->client, '/domains/{domain}/users/{user}/meetings/{id}/instance/{instance}/log', 'get', ['domain' => $domain, 'user' => $user, 'id' => $id, 'instance' => $instance]);
    }
}

class CreateAMeetingLogEventConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function event(string $value): self
    {
        $this->data['event'] = $value;
        return $this;
    }

    public function source_id(string $value): self
    {
        $this->data['source_id'] = $value;
        return $this;
    }

    public function source_type(string $value): self
    {
        $this->data['source_type'] = $value;
        return $this;
    }

    public function target(string $value): self
    {
        $this->data['target'] = $value;
        return $this;
    }

    public function details(array $value): self
    {
        $this->data['details'] = $value;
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
