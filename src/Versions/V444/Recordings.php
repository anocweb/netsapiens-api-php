<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Recordings Endpoints v44.4
 */
class Recordings
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Specific Recording as a Party
     *
     * A user who is a party to a call may request the recording data for that call.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $callid Callid
     * @return GetSpecificRecordingAsAPartyConfig Fluent configuration object
     */
    public function getSpecificRecordingAsAParty(string $domain, string $user, string $callid): GetSpecificRecordingAsAPartyConfig
    {
        return new GetSpecificRecordingAsAPartyConfig($this->client, '/domains/{domain}/users/{user}/recordings/{callid}', 'get', ['domain' => $domain, 'user' => $user, 'callid' => $callid]);
    }

    /**
     * Get Specific Recording as a Non-Party
     *
     * A user with sufficient scope may request recording data for calls to which they were not a party - but which are within their purview - using the domain and callid.
     *
     * @param string $domain Domain
     * @param string $callid Callid
     * @return GetSpecificRecordingAsANonpartyConfig Fluent configuration object
     */
    public function getSpecificRecordingAsANonparty(string $domain, string $callid): GetSpecificRecordingAsANonpartyConfig
    {
        return new GetSpecificRecordingAsANonpartyConfig($this->client, '/domains/{domain}/recordings/{callid}', 'get', ['domain' => $domain, 'callid' => $callid]);
    }

    /**
     * Update Specific Recording
     *
     * @param string $domain Domain
     * @param string $aor Aor
     * @return UpdateSpecificRecordingConfig Fluent configuration object
     */
    public function updateSpecificRecording(string $domain, string $aor): UpdateSpecificRecordingConfig
    {
        return new UpdateSpecificRecordingConfig($this->client, '/domains/{domain}/recordings/{aor}', 'put', ['domain' => $domain, 'aor' => $aor]);
    }
}

class UpdateSpecificRecordingConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function status(string $value): self
    {
        $this->data['status'] = $value;
        return $this;
    }

    public function call_id(string $value): self
    {
        $this->data['call_id'] = $value;
        return $this;
    }

    public function time_open(string $value): self
    {
        $this->data['time_open'] = $value;
        return $this;
    }

    public function time_close(string $value): self
    {
        $this->data['time_close'] = $value;
        return $this;
    }

    public function duration(string $value): self
    {
        $this->data['duration'] = $value;
        return $this;
    }

    public function size(string $value): self
    {
        $this->data['size'] = $value;
        return $this;
    }

    public function size_3(string $value): self
    {
        $this->data['size_3'] = $value;
        return $this;
    }

    public function time(string $value): self
    {
        $this->data['time'] = $value;
        return $this;
    }

    public function geo_id(string $value): self
    {
        $this->data['geo_id'] = $value;
        return $this;
    }

    public function url(string $value): self
    {
        $this->data['url'] = $value;
        return $this;
    }

    public function aor(string $value): self
    {
        $this->data['aor'] = $value;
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
