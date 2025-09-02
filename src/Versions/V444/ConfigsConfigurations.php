<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Configs/Configurations Endpoints v44.4
 */
class ConfigsConfigurations
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read a Specific Configuration
     *
     * @param string $config_name Config-name
     * @return ReadASpecificConfigurationConfig Fluent configuration object
     */
    public function readASpecificConfiguration(string $config_name): ReadASpecificConfigurationConfig
    {
        return new ReadASpecificConfigurationConfig($this->client, '/configurations/{config-name}', 'get', ['config-name' => $config_name]);
    }

    /**
     * Delete a Configuration
     *
     * @param string $config_name Config-name
     * @return DeleteAConfigurationConfig Fluent configuration object
     */
    public function deleteAConfiguration(string $config_name): DeleteAConfigurationConfig
    {
        return new DeleteAConfigurationConfig($this->client, '/configurations/{config-name}', 'delete', ['config-name' => $config_name]);
    }

    /**
     * Read all Configurations
     *
     * @return ReadAllConfigurationsConfig Fluent configuration object
     */
    public function readAllConfigurations(): ReadAllConfigurationsConfig
    {
        return new ReadAllConfigurationsConfig($this->client, '/configurations', 'get', []);
    }

    /**
     * Create a Configuration
     *
     * @return CreateAConfigurationConfig Fluent configuration object
     */
    public function createAConfiguration(): CreateAConfigurationConfig
    {
        return new CreateAConfigurationConfig($this->client, '/configurations', 'post', []);
    }

    /**
     * Update a Configuration
     *
     * If the configuration with the input fields does not exist, it will be created.
     *
     * @return UpdateAConfigurationConfig Fluent configuration object
     */
    public function updateAConfiguration(): UpdateAConfigurationConfig
    {
        return new UpdateAConfigurationConfig($this->client, '/configurations', 'put', []);
    }
}

class DeleteAConfigurationConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function admin_ui_account_type(string $value): self
    {
        $this->data['admin-ui-account-type'] = $value;
        return $this;
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function user_scope(string $value): self
    {
        $this->data['user-scope'] = $value;
        return $this;
    }

    public function core_server(string $value): self
    {
        $this->data['core-server'] = $value;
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

class CreateAConfigurationConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function config_name(string $value): self
    {
        $this->data['config-name'] = $value;
        return $this;
    }

    public function config_value(string $value): self
    {
        $this->data['config-value'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function admin_ui_account_type(string $value): self
    {
        $this->data['admin-ui-account-type'] = $value;
        return $this;
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function user_scope(string $value): self
    {
        $this->data['user-scope'] = $value;
        return $this;
    }

    public function core_server(string $value): self
    {
        $this->data['core-server'] = $value;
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

class UpdateAConfigurationConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function config_name(string $value): self
    {
        $this->data['config-name'] = $value;
        return $this;
    }

    public function config_value(string $value): self
    {
        $this->data['config-value'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function admin_ui_account_type(string $value): self
    {
        $this->data['admin-ui-account-type'] = $value;
        return $this;
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function user_scope(string $value): self
    {
        $this->data['user-scope'] = $value;
        return $this;
    }

    public function core_server(string $value): self
    {
        $this->data['core-server'] = $value;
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
