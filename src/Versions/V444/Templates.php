<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Templates Endpoints v44.4
 */
class Templates
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Template
     *
     * Read a template file
     *
     * @param string $filename Filename
     * @return ReadTemplateConfig Fluent configuration object
     */
    public function readTemplate(string $filename): ReadTemplateConfig
    {
        return new ReadTemplateConfig($this->client, '/templates/{filename}', 'get', ['filename' => $filename]);
    }

    /**
     * Create Template from Upload (JSON + Base64 File)
     *
     * Create a template file
     *
     * @param string $filename Filename
     * @return CreateTemplateFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function createTemplateFromUploadJsonBase64File(string $filename): CreateTemplateFromUploadJsonBase64FileConfig
    {
        return new CreateTemplateFromUploadJsonBase64FileConfig($this->client, '/templates/{filename}', 'post', ['filename' => $filename]);
    }

    /**
     * Delete a Template
     *
     * Delete a template file
     *
     * @param string $filename Filename
     * @return DeleteATemplateConfig Fluent configuration object
     */
    public function deleteATemplate(string $filename): DeleteATemplateConfig
    {
        return new DeleteATemplateConfig($this->client, '/templates/{filename}', 'delete', ['filename' => $filename]);
    }

    /**
     * Update Template from Upload (JSON + Base64 File)
     *
     * Update a template file
     *
     * @param string $filename Filename
     * @return UpdateTemplateFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function updateTemplateFromUploadJsonBase64File(string $filename): UpdateTemplateFromUploadJsonBase64FileConfig
    {
        return new UpdateTemplateFromUploadJsonBase64FileConfig($this->client, '/templates/{filename}', 'put', ['filename' => $filename]);
    }
}

class CreateTemplateFromUploadJsonBase64FileConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function filetype(string $value): self
    {
        $this->data['filetype'] = $value;
        return $this;
    }

    public function base64_file(string $value): self
    {
        $this->data['base64_file'] = $value;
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

class DeleteATemplateConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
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

class UpdateTemplateFromUploadJsonBase64FileConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function filetype(string $value): self
    {
        $this->data['filetype'] = $value;
        return $this;
    }

    public function base64_file(string $value): self
    {
        $this->data['base64_file'] = $value;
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
