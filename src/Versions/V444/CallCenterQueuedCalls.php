<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * Call Center/QueuedCalls Endpoints v44.4
 */
class CallCenterQueuedCalls
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Queued Calls
     *
     * @param string $domain Domain
     * @param string $queue Queue
     * @return ReadQueuedCallsConfig Fluent configuration object
     */
    public function readQueuedCalls(string $domain, string $queue): ReadQueuedCallsConfig
    {
        return new ReadQueuedCallsConfig($this->client, '/domains/{domain}/queuedcall/{queue}', 'get', ['domain' => $domain, 'queue' => $queue]);
    }
}
