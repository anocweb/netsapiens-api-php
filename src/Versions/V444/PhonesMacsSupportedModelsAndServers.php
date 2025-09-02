<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * Phones/Macs/Supported Models and Servers Endpoints v44.4
 */
class PhonesMacsSupportedModelsAndServers
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get list of Supported/Provisionable Models
     *
     * @return GetListOfSupportedprovisionableModelsConfig Fluent configuration object
     */
    public function getListOfSupportedprovisionableModels(): GetListOfSupportedprovisionableModelsConfig
    {
        return new GetListOfSupportedprovisionableModelsConfig($this->client, '/phones/models', 'get', []);
    }

    /**
     * Get list of Supported/Provisionable by Vendor
     *
     * @return GetListOfSupportedprovisionableByVendorConfig Fluent configuration object
     */
    public function getListOfSupportedprovisionableByVendor(): GetListOfSupportedprovisionableByVendorConfig
    {
        return new GetListOfSupportedprovisionableByVendorConfig($this->client, '/phones/models', 'get', []);
    }

    /**
     * Get details of Specific Model
     *
     * @return GetDetailsOfSpecificModelConfig Fluent configuration object
     */
    public function getDetailsOfSpecificModel(): GetDetailsOfSpecificModelConfig
    {
        return new GetDetailsOfSpecificModelConfig($this->client, '/phones/models', 'get', []);
    }

    /**
     * Get list of Provisionable Server Profiles
     *
     * @return GetListOfProvisionableServerProfilesConfig Fluent configuration object
     */
    public function getListOfProvisionableServerProfiles(): GetListOfProvisionableServerProfilesConfig
    {
        return new GetListOfProvisionableServerProfilesConfig($this->client, '/phones/servers', 'get', []);
    }

    /**
     * Read Provisionable Server Details
     *
     * @param string $server Server
     * @return ReadProvisionableServerDetailsConfig Fluent configuration object
     */
    public function readProvisionableServerDetails(string $server): ReadProvisionableServerDetailsConfig
    {
        return new ReadProvisionableServerDetailsConfig($this->client, '/phones/servers/{server}', 'get', ['server' => $server]);
    }
}
