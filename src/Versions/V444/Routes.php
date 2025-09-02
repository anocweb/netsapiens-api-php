<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Routes Endpoints v44.4
 */
class Routes
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Routes
     *
     * @return ReadRoutesConfig Fluent configuration object
     */
    public function readRoutes(): ReadRoutesConfig
    {
        return new ReadRoutesConfig($this->client, '/routes', 'get', []);
    }

    /**
     * Create a Route
     *
     * @return CreateARouteConfig Fluent configuration object
     */
    public function createARoute(): CreateARouteConfig
    {
        return new CreateARouteConfig($this->client, '/routes', 'post', []);
    }

    /**
     * Update A Specific Route
     *
     * @return UpdateASpecificRouteConfig Fluent configuration object
     */
    public function updateASpecificRoute(): UpdateASpecificRouteConfig
    {
        return new UpdateASpecificRouteConfig($this->client, '/routes', 'put', []);
    }

    /**
     * Read Route Connections
     *
     * @return ReadRouteConnectionsConfig Fluent configuration object
     */
    public function readRouteConnections(): ReadRouteConnectionsConfig
    {
        return new ReadRouteConnectionsConfig($this->client, '/routecon', 'get', []);
    }

    /**
     * Create a Route Connection
     *
     * @return CreateARouteConnectionConfig Fluent configuration object
     */
    public function createARouteConnection(): CreateARouteConnectionConfig
    {
        return new CreateARouteConnectionConfig($this->client, '/routecon', 'post', []);
    }

    /**
     * Delete A Specific Route
     *
     * @param string $forward_request_match Forward_request_match
     * @return DeleteASpecificRouteConfig Fluent configuration object
     */
    public function deleteASpecificRoute(string $forward_request_match): DeleteASpecificRouteConfig
    {
        return new DeleteASpecificRouteConfig($this->client, '/routes/frm/{forward_request_match}', 'delete', ['forward_request_match' => $forward_request_match]);
    }

    /**
     * Count All Routes
     *
     * @return CountAllRoutesConfig Fluent configuration object
     */
    public function countAllRoutes(): CountAllRoutesConfig
    {
        return new CountAllRoutesConfig($this->client, '/routes/count', 'get', []);
    }

    /**
     * Count All Route Connections
     *
     * @return CountAllRouteConnectionsConfig Fluent configuration object
     */
    public function countAllRouteConnections(): CountAllRouteConnectionsConfig
    {
        return new CountAllRouteConnectionsConfig($this->client, '/routecon/count', 'get', []);
    }

    /**
     * Update A Specific Route Connection
     *
     * @return UpdateASpecificRouteConnectionConfig Fluent configuration object
     */
    public function updateASpecificRouteConnection(): UpdateASpecificRouteConnectionConfig
    {
        return new UpdateASpecificRouteConnectionConfig($this->client, '/routecon/', 'put', []);
    }
}

class CreateARouteConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function forward_request_matchrule(string $value): self
    {
        $this->data['forward_request_matchrule'] = $value;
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

class UpdateASpecificRouteConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function forward_request_matchrule(string $value): self
    {
        $this->data['forward_request_matchrule'] = $value;
        return $this;
    }

    public function match_from(string $value): self
    {
        $this->data['match_from'] = $value;
        return $this;
    }

    public function hostname(string $value): self
    {
        $this->data['hostname'] = $value;
        return $this;
    }

    public function class(string $value): self
    {
        $this->data['class'] = $value;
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

class CreateARouteConnectionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function match_to(string $value): self
    {
        $this->data['match_to'] = $value;
        return $this;
    }

    public function con_index(string $value): self
    {
        $this->data['con_index'] = $value;
        return $this;
    }

    public function con_host(string $value): self
    {
        $this->data['con_host'] = $value;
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

class UpdateASpecificRouteConnectionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function match_to(string $value): self
    {
        $this->data['match_to'] = $value;
        return $this;
    }

    public function con_index(string $value): self
    {
        $this->data['con_index'] = $value;
        return $this;
    }

    public function con_host(string $value): self
    {
        $this->data['con_host'] = $value;
        return $this;
    }

    public function match_from(string $value): self
    {
        $this->data['match_from'] = $value;
        return $this;
    }

    public function hostname(string $value): self
    {
        $this->data['hostname'] = $value;
        return $this;
    }

    public function class(string $value): self
    {
        $this->data['class'] = $value;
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
