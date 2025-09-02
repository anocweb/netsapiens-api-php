<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Messages Endpoints v44.4
 */
class Messages
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Messagesessions for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetMessagesessionsForUserConfig Fluent configuration object
     */
    public function getMessagesessionsForUser(string $domain, string $user): GetMessagesessionsForUserConfig
    {
        return new GetMessagesessionsForUserConfig($this->client, '/domains/{domain}/users/{user}/messagesessions', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Get Messages for Messagesession
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return GetMessagesForMessagesessionConfig Fluent configuration object
     */
    public function getMessagesForMessagesession(string $domain, string $user, string $messagesession): GetMessagesForMessagesessionConfig
    {
        return new GetMessagesForMessagesessionConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'get', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Send a message (Chat)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return SendAMessageChatConfig Fluent configuration object
     */
    public function sendAMessageChat(string $domain, string $user, string $messagesession): SendAMessageChatConfig
    {
        return new SendAMessageChatConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'post', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Send a message (Group Chat)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return SendAMessageGroupChatConfig Fluent configuration object
     */
    public function sendAMessageGroupChat(string $domain, string $user, string $messagesession): SendAMessageGroupChatConfig
    {
        return new SendAMessageGroupChatConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'post', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Send a message (Media Chat)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return SendAMessageMediaChatConfig Fluent configuration object
     */
    public function sendAMessageMediaChat(string $domain, string $user, string $messagesession): SendAMessageMediaChatConfig
    {
        return new SendAMessageMediaChatConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'post', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Send a message (SMS)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return SendAMessageSmsConfig Fluent configuration object
     */
    public function sendAMessageSms(string $domain, string $user, string $messagesession): SendAMessageSmsConfig
    {
        return new SendAMessageSmsConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'post', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Send a message (Group SMS)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return SendAMessageGroupSmsConfig Fluent configuration object
     */
    public function sendAMessageGroupSms(string $domain, string $user, string $messagesession): SendAMessageGroupSmsConfig
    {
        return new SendAMessageGroupSmsConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'post', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Send a message (MMS)
     *
     * > Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return SendAMessageMmsConfig Fluent configuration object
     */
    public function sendAMessageMms(string $domain, string $user, string $messagesession): SendAMessageMmsConfig
    {
        return new SendAMessageMmsConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/messages', 'post', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Update Messagesession (Participants)
     *
     * This is how you change the chat session name. You cannot name or rename an MMS group session.

> Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return UpdateMessagesessionParticipantsConfig Fluent configuration object
     */
    public function updateMessagesessionParticipants(string $domain, string $user, string $messagesession): UpdateMessagesessionParticipantsConfig
    {
        return new UpdateMessagesessionParticipantsConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}', 'put', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Delete Messagesession
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return DeleteMessagesessionConfig Fluent configuration object
     */
    public function deleteMessagesession(string $domain, string $user, string $messagesession): DeleteMessagesessionConfig
    {
        return new DeleteMessagesessionConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}', 'delete', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Update Messagesession (Session Name)
     *
     * This is how you change the chat session name. You cannot name or rename an MMS group session.

> Note: # and anything after is NOT needed, its just to allow multiple examples for the same path/method.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return UpdateMessagesessionSessionNameConfig Fluent configuration object
     */
    public function updateMessagesessionSessionName(string $domain, string $user, string $messagesession): UpdateMessagesessionSessionNameConfig
    {
        return new UpdateMessagesessionSessionNameConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}', 'put', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }

    /**
     * Update Messagesession (Leave)
     *
     * This is how you leave a chat conversation.
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $messagesession Messagesession
     * @return UpdateMessagesessionLeaveConfig Fluent configuration object
     */
    public function updateMessagesessionLeave(string $domain, string $user, string $messagesession): UpdateMessagesessionLeaveConfig
    {
        return new UpdateMessagesessionLeaveConfig($this->client, '/domains/{domain}/users/{user}/messagesessions/{messagesession}/leave', 'put', ['domain' => $domain, 'user' => $user, 'messagesession' => $messagesession]);
    }
}

class SendAMessageChatConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function message(string $value): self
    {
        $this->data['message'] = $value;
        return $this;
    }

    public function destination(string $value): self
    {
        $this->data['destination'] = $value;
        return $this;
    }

    public function data(string $value): self
    {
        $this->data['data'] = $value;
        return $this;
    }

    public function mime_type(string $value): self
    {
        $this->data['mime-type'] = $value;
        return $this;
    }

    public function size(int $value): self
    {
        $this->data['size'] = $value;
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

class SendAMessageGroupChatConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function message(string $value): self
    {
        $this->data['message'] = $value;
        return $this;
    }

    public function destination(string $value): self
    {
        $this->data['destination'] = $value;
        return $this;
    }

    public function data(string $value): self
    {
        $this->data['data'] = $value;
        return $this;
    }

    public function mime_type(string $value): self
    {
        $this->data['mime-type'] = $value;
        return $this;
    }

    public function size(int $value): self
    {
        $this->data['size'] = $value;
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

class SendAMessageMediaChatConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function message(string $value): self
    {
        $this->data['message'] = $value;
        return $this;
    }

    public function destination(string $value): self
    {
        $this->data['destination'] = $value;
        return $this;
    }

    public function data(string $value): self
    {
        $this->data['data'] = $value;
        return $this;
    }

    public function mime_type(string $value): self
    {
        $this->data['mime-type'] = $value;
        return $this;
    }

    public function size(int $value): self
    {
        $this->data['size'] = $value;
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

class SendAMessageSmsConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function message(string $value): self
    {
        $this->data['message'] = $value;
        return $this;
    }

    public function destination(string $value): self
    {
        $this->data['destination'] = $value;
        return $this;
    }

    public function from_num(string $value): self
    {
        $this->data['from-num'] = $value;
        return $this;
    }

    public function data(string $value): self
    {
        $this->data['data'] = $value;
        return $this;
    }

    public function mime_type(string $value): self
    {
        $this->data['mime-type'] = $value;
        return $this;
    }

    public function size(int $value): self
    {
        $this->data['size'] = $value;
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

class SendAMessageGroupSmsConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function message(string $value): self
    {
        $this->data['message'] = $value;
        return $this;
    }

    public function destination(string $value): self
    {
        $this->data['destination'] = $value;
        return $this;
    }

    public function from_num(string $value): self
    {
        $this->data['from-num'] = $value;
        return $this;
    }

    public function data(string $value): self
    {
        $this->data['data'] = $value;
        return $this;
    }

    public function mime_type(string $value): self
    {
        $this->data['mime-type'] = $value;
        return $this;
    }

    public function size(int $value): self
    {
        $this->data['size'] = $value;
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

class SendAMessageMmsConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function message(string $value): self
    {
        $this->data['message'] = $value;
        return $this;
    }

    public function destination(string $value): self
    {
        $this->data['destination'] = $value;
        return $this;
    }

    public function from_num(string $value): self
    {
        $this->data['from-num'] = $value;
        return $this;
    }

    public function data(string $value): self
    {
        $this->data['data'] = $value;
        return $this;
    }

    public function mime_type(string $value): self
    {
        $this->data['mime-type'] = $value;
        return $this;
    }

    public function size(int $value): self
    {
        $this->data['size'] = $value;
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

class UpdateMessagesessionParticipantsConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function participants(string $value): self
    {
        $this->data['participants'] = $value;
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

class UpdateMessagesessionSessionNameConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function session_name(string $value): self
    {
        $this->data['session-name'] = $value;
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
