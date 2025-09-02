<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Addresses Endpoints v44.4
 */
class Addresses
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Addresses for Domain
     *
     * @param string $domain Domain
     * @return GetAddressesForDomainConfig Fluent configuration object
     */
    public function getAddressesForDomain(string $domain): GetAddressesForDomainConfig
    {
        return new GetAddressesForDomainConfig($this->client, '/domains/{domain}/addresses', 'get', ['domain' => $domain]);
    }

    /**
     * Create Address for Domain
     *
     * @param string $domain Domain
     * @return CreateAddressForDomainConfig Fluent configuration object
     */
    public function createAddressForDomain(string $domain): CreateAddressForDomainConfig
    {
        return new CreateAddressForDomainConfig($this->client, '/domains/{domain}/addresses', 'post', ['domain' => $domain]);
    }

    /**
     * Validate Address
     *
     * @param string $domain Domain
     * @return ValidateAddressConfig Fluent configuration object
     */
    public function validateAddress(string $domain): ValidateAddressConfig
    {
        return new ValidateAddressConfig($this->client, '/domains/{domain}/addresses/validate', 'post', ['domain' => $domain]);
    }

    /**
     * Update Address for Domain
     *
     * @param string $domain Domain
     * @param string $emergency_address_id Emergency-address-id
     * @return UpdateAddressForDomainConfig Fluent configuration object
     */
    public function updateAddressForDomain(string $domain, string $emergency_address_id): UpdateAddressForDomainConfig
    {
        return new UpdateAddressForDomainConfig($this->client, '/domains/{domain}/addresses/{emergency-address-id}', 'put', ['domain' => $domain, 'emergency-address-id' => $emergency_address_id]);
    }

    /**
     * Delete Address For Domain
     *
     * @param string $domain Domain
     * @param string $emergency_address_id Emergency-address-id
     * @return DeleteAddressForDomainConfig Fluent configuration object
     */
    public function deleteAddressForDomain(string $domain, string $emergency_address_id): DeleteAddressForDomainConfig
    {
        return new DeleteAddressForDomainConfig($this->client, '/domains/{domain}/addresses/{emergency-address-id}', 'delete', ['domain' => $domain, 'emergency-address-id' => $emergency_address_id]);
    }

    /**
     * Update Address for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $emergency_address_id Emergency-address-id
     * @return UpdateAddressForUserConfig Fluent configuration object
     */
    public function updateAddressForUser(string $domain, string $user, string $emergency_address_id): UpdateAddressForUserConfig
    {
        return new UpdateAddressForUserConfig($this->client, '/domains/{domain}/users/{user}/addresses/{emergency-address-id}', 'put', ['domain' => $domain, 'user' => $user, 'emergency-address-id' => $emergency_address_id]);
    }

    /**
     * Get Address Using Address ID
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $emergency_address_id Emergency-address-id
     * @return GetAddressUsingAddressIdConfig Fluent configuration object
     */
    public function getAddressUsingAddressId(string $domain, string $user, string $emergency_address_id): GetAddressUsingAddressIdConfig
    {
        return new GetAddressUsingAddressIdConfig($this->client, '/domains/{domain}/users/{user}/addresses/{emergency-address-id}', 'get', ['domain' => $domain, 'user' => $user, 'emergency-address-id' => $emergency_address_id]);
    }

    /**
     * Update Address Endpoint
     *
     * @param string $domain Domain
     * @param string $endpoint Endpoint
     * @return UpdateAddressEndpointConfig Fluent configuration object
     */
    public function updateAddressEndpoint(string $domain, string $endpoint): UpdateAddressEndpointConfig
    {
        return new UpdateAddressEndpointConfig($this->client, '/domains/{domain}/addresses/endpoints/{endpoint}', 'put', ['domain' => $domain, 'endpoint' => $endpoint]);
    }

    /**
     * Delete Address Endpoint
     *
     * @param string $domain Domain
     * @param string $endpoint Endpoint
     * @return DeleteAddressEndpointConfig Fluent configuration object
     */
    public function deleteAddressEndpoint(string $domain, string $endpoint): DeleteAddressEndpointConfig
    {
        return new DeleteAddressEndpointConfig($this->client, '/domains/{domain}/addresses/endpoints/{endpoint}', 'delete', ['domain' => $domain, 'endpoint' => $endpoint]);
    }

    /**
     * Create Address for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateAddressForUserConfig Fluent configuration object
     */
    public function createAddressForUser(string $domain, string $user): CreateAddressForUserConfig
    {
        return new CreateAddressForUserConfig($this->client, '/domains/{domain}/users/{user}/addresses', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Get Addresses for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetAddressesForUserConfig Fluent configuration object
     */
    public function getAddressesForUser(string $domain, string $user): GetAddressesForUserConfig
    {
        return new GetAddressesForUserConfig($this->client, '/domains/{domain}/users/{user}/addresses', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Delete Address For User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $address_id Address_id
     * @return DeleteAddressForUserConfig Fluent configuration object
     */
    public function deleteAddressForUser(string $domain, string $user, string $address_id): DeleteAddressForUserConfig
    {
        return new DeleteAddressForUserConfig($this->client, '/domains/{domain}/users/{user}/addresses/{address_id}', 'delete', ['domain' => $domain, 'user' => $user, 'address_id' => $address_id]);
    }

    /**
     * Create Address Endpoint
     *
     * @param string $domain Domain
     * @return CreateAddressEndpointConfig Fluent configuration object
     */
    public function createAddressEndpoint(string $domain): CreateAddressEndpointConfig
    {
        return new CreateAddressEndpointConfig($this->client, '/domains/{domain}/addresses/endpoints', 'post', ['domain' => $domain]);
    }

    /**
     * Get Address Endpoints for a Domain
     *
     * Emergency Address Endpoints are different than Emergency Addresses. Endpoints contain the Emergency Caller ID Number and the address associated with it should be the billing address. Emergency Addresses are what is passed in to the PIDFLO object.
     *
     * @param string $domain Domain
     * @return GetAddressEndpointsForADomainConfig Fluent configuration object
     */
    public function getAddressEndpointsForADomain(string $domain): GetAddressEndpointsForADomainConfig
    {
        return new GetAddressEndpointsForADomainConfig($this->client, '/domains/{domain}/addresses/endpoints', 'get', ['domain' => $domain]);
    }

    /**
     * Get Addresses Count for Domain
     *
     * @param string $domain Domain
     * @return GetAddressesCountForDomainConfig Fluent configuration object
     */
    public function getAddressesCountForDomain(string $domain): GetAddressesCountForDomainConfig
    {
        return new GetAddressesCountForDomainConfig($this->client, '/domains/{domain}/addresses/count', 'get', ['domain' => $domain]);
    }
}

class CreateAddressForDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
        return $this;
    }

    public function ip_address_public(string $value): self
    {
        $this->data['ip-address-public'] = $value;
        return $this;
    }

    public function address_formatted_pidflo(string $value): self
    {
        $this->data['address-formatted-pidflo'] = $value;
        return $this;
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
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

class ValidateAddressConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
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

class UpdateAddressForDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
        return $this;
    }

    public function ip_address_public(string $value): self
    {
        $this->data['ip-address-public'] = $value;
        return $this;
    }

    public function address_formatted_pidflo(string $value): self
    {
        $this->data['address-formatted-pidflo'] = $value;
        return $this;
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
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

class UpdateAddressForUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
        return $this;
    }

    public function ip_address_public(string $value): self
    {
        $this->data['ip-address-public'] = $value;
        return $this;
    }

    public function address_formatted_pidflo(string $value): self
    {
        $this->data['address-formatted-pidflo'] = $value;
        return $this;
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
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

class UpdateAddressEndpointConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
        return $this;
    }

    public function address_formatted_pidflo(array $value): self
    {
        $this->data['address-formatted-pidflo'] = $value;
        return $this;
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
        return $this;
    }

    public function location_id(string $value): self
    {
        $this->data['location-id'] = $value;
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

class DeleteAddressEndpointConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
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

class CreateAddressForUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
        return $this;
    }

    public function ip_address_public(string $value): self
    {
        $this->data['ip-address-public'] = $value;
        return $this;
    }

    public function address_formatted_pidflo(string $value): self
    {
        $this->data['address-formatted-pidflo'] = $value;
        return $this;
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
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

class CreateAddressEndpointConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function address_callback_number(string $value): self
    {
        $this->data['address-callback-number'] = $value;
        return $this;
    }

    public function address_name(string $value): self
    {
        $this->data['address-name'] = $value;
        return $this;
    }

    public function caller_name(string $value): self
    {
        $this->data['caller-name'] = $value;
        return $this;
    }

    public function address_line_1(string $value): self
    {
        $this->data['address-line-1'] = $value;
        return $this;
    }

    public function address_line_2(string $value): self
    {
        $this->data['address-line-2'] = $value;
        return $this;
    }

    public function address_city(string $value): self
    {
        $this->data['address-city'] = $value;
        return $this;
    }

    public function address_state_province_abbreviation(string $value): self
    {
        $this->data['address-state-province-abbreviation'] = $value;
        return $this;
    }

    public function address_postal_code(string $value): self
    {
        $this->data['address-postal-code'] = $value;
        return $this;
    }

    public function address_country_abbreviation(string $value): self
    {
        $this->data['address-country-abbreviation'] = $value;
        return $this;
    }

    public function address_location_description(string $value): self
    {
        $this->data['address-location-description'] = $value;
        return $this;
    }

    public function address_formatted_pidflo(array $value): self
    {
        $this->data['address-formatted-pidflo'] = $value;
        return $this;
    }

    public function carrier(string $value): self
    {
        $this->data['carrier'] = $value;
        return $this;
    }

    public function location_id(string $value): self
    {
        $this->data['location-id'] = $value;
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
