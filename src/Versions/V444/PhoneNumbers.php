<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Phone Numbers Endpoints v44.4
 */
class PhoneNumbers
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get All Phone Numbers for System or Reseller
     *
     * This path will give you all Phonenumbers (DIDs) that are accessable based on the access rights of the Access Token or API Key used to make the requests. Super User or Reseller both supported, but for per domain lookups you should use /domains/{domain}/phonenumbers.
     *
     * @return GetAllPhoneNumbersForSystemOrResellerConfig Fluent configuration object
     */
    public function getAllPhoneNumbersForSystemOrReseller(): GetAllPhoneNumbersForSystemOrResellerConfig
    {
        return new GetAllPhoneNumbersForSystemOrResellerConfig($this->client, '/phonenumbers', 'get', []);
    }

    /**
     * Get All Phone Numbers for Domain
     *
     * @param string $domain Domain
     * @return GetAllPhoneNumbersForDomainConfig Fluent configuration object
     */
    public function getAllPhoneNumbersForDomain(string $domain): GetAllPhoneNumbersForDomainConfig
    {
        return new GetAllPhoneNumbersForDomainConfig($this->client, '/domains/{domain}/phonenumbers', 'get', ['domain' => $domain]);
    }

    /**
     * Add Phone Number in Domain
     *
     * This will allow adding a phone number.
     *
     * @param string $domain Domain
     * @return AddPhoneNumberInDomainConfig Fluent configuration object
     */
    public function addPhoneNumberInDomain(string $domain): AddPhoneNumberInDomainConfig
    {
        return new AddPhoneNumberInDomainConfig($this->client, '/domains/{domain}/phonenumbers', 'post', ['domain' => $domain]);
    }

    /**
     * Send Phonenumber to Call Queue
     *
     * This API example will move the number back to available in the domain's invenetory

     *
     * @param string $domain Domain
     * @return SendPhonenumberToCallQueueConfig Fluent configuration object
     */
    public function sendPhonenumberToCallQueue(string $domain): SendPhonenumberToCallQueueConfig
    {
        return new SendPhonenumberToCallQueueConfig($this->client, '/domains/{domain}/phonenumbers', 'put', ['domain' => $domain]);
    }

    /**
     * Remove Phone Number from Domain
     *
     * This will allow adding a phone number.
     *
     * @param string $domain Domain
     * @param string $phonenumber Phonenumber
     * @return RemovePhoneNumberFromDomainConfig Fluent configuration object
     */
    public function removePhoneNumberFromDomain(string $domain, string $phonenumber): RemovePhoneNumberFromDomainConfig
    {
        return new RemovePhoneNumberFromDomainConfig($this->client, '/domains/{domain}/phonenumbers/{phonenumber}', 'delete', ['domain' => $domain, 'phonenumber' => $phonenumber]);
    }

    /**
     * Update Phone Number in Domain
     *
     * This API will allow updating of an existing number in a domain.
     *
     * @param string $domain Domain
     * @param string $phonenumber Phonenumber
     * @return UpdatePhoneNumberInDomainConfig Fluent configuration object
     */
    public function updatePhoneNumberInDomain(string $domain, string $phonenumber): UpdatePhoneNumberInDomainConfig
    {
        return new UpdatePhoneNumberInDomainConfig($this->client, '/domains/{domain}/phonenumbers/{phonenumber}', 'put', ['domain' => $domain, 'phonenumber' => $phonenumber]);
    }

    /**
     * Get Specific Phone Number in Domain
     *
     * @param string $domain Domain
     * @param string $phonenumber Phonenumber
     * @return GetSpecificPhoneNumberInDomainConfig Fluent configuration object
     */
    public function getSpecificPhoneNumberInDomain(string $domain, string $phonenumber): GetSpecificPhoneNumberInDomainConfig
    {
        return new GetSpecificPhoneNumberInDomainConfig($this->client, '/domains/{domain}/phonenumbers/{phonenumber}', 'get', ['domain' => $domain, 'phonenumber' => $phonenumber]);
    }

    /**
     * Send Phonenumber to a User
     *
     * This API example will move the number back to available in the domain's invenetory

     *
     * @param string $domain Domain
     * @return SendPhonenumberToAUserConfig Fluent configuration object
     */
    public function sendPhonenumberToAUser(string $domain): SendPhonenumberToAUserConfig
    {
        return new SendPhonenumberToAUserConfig($this->client, '/domains/{domain}/phonenumbers', 'put', ['domain' => $domain]);
    }

    /**
     * Send Phonenumber to Offnet Number
     *
     * This API example will forward a owned number to an offnet number. It shows ability to add a header and using a responder application that will keep call ownership with the domain for billing needs.
     *
     * @param string $domain Domain
     * @return SendPhonenumberToOffnetNumberConfig Fluent configuration object
     */
    public function sendPhonenumberToOffnetNumber(string $domain): SendPhonenumberToOffnetNumberConfig
    {
        return new SendPhonenumberToOffnetNumberConfig($this->client, '/domains/{domain}/phonenumbersHACKHACK2', 'put', ['domain' => $domain]);
    }

    /**
     * Move phonenumber back to Available in Inventory
     *
     * This API example will move the number back to available in the domain's invenetory

     *
     * @param string $domain Domain
     * @return MovePhonenumberBackToAvailableInInventoryConfig Fluent configuration object
     */
    public function movePhonenumberBackToAvailableInInventory(string $domain): MovePhonenumberBackToAvailableInInventoryConfig
    {
        return new MovePhonenumberBackToAvailableInInventoryConfig($this->client, '/domains/{domain}/phonenumbers', 'put', ['domain' => $domain]);
    }
}

class AddPhoneNumberInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function phonenumber(string $value): self
    {
        $this->data['phonenumber'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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

class SendPhonenumberToCallQueueConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function phonenumber(string $value): self
    {
        $this->data['phonenumber'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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

class UpdatePhoneNumberInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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

class SendPhonenumberToAUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function phonenumber(string $value): self
    {
        $this->data['phonenumber'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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

class SendPhonenumberToOffnetNumberConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function phonenumber(string $value): self
    {
        $this->data['phonenumber'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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

class MovePhonenumberBackToAvailableInInventoryConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function phonenumber(string $value): self
    {
        $this->data['phonenumber'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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
