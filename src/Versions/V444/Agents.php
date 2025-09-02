<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Agents Endpoints v44.4
 */
class Agents
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Agents in Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @return ReadAgentsInCallQueueConfig Fluent configuration object
     */
    public function readAgentsInCallQueue(string $domain, string $callqueue): ReadAgentsInCallQueueConfig
    {
        return new ReadAgentsInCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents', 'get', ['domain' => $domain, 'callqueue' => $callqueue]);
    }

    /**
     * Add Agent to Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @return AddAgentToCallQueueConfig Fluent configuration object
     */
    public function addAgentToCallQueue(string $domain, string $callqueue): AddAgentToCallQueueConfig
    {
        return new AddAgentToCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents', 'post', ['domain' => $domain, 'callqueue' => $callqueue]);
    }

    /**
     * Read Agents in Domain
     *
     * @param string $domain Domain
     * @return ReadAgentsInDomainConfig Fluent configuration object
     */
    public function readAgentsInDomain(string $domain): ReadAgentsInDomainConfig
    {
        return new ReadAgentsInDomainConfig($this->client, '/domains/{domain}/agents', 'get', ['domain' => $domain]);
    }

    /**
     * Read Specific Agent in Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @return ReadSpecificAgentInCallQueueConfig Fluent configuration object
     */
    public function readSpecificAgentInCallQueue(string $domain, string $callqueue, string $callqueue_agent_id): ReadSpecificAgentInCallQueueConfig
    {
        return new ReadSpecificAgentInCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents/{callqueue-agent-id}', 'get', ['domain' => $domain, 'callqueue' => $callqueue, 'callqueue-agent-id' => $callqueue_agent_id]);
    }

    /**
     * Update Agent in Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @return UpdateAgentInCallQueueConfig Fluent configuration object
     */
    public function updateAgentInCallQueue(string $domain, string $callqueue, string $callqueue_agent_id): UpdateAgentInCallQueueConfig
    {
        return new UpdateAgentInCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents/{callqueue-agent-id}', 'put', ['domain' => $domain, 'callqueue' => $callqueue, 'callqueue-agent-id' => $callqueue_agent_id]);
    }

    /**
     * Remove Agent from Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @return RemoveAgentFromCallQueueConfig Fluent configuration object
     */
    public function removeAgentFromCallQueue(string $domain, string $callqueue, string $callqueue_agent_id): RemoveAgentFromCallQueueConfig
    {
        return new RemoveAgentFromCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents/{callqueue-agent-id}', 'delete', ['domain' => $domain, 'callqueue' => $callqueue, 'callqueue-agent-id' => $callqueue_agent_id]);
    }
}

class AddAgentToCallQueueConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function callqueue_agent_id(string $value): self
    {
        $this->data['callqueue-agent-id'] = $value;
        return $this;
    }

    public function callqueue(string $value): self
    {
        $this->data['callqueue'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function callqueue_agent_availability_type(string $value): self
    {
        $this->data['callqueue-agent-availability-type'] = $value;
        return $this;
    }

    public function callqueue_agent_wrap_up_allowance_seconds(int $value): self
    {
        $this->data['callqueue-agent-wrap-up-allowance-seconds'] = $value;
        return $this;
    }

    public function auto_answer_enabled(string $value): self
    {
        $this->data['auto-answer-enabled'] = $value;
        return $this;
    }

    public function callqueue_agent_dispatch_order_ordinal(int $value): self
    {
        $this->data['callqueue-agent-dispatch-order-ordinal'] = $value;
        return $this;
    }

    public function callqueue_agent_dispatch_queue_priority_ordinal(int $value): self
    {
        $this->data['callqueue-agent-dispatch-queue-priority-ordinal'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function callqueue_agent_answer_confirmation_enabled(string $value): self
    {
        $this->data['callqueue-agent-answer-confirmation-enabled'] = $value;
        return $this;
    }

    public function callqueue_agent_has_registered_devices(string $value): self
    {
        $this->data['callqueue-agent-has-registered-devices'] = $value;
        return $this;
    }

    public function callqueue_agent_availability_for_dispatch(string $value): self
    {
        $this->data['callqueue-agent-availability-for-dispatch'] = $value;
        return $this;
    }

    public function active_calls_total_current(int $value): self
    {
        $this->data['active-calls-total-current'] = $value;
        return $this;
    }

    public function last_modified_datetime(string $value): self
    {
        $this->data['last-modified-datetime'] = $value;
        return $this;
    }

    public function callqueue_agent_max_concurrent_sms_conversations(int $value): self
    {
        $this->data['callqueue-agent-max-concurrent-sms-conversations'] = $value;
        return $this;
    }

    public function last_callqueue_dispatch_datetime(string $value): self
    {
        $this->data['last-callqueue-dispatch-datetime'] = $value;
        return $this;
    }

    public function callqueue_agent_entry_type(string $value): self
    {
        $this->data['callqueue-agent-entry-type'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function name_full_name(string $value): self
    {
        $this->data['name-full-name'] = $value;
        return $this;
    }

    public function agent_name_first_name(string $value): self
    {
        $this->data['agent-name-first-name'] = $value;
        return $this;
    }

    public function agent_name_last_name(string $value): self
    {
        $this->data['agent-name-last-name'] = $value;
        return $this;
    }

    public function agent_department(string $value): self
    {
        $this->data['agent-department'] = $value;
        return $this;
    }

    public function agent_site(string $value): self
    {
        $this->data['agent-site'] = $value;
        return $this;
    }

    public function agent_user_scope(string $value): self
    {
        $this->data['agent-user-scope'] = $value;
        return $this;
    }

    public function agent_status_message(string $value): self
    {
        $this->data['agent-status-message'] = $value;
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

class UpdateAgentInCallQueueConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function callqueue_agent_availability_type(string $value): self
    {
        $this->data['callqueue-agent-availability-type'] = $value;
        return $this;
    }

    public function callqueue_agent_wrap_up_allowance_seconds(int $value): self
    {
        $this->data['callqueue-agent-wrap-up-allowance-seconds'] = $value;
        return $this;
    }

    public function auto_answer_enabled(string $value): self
    {
        $this->data['auto-answer-enabled'] = $value;
        return $this;
    }

    public function callqueue_agent_dispatch_order_ordinal(int $value): self
    {
        $this->data['callqueue-agent-dispatch-order-ordinal'] = $value;
        return $this;
    }

    public function callqueue_agent_dispatch_queue_priority_ordinal(int $value): self
    {
        $this->data['callqueue-agent-dispatch-queue-priority-ordinal'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function callqueue_agent_answer_confirmation_enabled(string $value): self
    {
        $this->data['callqueue-agent-answer-confirmation-enabled'] = $value;
        return $this;
    }

    public function callqueue_agent_has_registered_devices(string $value): self
    {
        $this->data['callqueue-agent-has-registered-devices'] = $value;
        return $this;
    }

    public function callqueue_agent_availability_for_dispatch(string $value): self
    {
        $this->data['callqueue-agent-availability-for-dispatch'] = $value;
        return $this;
    }

    public function active_calls_total_current(int $value): self
    {
        $this->data['active-calls-total-current'] = $value;
        return $this;
    }

    public function last_modified_datetime(string $value): self
    {
        $this->data['last-modified-datetime'] = $value;
        return $this;
    }

    public function callqueue_agent_max_concurrent_sms_conversations(int $value): self
    {
        $this->data['callqueue-agent-max-concurrent-sms-conversations'] = $value;
        return $this;
    }

    public function last_callqueue_dispatch_datetime(string $value): self
    {
        $this->data['last-callqueue-dispatch-datetime'] = $value;
        return $this;
    }

    public function callqueue_agent_entry_type(string $value): self
    {
        $this->data['callqueue-agent-entry-type'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function name_full_name(string $value): self
    {
        $this->data['name-full-name'] = $value;
        return $this;
    }

    public function agent_name_first_name(string $value): self
    {
        $this->data['agent-name-first-name'] = $value;
        return $this;
    }

    public function agent_name_last_name(string $value): self
    {
        $this->data['agent-name-last-name'] = $value;
        return $this;
    }

    public function agent_department(string $value): self
    {
        $this->data['agent-department'] = $value;
        return $this;
    }

    public function agent_site(string $value): self
    {
        $this->data['agent-site'] = $value;
        return $this;
    }

    public function agent_user_scope(string $value): self
    {
        $this->data['agent-user-scope'] = $value;
        return $this;
    }

    public function agent_status_message(string $value): self
    {
        $this->data['agent-status-message'] = $value;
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
