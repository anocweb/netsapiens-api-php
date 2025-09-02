<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Calls Endpoints v44.4
 */
class Calls
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Active Calls In Domain
     *
     * @param string $domain Domain
     * @return ReadActiveCallsInDomainConfig Fluent configuration object
     */
    public function readActiveCallsInDomain(string $domain): ReadActiveCallsInDomainConfig
    {
        return new ReadActiveCallsInDomainConfig($this->client, '/domains/{domain}/calls', 'get', ['domain' => $domain]);
    }

    /**
     * Count Active Calls In Domain
     *
     * @param string $domain Domain
     * @return CountActiveCallsInDomainConfig Fluent configuration object
     */
    public function countActiveCallsInDomain(string $domain): CountActiveCallsInDomainConfig
    {
        return new CountActiveCallsInDomainConfig($this->client, '/domains/{domain}/calls/count', 'get', ['domain' => $domain]);
    }

    /**
     * Read Active Calls for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadActiveCallsForUserConfig Fluent configuration object
     */
    public function readActiveCallsForUser(string $domain, string $user): ReadActiveCallsForUserConfig
    {
        return new ReadActiveCallsForUserConfig($this->client, '/domains/{domain}/users/{user}/calls', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Make a new Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @return MakeANewCallConfig Fluent configuration object
     */
    public function makeANewCall(string $domain, string $user): MakeANewCallConfig
    {
        return new MakeANewCallConfig($this->client, '/domains/{domain}/users/{user}/calls', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Read Specific Actice Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $callid Callid
     * @return ReadSpecificActiceCallConfig Fluent configuration object
     */
    public function readSpecificActiceCall(string $domain, string $user, string $callid): ReadSpecificActiceCallConfig
    {
        return new ReadSpecificActiceCallConfig($this->client, '/domains/{domain}/users/{user}/calls/{callid}', 'get', ['domain' => $domain, 'user' => $user, 'callid' => $callid]);
    }

    /**
     * Disconnect Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $call_id Call_id
     * @return DisconnectCallConfig Fluent configuration object
     */
    public function disconnectCall(string $domain, string $user, string $call_id): DisconnectCallConfig
    {
        return new DisconnectCallConfig($this->client, '/domains/{domain}/users/{user}/calls/{call_id}', 'delete', ['domain' => $domain, 'user' => $user, 'call_id' => $call_id]);
    }

    /**
     * Transfer Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $call_id Call_id
     * @return TransferCallConfig Fluent configuration object
     */
    public function transferCall(string $domain, string $user, string $call_id): TransferCallConfig
    {
        return new TransferCallConfig($this->client, '/domains/{domain}/users/{user}/calls/{call_id}/transfer', 'patch', ['domain' => $domain, 'user' => $user, 'call_id' => $call_id]);
    }

    /**
     * Answer Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $call_id Call_id
     * @return AnswerCallConfig Fluent configuration object
     */
    public function answerCall(string $domain, string $user, string $call_id): AnswerCallConfig
    {
        return new AnswerCallConfig($this->client, '/domains/{domain}/users/{user}/calls/{call_id}/answer', 'patch', ['domain' => $domain, 'user' => $user, 'call_id' => $call_id]);
    }

    /**
     * Hold Active Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $call_id Call_id
     * @return HoldActiveCallConfig Fluent configuration object
     */
    public function holdActiveCall(string $domain, string $user, string $call_id): HoldActiveCallConfig
    {
        return new HoldActiveCallConfig($this->client, '/domains/{domain}/users/{user}/calls/{call_id}/hold', 'patch', ['domain' => $domain, 'user' => $user, 'call_id' => $call_id]);
    }

    /**
     * Un-Hold Active Call
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $call_id Call_id
     * @return UnHoldActiveCallConfig Fluent configuration object
     */
    public function unHoldActiveCall(string $domain, string $user, string $call_id): UnHoldActiveCallConfig
    {
        return new UnHoldActiveCallConfig($this->client, '/domains/{domain}/users/{user}/calls/{call_id}/unhold', 'patch', ['domain' => $domain, 'user' => $user, 'call_id' => $call_id]);
    }
}

class MakeANewCallConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function call_id(string $value): self
    {
        $this->data['call-id'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function call_term_user(string $value): self
    {
        $this->data['call-term-user'] = $value;
        return $this;
    }

    public function call_orig_user(string $value): self
    {
        $this->data['call-orig-user'] = $value;
        return $this;
    }

    public function auto_answer_enabled(string $value): self
    {
        $this->data['auto-answer-enabled'] = $value;
        return $this;
    }

    public function caller_id_number(string $value): self
    {
        $this->data['caller-id-number'] = $value;
        return $this;
    }

    public function callback_caller_id_number(string $value): self
    {
        $this->data['callback-caller-id-number'] = $value;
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

class TransferCallConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function call_term_user(string $value): self
    {
        $this->data['call-term-user'] = $value;
        return $this;
    }

    public function hostname(string $value): self
    {
        $this->data['hostname'] = $value;
        return $this;
    }

    public function call_destination_session_id(string $value): self
    {
        $this->data['call-destination-session-id'] = $value;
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

class AnswerCallConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function call_term_user(string $value): self
    {
        $this->data['call-term-user'] = $value;
        return $this;
    }

    public function hostname(string $value): self
    {
        $this->data['hostname'] = $value;
        return $this;
    }

    public function call_destination_session_id(string $value): self
    {
        $this->data['call-destination-session-id'] = $value;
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
