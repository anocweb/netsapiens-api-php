<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Event Subscriptions Endpoints v44.4
 */
class EventSubscriptions
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Event Subscriptions
     *
     * @return ReadEventSubscriptionsConfig Fluent configuration object
     */
    public function readEventSubscriptions(): ReadEventSubscriptionsConfig
    {
        return new ReadEventSubscriptionsConfig($this->client, '/subscriptions', 'get', []);
    }

    /**
     * Create a Event Subscription
     *
     * @return CreateAEventSubscriptionConfig Fluent configuration object
     */
    public function createAEventSubscription(): CreateAEventSubscriptionConfig
    {
        return new CreateAEventSubscriptionConfig($this->client, '/subscriptions', 'post', []);
    }

    /**
     * Read Event Subscription By Id
     *
     * @param string $id Id
     * @return ReadEventSubscriptionByIdConfig Fluent configuration object
     */
    public function readEventSubscriptionById(string $id): ReadEventSubscriptionByIdConfig
    {
        return new ReadEventSubscriptionByIdConfig($this->client, '/subscriptions/{id}', 'get', ['id' => $id]);
    }

    /**
     * Update an Event Subscription
     *
     * @param string $id Id
     * @return UpdateAnEventSubscriptionConfig Fluent configuration object
     */
    public function updateAnEventSubscription(string $id): UpdateAnEventSubscriptionConfig
    {
        return new UpdateAnEventSubscriptionConfig($this->client, '/subscriptions/{id}', 'put', ['id' => $id]);
    }

    /**
     * Delete a subscription
     *
     * @param string $id Id
     * @return DeleteASubscriptionConfig Fluent configuration object
     */
    public function deleteASubscription(string $id): DeleteASubscriptionConfig
    {
        return new DeleteASubscriptionConfig($this->client, '/subscriptions/{id}', 'delete', ['id' => $id]);
    }
}

class CreateAEventSubscriptionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function model(string $value): self
    {
        $this->data['model'] = $value;
        return $this;
    }

    public function post_url(string $value): self
    {
        $this->data['post-url'] = $value;
        return $this;
    }

    public function subscription_geo_support(string $value): self
    {
        $this->data['subscription-geo-support'] = $value;
        return $this;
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

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function preferred_server(string $value): self
    {
        $this->data['preferred-server'] = $value;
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

class UpdateAnEventSubscriptionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function model(string $value): self
    {
        $this->data['model'] = $value;
        return $this;
    }

    public function post_url(string $value): self
    {
        $this->data['post-url'] = $value;
        return $this;
    }

    public function subscription_geo_support(string $value): self
    {
        $this->data['subscription-geo-support'] = $value;
        return $this;
    }

    public function subscription_expires_datetime(string $value): self
    {
        $this->data['subscription-expires-datetime'] = $value;
        return $this;
    }

    public function preferred_server(string $value): self
    {
        $this->data['preferred-server'] = $value;
        return $this;
    }

    public function error_count(int $value): self
    {
        $this->data['error-count'] = $value;
        return $this;
    }

    public function posts_count(int $value): self
    {
        $this->data['posts-count'] = $value;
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
