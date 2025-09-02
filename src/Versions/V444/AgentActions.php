<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * Agent Actions Endpoints v44.4
 */
class AgentActions
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Agent Login
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @return AgentLoginConfig Fluent configuration object
     */
    public function agentLogin(string $domain, string $callqueue, string $callqueue_agent_id): AgentLoginConfig
    {
        return new AgentLoginConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents/{callqueue-agent-id}/login', 'patch', ['domain' => $domain, 'callqueue' => $callqueue, 'callqueue-agent-id' => $callqueue_agent_id]);
    }

    /**
     * Agent Logout
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @return AgentLogoutConfig Fluent configuration object
     */
    public function agentLogout(string $domain, string $callqueue, string $callqueue_agent_id): AgentLogoutConfig
    {
        return new AgentLogoutConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents/{callqueue-agent-id}/logout', 'patch', ['domain' => $domain, 'callqueue' => $callqueue, 'callqueue-agent-id' => $callqueue_agent_id]);
    }

    /**
     * Agent Single Call
     *
     * @param string $domain Domain
     * @param string $callqueue Callqueue
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @return AgentSingleCallConfig Fluent configuration object
     */
    public function agentSingleCall(string $domain, string $callqueue, string $callqueue_agent_id): AgentSingleCallConfig
    {
        return new AgentSingleCallConfig($this->client, '/domains/{domain}/callqueues/{callqueue}/agents/{callqueue-agent-id}/onecall', 'patch', ['domain' => $domain, 'callqueue' => $callqueue, 'callqueue-agent-id' => $callqueue_agent_id]);
    }

    /**
     * Agent Set Offline Status
     *
     * @param string $domain Domain
     * @param string $callqueue_agent_id Callqueue-agent-id
     * @param string $status Status
     * @return AgentSetOfflineStatusConfig Fluent configuration object
     */
    public function agentSetOfflineStatus(string $domain, string $callqueue_agent_id, string $status): AgentSetOfflineStatusConfig
    {
        return new AgentSetOfflineStatusConfig($this->client, '/domains/{domain}/callqueues/all/agents/{callqueue-agent-id}/{status}', 'patch', ['domain' => $domain, 'callqueue-agent-id' => $callqueue_agent_id, 'status' => $status]);
    }
}
