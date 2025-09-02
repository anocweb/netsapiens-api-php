<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * Call Traces & Cradle to Grave Endpoints v44.4
 */
class CallTracesCradleToGrave
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Call Trace (SIPFlow) For Call
     *
     * @return GetCallTraceSipflowForCallConfig Fluent configuration object
     */
    public function getCallTraceSipflowForCall(): GetCallTraceSipflowForCallConfig
    {
        return new GetCallTraceSipflowForCallConfig($this->client, '/sipflow', 'get', []);
    }

    /**
     * Get Cradle to Grave Info For Call
     *
     * @return GetCradleToGraveInfoForCallConfig Fluent configuration object
     */
    public function getCradleToGraveInfoForCall(): GetCradleToGraveInfoForCallConfig
    {
        return new GetCradleToGraveInfoForCallConfig($this->client, '/sipflow', 'get', []);
    }

    /**
     * Get CSV of call trace For Call
     *
     * @return GetCsvOfCallTraceForCallConfig Fluent configuration object
     */
    public function getCsvOfCallTraceForCall(): GetCsvOfCallTraceForCallConfig
    {
        return new GetCsvOfCallTraceForCallConfig($this->client, '/sipflow', 'get', []);
    }
}
