<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Resellers Endpoints v44.4
 */
class Resellers
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Resellers
     *
     * @return GetResellersConfig Fluent configuration object
     */
    public function getResellers(): GetResellersConfig
    {
        return new GetResellersConfig($this->client, '/resellers', 'get', []);
    }

    /**
     * Create Reseller
     *
     * @return CreateResellerConfig Fluent configuration object
     */
    public function createReseller(): CreateResellerConfig
    {
        return new CreateResellerConfig($this->client, '/resellers', 'post', []);
    }

    /**
     * Update Reseller
     *
     * @param string $reseller Reseller
     * @return UpdateResellerConfig Fluent configuration object
     */
    public function updateReseller(string $reseller): UpdateResellerConfig
    {
        return new UpdateResellerConfig($this->client, '/resellers/{reseller}', 'put', ['reseller' => $reseller]);
    }

    /**
     * Delete Reseller
     *
     * @param string $reseller Reseller
     * @return DeleteResellerConfig Fluent configuration object
     */
    public function deleteReseller(string $reseller): DeleteResellerConfig
    {
        return new DeleteResellerConfig($this->client, '/resellers/{reseller}', 'delete', ['reseller' => $reseller]);
    }

    /**
     * Get Specific Reseller
     *
     * @param string $reseller Reseller
     * @return GetSpecificResellerConfig Fluent configuration object
     */
    public function getSpecificReseller(string $reseller): GetSpecificResellerConfig
    {
        return new GetSpecificResellerConfig($this->client, '/resellers/{reseller}', 'get', ['reseller' => $reseller]);
    }
}

class CreateResellerConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function domains_total(int $value): self
    {
        $this->data['domains-total'] = $value;
        return $this;
    }

    public function users_total(int $value): self
    {
        $this->data['users-total'] = $value;
        return $this;
    }

    public function email_send_smtp_hostname(string $value): self
    {
        $this->data['email-send-smtp-hostname'] = $value;
        return $this;
    }

    public function email_send_smtp_port(int $value): self
    {
        $this->data['email-send-smtp-port'] = $value;
        return $this;
    }

    public function email_send_smtp_username(string $value): self
    {
        $this->data['email-send-smtp-username'] = $value;
        return $this;
    }

    public function smtp_pwd(string $value): self
    {
        $this->data['smtp_pwd'] = $value;
        return $this;
    }

    public function active_calls_against_license_count(int $value): self
    {
        $this->data['active-calls-against-license-count'] = $value;
        return $this;
    }

    public function active_calls_offnet_current(int $value): self
    {
        $this->data['active-calls-offnet-current'] = $value;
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

class UpdateResellerConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function domains_total(int $value): self
    {
        $this->data['domains-total'] = $value;
        return $this;
    }

    public function users_total(int $value): self
    {
        $this->data['users-total'] = $value;
        return $this;
    }

    public function email_send_smtp_hostname(string $value): self
    {
        $this->data['email-send-smtp-hostname'] = $value;
        return $this;
    }

    public function email_send_smtp_port(int $value): self
    {
        $this->data['email-send-smtp-port'] = $value;
        return $this;
    }

    public function email_send_smtp_username(string $value): self
    {
        $this->data['email-send-smtp-username'] = $value;
        return $this;
    }

    public function smtp_pwd(string $value): self
    {
        $this->data['smtp_pwd'] = $value;
        return $this;
    }

    public function active_calls_against_license_count(int $value): self
    {
        $this->data['active-calls-against-license-count'] = $value;
        return $this;
    }

    public function active_calls_offnet_current(int $value): self
    {
        $this->data['active-calls-offnet-current'] = $value;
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
