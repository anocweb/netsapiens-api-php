<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Email Endpoints v44.4
 */
class Email
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Send Email using Template
     *
     * This API will send a email to a specific user usign their email address configured on the account and obtained from the domain and user provided. A example email would be a welcome email with links to setup the new account.
     *
     * @param string $domain Domain
     * @param string $user User
     * @return SendEmailUsingTemplateConfig Fluent configuration object
     */
    public function sendEmailUsingTemplate(string $domain, string $user): SendEmailUsingTemplateConfig
    {
        return new SendEmailUsingTemplateConfig($this->client, '/domains/{domain}/users/{user}/email', 'post', ['domain' => $domain, 'user' => $user]);
    }
}

class SendEmailUsingTemplateConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function template(string $value): self
    {
        $this->data['template'] = $value;
        return $this;
    }

    public function subject(string $value): self
    {
        $this->data['subject'] = $value;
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
