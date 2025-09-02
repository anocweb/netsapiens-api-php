<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Media/Text to Speech Endpoints v44.4
 */
class MediaTextToSpeech
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Available Voices
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $language Language
     * @return GetAvailableVoicesConfig Fluent configuration object
     */
    public function getAvailableVoices(string $domain, string $user, string $language): GetAvailableVoicesConfig
    {
        return new GetAvailableVoicesConfig($this->client, '/domains/{domain}/users/{user}/voices/{language}', 'get', ['domain' => $domain, 'user' => $user, 'language' => $language]);
    }

    /**
     * Synthesize Voice (Text to Speech)
     *
     * @param string $domain Domain
     * @param string $user User
     * @return SynthesizeVoiceTextToSpeechConfig Fluent configuration object
     */
    public function synthesizeVoiceTextToSpeech(string $domain, string $user): SynthesizeVoiceTextToSpeechConfig
    {
        return new SynthesizeVoiceTextToSpeechConfig($this->client, '/domains/{domain}/users/{user}/voices', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Synthesize Voice (Text to Speech)  via GET
     *
     * @param string $domain Domain
     * @param string $user User
     * @return SynthesizeVoiceTextToSpeechViaGetConfig Fluent configuration object
     */
    public function synthesizeVoiceTextToSpeechViaGet(string $domain, string $user): SynthesizeVoiceTextToSpeechViaGetConfig
    {
        return new SynthesizeVoiceTextToSpeechViaGetConfig($this->client, '/domains/{domain}/users/{user}/voices', 'get', ['domain' => $domain, 'user' => $user]);
    }
}

class SynthesizeVoiceTextToSpeechConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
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
