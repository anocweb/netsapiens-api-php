<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Greetings Endpoints v44.4
 */
class Greetings
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Greetings for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadGreetingsForUserConfig Fluent configuration object
     */
    public function readGreetingsForUser(string $domain, string $user): ReadGreetingsForUserConfig
    {
        return new ReadGreetingsForUserConfig($this->client, '/domains/{domain}/users/{user}/greetings', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create a new Greeting from TTS
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewGreetingFromTtsConfig Fluent configuration object
     */
    public function createANewGreetingFromTts(string $domain, string $user): CreateANewGreetingFromTtsConfig
    {
        return new CreateANewGreetingFromTtsConfig($this->client, '/domains/{domain}/users/{user}/greetings', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Read Specific Greeting for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return ReadSpecificGreetingForUserConfig Fluent configuration object
     */
    public function readSpecificGreetingForUser(string $domain, string $user, string $index): ReadSpecificGreetingForUserConfig
    {
        return new ReadSpecificGreetingForUserConfig($this->client, '/domains/{domain}/users/{user}/greetings/{index}', 'get', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Delete Specific Greeting for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return DeleteSpecificGreetingForUserConfig Fluent configuration object
     */
    public function deleteSpecificGreetingForUser(string $domain, string $user, string $index): DeleteSpecificGreetingForUserConfig
    {
        return new DeleteSpecificGreetingForUserConfig($this->client, '/domains/{domain}/users/{user}/greetings/{index}', 'delete', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Update Greeting with TTS script
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateGreetingWithTtsScriptConfig Fluent configuration object
     */
    public function updateGreetingWithTtsScript(string $domain, string $user, string $index): UpdateGreetingWithTtsScriptConfig
    {
        return new UpdateGreetingWithTtsScriptConfig($this->client, '/domains/{domain}/users/{user}/greetings/{index}', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Create a new Greeting from Upload (JSON + Base64 File)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewGreetingFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function createANewGreetingFromUploadJsonBase64File(string $domain, string $user): CreateANewGreetingFromUploadJsonBase64FileConfig
    {
        return new CreateANewGreetingFromUploadJsonBase64FileConfig($this->client, '/domains/{domain}/users/{user}/greetings', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update Greeting from Upload (JSON + Base64 File)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateGreetingFromUploadJsonBase64FileConfig Fluent configuration object
     */
    public function updateGreetingFromUploadJsonBase64File(string $domain, string $user, string $index): UpdateGreetingFromUploadJsonBase64FileConfig
    {
        return new UpdateGreetingFromUploadJsonBase64FileConfig($this->client, '/domains/{domain}/users/{user}/greetings/{index}', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Create a new Greeting from Upload (Multipart/Mixed Post)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewGreetingFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function createANewGreetingFromUploadMultipartmixedPost(string $domain, string $user): CreateANewGreetingFromUploadMultipartmixedPostConfig
    {
        return new CreateANewGreetingFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/users/{user}/greetings', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update Greeting from Upload (Multipart/Mixed Post)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateGreetingFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function updateGreetingFromUploadMultipartmixedPost(string $domain, string $user, string $index): UpdateGreetingFromUploadMultipartmixedPostConfig
    {
        return new UpdateGreetingFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/users/{user}/greetings/{index}', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }
}

class CreateANewGreetingFromTtsConfig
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

class UpdateGreetingWithTtsScriptConfig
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

class CreateANewGreetingFromUploadJsonBase64FileConfig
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

class UpdateGreetingFromUploadJsonBase64FileConfig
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
