<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Media/Music on Hold/User Endpoints v44.4
 */
class MediaMusicOnHoldUser
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read MOH for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadMohForUserConfig Fluent configuration object
     */
    public function readMohForUser(string $domain, string $user): ReadMohForUserConfig
    {
        return new ReadMohForUserConfig($this->client, '/domains/{domain}/users/{user}/moh', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create a new MOH for Domain from TTS
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewMohForDomainFromTtsConfig Fluent configuration object
     */
    public function createANewMohForDomainFromTts(string $domain, string $user): CreateANewMohForDomainFromTtsConfig
    {
        return new CreateANewMohForDomainFromTtsConfig($this->client, '/domains/{domain}/users/{user}/moh', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create a new MOH for User from Upload (JSON + Base64 File)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewMohForUserFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function createANewMohForUserFromUploadJsonBase64File(string $domain, string $user): CreateANewMohForUserFromUploadJsonBase64FileConfig
    {
        return new CreateANewMohForUserFromUploadJsonBase64FileConfig($this->client, '/domains/{domain}/users/{user}/moh', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update MOH for User from Upload (JSON + Base64 File)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateMohForUserFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function updateMohForUserFromUploadJsonBase64File(string $domain, string $user, string $index): UpdateMohForUserFromUploadJsonBase64FileConfig
    {
        return new UpdateMohForUserFromUploadJsonBase64FileConfig($this->client, '/domains/{domain}/users/{user}/moh/{index}/', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Update MOH for Domain from TTS
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateMohForDomainFromTtsConfig Fluent configuration object
     */
    public function updateMohForDomainFromTts(string $domain, string $user, string $index): UpdateMohForDomainFromTtsConfig
    {
        return new UpdateMohForDomainFromTtsConfig($this->client, '/domains/{domain}/users/{user}/moh/{index}', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Delete MOH for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return DeleteMohForUserConfig Fluent configuration object
     */
    public function deleteMohForUser(string $domain, string $user, string $index): DeleteMohForUserConfig
    {
        return new DeleteMohForUserConfig($this->client, '/domains/{domain}/users/{user}/moh/{index}', 'delete', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Create a new MOH for User from Upload (Multipart/Mixed Post)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewMohForUserFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function createANewMohForUserFromUploadMultipartmixedPost(string $domain, string $user): CreateANewMohForUserFromUploadMultipartmixedPostConfig
    {
        return new CreateANewMohForUserFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/users/{user}/moh', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update a MOH for User from Upload (Multipart/Mixed Post)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateAMohForUserFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function updateAMohForUserFromUploadMultipartmixedPost(string $domain, string $user, string $index): UpdateAMohForUserFromUploadMultipartmixedPostConfig
    {
        return new UpdateAMohForUserFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/users/{user}/moh/{index}', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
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

class CreateANewMohForUserFromUploadJsonBase64FileConfig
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

class UpdateMohForUserFromUploadJsonBase64FileConfig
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
