<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Call Queues Endpoints v44.4
 */
class CallQueues
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Call Queues in Domain
     *
     * @param string $domain Domain
     * @return ReadCallQueuesInDomainConfig Fluent configuration object
     */
    public function readCallQueuesInDomain(string $domain): ReadCallQueuesInDomainConfig
    {
        return new ReadCallQueuesInDomainConfig($this->client, '/domains/{domain}/callqueues', 'get', ['domain' => $domain]);
    }

    /**
     * Create Call Queue in Domain
     *
     * @param string $domain Domain
     * @return CreateCallQueueInDomainConfig Fluent configuration object
     */
    public function createCallQueueInDomain(string $domain): CreateCallQueueInDomainConfig
    {
        return new CreateCallQueueInDomainConfig($this->client, '/domains/{domain}/callqueues', 'post', ['domain' => $domain]);
    }

    /**
     * Update Call Queue in Domain
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @return UpdateCallQueueInDomainConfig Fluent configuration object
     */
    public function updateCallQueueInDomain(string $domain, string $callqueue): UpdateCallQueueInDomainConfig
    {
        return new UpdateCallQueueInDomainConfig($this->client, '/domains/{domain}/callqueues/{callqueue}', 'put', ['domain' => $domain, 'callqueue' => $callqueue]);
    }

    /**
     * Delete Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @return DeleteCallQueueConfig Fluent configuration object
     */
    public function deleteCallQueue(string $domain, string $callqueue): DeleteCallQueueConfig
    {
        return new DeleteCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}', 'delete', ['domain' => $domain, 'callqueue' => $callqueue]);
    }

    /**
     * Read Specific Call Queue
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @return ReadSpecificCallQueueConfig Fluent configuration object
     */
    public function readSpecificCallQueue(string $domain, string $callqueue): ReadSpecificCallQueueConfig
    {
        return new ReadSpecificCallQueueConfig($this->client, '/domains/{domain}/callqueues/{callqueue}', 'get', ['domain' => $domain, 'callqueue' => $callqueue]);
    }
}

class CreateCallQueueInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function callqueue(string $value): self
    {
        $this->data['callqueue'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function callqueue_dispatch_type(string $value): self
    {
        $this->data['callqueue-dispatch-type'] = $value;
        return $this;
    }

    public function callqueue_calculate_statistics(string $value): self
    {
        $this->data['callqueue-calculate-statistics'] = $value;
        return $this;
    }

    public function active_queued_calls_total_current(int $value): self
    {
        $this->data['active-queued-calls-total-current'] = $value;
        return $this;
    }

    public function callqueue_agent_dispatch_timeout_seconds(int $value): self
    {
        $this->data['callqueue-agent-dispatch-timeout-seconds'] = $value;
        return $this;
    }

    public function callqueue_count_agents_available(int $value): self
    {
        $this->data['callqueue-count-agents-available'] = $value;
        return $this;
    }

    public function callqueue_count_agents_total(int $value): self
    {
        $this->data['callqueue-count-agents-total'] = $value;
        return $this;
    }

    public function callqueue_debug(string $value): self
    {
        $this->data['callqueue-debug'] = $value;
        return $this;
    }

    public function callqueue_force_full_intro_playback(string $value): self
    {
        $this->data['callqueue-force-full-intro-playback'] = $value;
        return $this;
    }

    public function callqueue_max_callback_queueing_hours(int $value): self
    {
        $this->data['callqueue-max-callback-queueing-hours'] = $value;
        return $this;
    }

    public function callqueue_max_current_callers_to_accept_new_callers(int $value): self
    {
        $this->data['callqueue-max-current-callers-to-accept-new-callers'] = $value;
        return $this;
    }

    public function callqueue_max_current_wait_to_accept_new_callers_seconds(int $value): self
    {
        $this->data['callqueue-max-current-wait-to-accept-new-callers-seconds'] = $value;
        return $this;
    }

    public function callqueue_max_wait_timeout_minutes(int $value): self
    {
        $this->data['callqueue-max-wait-timeout-minutes'] = $value;
        return $this;
    }

    public function callqueue_require_available_agents_to_accept_new_callers(string $value): self
    {
        $this->data['callqueue-require-available-agents-to-accept-new-callers'] = $value;
        return $this;
    }

    public function callqueue_source_match(string $value): self
    {
        $this->data['callqueue-source-match'] = $value;
        return $this;
    }

    public function callqueue_sms_enable(string $value): self
    {
        $this->data['callqueue-sms-enable'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_initiate_chat(string $value): self
    {
        $this->data['callqueue-sms-phrase-initiate-chat'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_initiate_success(string $value): self
    {
        $this->data['callqueue-sms-phrase-initiate-success'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_initiation_fail(string $value): self
    {
        $this->data['callqueue-sms-phrase-initiation-fail '] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_no_agents_available(string $value): self
    {
        $this->data['callqueue-sms-phrase-no-agents-available'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_terminate_chat(string $value): self
    {
        $this->data['callqueue-sms-phrase-terminate-chat'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_terminate_success(string $value): self
    {
        $this->data['callqueue-sms-phrase-terminate-success'] = $value;
        return $this;
    }

    public function callqueue_agent_auto_logout_after_missed(string $value): self
    {
        $this->data['callqueue-agent-auto-logout-after-missed'] = $value;
        return $this;
    }

    public function callqueue_sim_ring_1st_round(int $value): self
    {
        $this->data['callqueue-sim-ring-1st-round'] = $value;
        return $this;
    }

    public function callqueue_sim_ring_increment(int $value): self
    {
        $this->data['callqueue-sim-ring-increment'] = $value;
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

class UpdateCallQueueInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function callqueue_dispatch_type(string $value): self
    {
        $this->data['callqueue-dispatch-type'] = $value;
        return $this;
    }

    public function callqueue_calculate_statistics(string $value): self
    {
        $this->data['callqueue-calculate-statistics'] = $value;
        return $this;
    }

    public function active_queued_calls_total_current(int $value): self
    {
        $this->data['active-queued-calls-total-current'] = $value;
        return $this;
    }

    public function callqueue_agent_dispatch_timeout_seconds(int $value): self
    {
        $this->data['callqueue-agent-dispatch-timeout-seconds'] = $value;
        return $this;
    }

    public function callqueue_count_agents_available(int $value): self
    {
        $this->data['callqueue-count-agents-available'] = $value;
        return $this;
    }

    public function callqueue_count_agents_total(int $value): self
    {
        $this->data['callqueue-count-agents-total'] = $value;
        return $this;
    }

    public function callqueue_debug(string $value): self
    {
        $this->data['callqueue-debug'] = $value;
        return $this;
    }

    public function callqueue_force_full_intro_playback(string $value): self
    {
        $this->data['callqueue-force-full-intro-playback'] = $value;
        return $this;
    }

    public function callqueue_max_callback_queueing_hours(int $value): self
    {
        $this->data['callqueue-max-callback-queueing-hours'] = $value;
        return $this;
    }

    public function callqueue_max_current_callers_to_accept_new_callers(int $value): self
    {
        $this->data['callqueue-max-current-callers-to-accept-new-callers'] = $value;
        return $this;
    }

    public function callqueue_max_current_wait_to_accept_new_callers_seconds(int $value): self
    {
        $this->data['callqueue-max-current-wait-to-accept-new-callers-seconds'] = $value;
        return $this;
    }

    public function callqueue_max_wait_timeout_minutes(int $value): self
    {
        $this->data['callqueue-max-wait-timeout-minutes'] = $value;
        return $this;
    }

    public function callqueue_require_available_agents_to_accept_new_callers(string $value): self
    {
        $this->data['callqueue-require-available-agents-to-accept-new-callers'] = $value;
        return $this;
    }

    public function callqueue_source_match(string $value): self
    {
        $this->data['callqueue-source-match'] = $value;
        return $this;
    }

    public function callqueue_sms_enable(string $value): self
    {
        $this->data['callqueue-sms-enable'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_initiate_chat(string $value): self
    {
        $this->data['callqueue-sms-phrase-initiate-chat'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_initiate_success(string $value): self
    {
        $this->data['callqueue-sms-phrase-initiate-success'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_initiation_fail(string $value): self
    {
        $this->data['callqueue-sms-phrase-initiation-fail '] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_no_agents_available(string $value): self
    {
        $this->data['callqueue-sms-phrase-no-agents-available'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_terminate_chat(string $value): self
    {
        $this->data['callqueue-sms-phrase-terminate-chat'] = $value;
        return $this;
    }

    public function callqueue_sms_phrase_terminate_success(string $value): self
    {
        $this->data['callqueue-sms-phrase-terminate-success'] = $value;
        return $this;
    }

    public function callqueue_agent_auto_logout_after_missed(string $value): self
    {
        $this->data['callqueue-agent-auto-logout-after-missed'] = $value;
        return $this;
    }

    public function callqueue_sim_ring_1st_round(int $value): self
    {
        $this->data['callqueue-sim-ring-1st-round'] = $value;
        return $this;
    }

    public function callqueue_sim_ring_increment(int $value): self
    {
        $this->data['callqueue-sim-ring-increment'] = $value;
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
