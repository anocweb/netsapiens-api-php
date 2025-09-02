<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Configs/Configuration Definitions Endpoints v44.4
 */
class ConfigsConfigurationDefinitions
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read all Configuration Definitions
     *
     * @return ReadAllConfigurationDefinitionsConfig Fluent configuration object
     */
    public function readAllConfigurationDefinitions(): ReadAllConfigurationDefinitionsConfig
    {
        return new ReadAllConfigurationDefinitionsConfig($this->client, '/config-definitions', 'get', []);
    }

    /**
     * Create a Configuration Definition
     *
     * @return CreateAConfigurationDefinitionConfig Fluent configuration object
     */
    public function createAConfigurationDefinition(): CreateAConfigurationDefinitionConfig
    {
        return new CreateAConfigurationDefinitionConfig($this->client, '/config-definitions', 'post', []);
    }

    /**
     * Read a Specific Configuration Definition
     *
     * @param string $config_name Config-name
     * @return ReadASpecificConfigurationDefinitionConfig Fluent configuration object
     */
    public function readASpecificConfigurationDefinition(string $config_name): ReadASpecificConfigurationDefinitionConfig
    {
        return new ReadASpecificConfigurationDefinitionConfig($this->client, '/config-definitions/{config-name}', 'get', ['config-name' => $config_name]);
    }

    /**
     * Update a Configuration Definition
     *
     * @param string $config_name Config-name
     * @return UpdateAConfigurationDefinitionConfig Fluent configuration object
     */
    public function updateAConfigurationDefinition(string $config_name): UpdateAConfigurationDefinitionConfig
    {
        return new UpdateAConfigurationDefinitionConfig($this->client, '/config-definitions/{config-name}', 'put', ['config-name' => $config_name]);
    }

    /**
     * Delete Configuration Definition
     *
     * This will delete the configuration definition and all configurations that match the name.
     *
     * @param string $config_name Config-name
     * @return DeleteConfigurationDefinitionConfig Fluent configuration object
     */
    public function deleteConfigurationDefinition(string $config_name): DeleteConfigurationDefinitionConfig
    {
        return new DeleteConfigurationDefinitionConfig($this->client, '/config-definitions/{config-name}', 'delete', ['config-name' => $config_name]);
    }
}

class CreateAConfigurationDefinitionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function config_name(string $value): self
    {
        $this->data['config-name'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function default(string $value): self
    {
        $this->data['default'] = $value;
        return $this;
    }

    public function code_version(string $value): self
    {
        $this->data['code-version'] = $value;
        return $this;
    }

    public function data_type(string $value): self
    {
        $this->data['data-type'] = $value;
        return $this;
    }

    public function config_def_allow_hostname(string $value): self
    {
        $this->data['config-def-allow-hostname'] = $value;
        return $this;
    }

    public function config_def_allow_reseller_access(string $value): self
    {
        $this->data['config-def-allow-reseller-access'] = $value;
        return $this;
    }

    public function config_def_default_basic_user(string $value): self
    {
        $this->data['config-def-default-basic-user'] = $value;
        return $this;
    }

    public function config_def_default_call_center_supervisor(string $value): self
    {
        $this->data['config-def-default-call-center-supervisor'] = $value;
        return $this;
    }

    public function config_def_default_office_manager(string $value): self
    {
        $this->data['config-def-default-office-manager'] = $value;
        return $this;
    }

    public function config_def_default_reseller(string $value): self
    {
        $this->data['config-def-default-reseller'] = $value;
        return $this;
    }

    public function config_def_default_super_user(string $value): self
    {
        $this->data['config-def-default-super-user'] = $value;
        return $this;
    }

    public function tags(string $value): self
    {
        $this->data['tags'] = $value;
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

class UpdateAConfigurationDefinitionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function default(string $value): self
    {
        $this->data['default'] = $value;
        return $this;
    }

    public function code_version(string $value): self
    {
        $this->data['code-version'] = $value;
        return $this;
    }

    public function data_type(string $value): self
    {
        $this->data['data-type'] = $value;
        return $this;
    }

    public function config_def_allow_hostname(string $value): self
    {
        $this->data['config-def-allow-hostname'] = $value;
        return $this;
    }

    public function config_def_allow_reseller_access(string $value): self
    {
        $this->data['config-def-allow-reseller-access'] = $value;
        return $this;
    }

    public function config_def_default_basic_user(string $value): self
    {
        $this->data['config-def-default-basic-user'] = $value;
        return $this;
    }

    public function config_def_default_call_center_supervisor(string $value): self
    {
        $this->data['config-def-default-call-center-supervisor'] = $value;
        return $this;
    }

    public function config_def_default_office_manager(string $value): self
    {
        $this->data['config-def-default-office-manager'] = $value;
        return $this;
    }

    public function config_def_default_reseller(string $value): self
    {
        $this->data['config-def-default-reseller'] = $value;
        return $this;
    }

    public function config_def_default_super_user(string $value): self
    {
        $this->data['config-def-default-super-user'] = $value;
        return $this;
    }

    public function tags(string $value): self
    {
        $this->data['tags'] = $value;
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
