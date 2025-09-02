<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Media/Music on Hold/Domain Endpoints v44.4
 */
class MediaMusicOnHoldDomain
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read MOH for Domain
     *
     * @param string $domain Domain
     * @return ReadMohForDomainConfig Fluent configuration object
     */
    public function readMohForDomain(string $domain): ReadMohForDomainConfig
    {
        return new ReadMohForDomainConfig($this->client, '/domains/{domain}/moh', 'get', ['domain' => $domain]);
    }

    /**
     * Create a new MOH for Domain from TTS
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @return CreateANewMohForDomainFromTtsConfig Fluent configuration object
     */
    public function createANewMohForDomainFromTts(string $domain): CreateANewMohForDomainFromTtsConfig
    {
        return new CreateANewMohForDomainFromTtsConfig($this->client, '/domains/{domain}/moh', 'post', ['domain' => $domain]);
    }

    /**
     * Update MOH for Domain from TTS
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $index Index
     * @return UpdateMohForDomainFromTtsConfig Fluent configuration object
     */
    public function updateMohForDomainFromTts(string $domain, string $index): UpdateMohForDomainFromTtsConfig
    {
        return new UpdateMohForDomainFromTtsConfig($this->client, '/domains/{domain}/moh/{index}', 'put', ['domain' => $domain, 'index' => $index]);
    }

    /**
     * Delete MOH for Domain
     *
     * @param string $domain Domain
     * @param string $index Index
     * @return DeleteMohForDomainConfig Fluent configuration object
     */
    public function deleteMohForDomain(string $domain, string $index): DeleteMohForDomainConfig
    {
        return new DeleteMohForDomainConfig($this->client, '/domains/{domain}/moh/{index}', 'delete', ['domain' => $domain, 'index' => $index]);
    }

    /**
     * Create a new MOH for Domain from Upload (JSON + Base64 File)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @return CreateANewMohForDomainFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function createANewMohForDomainFromUploadJsonBase64File(string $domain): CreateANewMohForDomainFromUploadJsonBase64FileConfig
    {
        return new CreateANewMohForDomainFromUploadJsonBase64FileConfig($this->client, '/domains/{domain}/moh', 'post', ['domain' => $domain]);
    }

    /**
     * Update MOH for Domain from Upload (JSON + Base64 File)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $index Index
     * @return UpdateMohForDomainFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function updateMohForDomainFromUploadJsonBase64File(string $domain, string $index): UpdateMohForDomainFromUploadJsonBase64FileConfig
    {
        return new UpdateMohForDomainFromUploadJsonBase64FileConfig($this->client, '/domains/{domain}/moh/{index}', 'put', ['domain' => $domain, 'index' => $index]);
    }

    /**
     * Create a new MOH for Domain from Upload (Multipart/Mixed Post)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @return CreateANewMohForDomainFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function createANewMohForDomainFromUploadMultipartmixedPost(string $domain): CreateANewMohForDomainFromUploadMultipartmixedPostConfig
    {
        return new CreateANewMohForDomainFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/moh', 'post', ['domain' => $domain]);
    }

    /**
     * Update MOH for Domain from Upload (Multipart/Mixed Post)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $index Index
     * @return UpdateMohForDomainFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function updateMohForDomainFromUploadMultipartmixedPost(string $domain, string $index): UpdateMohForDomainFromUploadMultipartmixedPostConfig
    {
        return new UpdateMohForDomainFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/moh/{index}', 'put', ['domain' => $domain, 'index' => $index]);
    }
}

class CreateANewMohForDomainFromTtsConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function index(int $value): self
    {
        $this->data['index'] = $value;
        return $this;
    }

    public function script(string $value): self
    {
        $this->data['script'] = $value;
        return $this;
    }

    public function voice_language(string $value): self
    {
        $this->data['voice_language'] = $value;
        return $this;
    }

    public function voice_id(string $value): self
    {
        $this->data['voice_id'] = $value;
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

class UpdateMohForDomainFromTtsConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function script(string $value): self
    {
        $this->data['script'] = $value;
        return $this;
    }

    public function voice_language(string $value): self
    {
        $this->data['voice_language'] = $value;
        return $this;
    }

    public function voice_id(string $value): self
    {
        $this->data['voice_id'] = $value;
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

class CreateANewMohForDomainFromUploadJsonBase64FileConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function index(int $value): self
    {
        $this->data['index'] = $value;
        return $this;
    }

    public function script(string $value): self
    {
        $this->data['script'] = $value;
        return $this;
    }

    public function convert(string $value): self
    {
        $this->data['convert'] = $value;
        return $this;
    }

    public function encoding(string $value): self
    {
        $this->data['encoding'] = $value;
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

class UpdateMohForDomainFromUploadJsonBase64FileConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function script(string $value): self
    {
        $this->data['script'] = $value;
        return $this;
    }

    public function convert(string $value): self
    {
        $this->data['convert'] = $value;
        return $this;
    }

    public function encoding(string $value): self
    {
        $this->data['encoding'] = $value;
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
