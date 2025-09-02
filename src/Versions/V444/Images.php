<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Images Endpoints v44.4
 */
class Images
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Image
     *
     * Read an image file
     *
     * @param string $filename Filename
     * @return ReadImageConfig Fluent configuration object
     */
    public function readImage(string $filename): ReadImageConfig
    {
        return new ReadImageConfig($this->client, '/images/{filename}', 'get', ['filename' => $filename]);
    }

    /**
     * Create Image from Upload (JSON + Base64 File)
     *
     * Create an image file
     *
     * @param string $filename Filename
     * @return CreateImageFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function createImageFromUploadJsonBase64File(string $filename): CreateImageFromUploadJsonBase64FileConfig
    {
        return new CreateImageFromUploadJsonBase64FileConfig($this->client, '/images/{filename}', 'post', ['filename' => $filename]);
    }

    /**
     * Delete an Image
     *
     * Delete an image file
     *
     * @param string $filename Filename
     * @return DeleteAnImageConfig Fluent configuration object
     */
    public function deleteAnImage(string $filename): DeleteAnImageConfig
    {
        return new DeleteAnImageConfig($this->client, '/images/{filename}', 'delete', ['filename' => $filename]);
    }

    /**
     * Update Image from Upload (Multipart/Mixed Post)
     *
     * Update an image file
     *
     * @param string $filename Filename
     * @return UpdateImageFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function updateImageFromUploadMultipartmixedPost(string $filename): UpdateImageFromUploadMultipartmixedPostConfig
    {
        return new UpdateImageFromUploadMultipartmixedPostConfig($this->client, '/images/{filename}', 'put', ['filename' => $filename]);
    }

    /**
     * Update Image from Upload (JSON + Base64 File)
     *
     * Update an image file
     *
     * @param string $filename Filename
     * @return UpdateImageFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function updateImageFromUploadJsonBase64File(string $filename): UpdateImageFromUploadJsonBase64FileConfig
    {
        return new UpdateImageFromUploadJsonBase64FileConfig($this->client, '/images/{filename}', 'put', ['filename' => $filename]);
    }
}

class CreateImageFromUploadJsonBase64FileConfig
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

class DeleteAnImageConfig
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

class UpdateImageFromUploadJsonBase64FileConfig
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
