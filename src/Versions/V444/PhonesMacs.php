<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Phones/Macs Endpoints v44.4
 */
class PhonesMacs
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Mac Addresses
     *
     * @return ReadMacAddressesConfig Fluent configuration object
     */
    public function readMacAddresses(): ReadMacAddressesConfig
    {
        return new ReadMacAddressesConfig($this->client, '/phones', 'get', []);
    }

    /**
     * Add MAC address
     *
     * @return AddMacAddressConfig Fluent configuration object
     */
    public function addMacAddress(): AddMacAddressConfig
    {
        return new AddMacAddressConfig($this->client, '/phones', 'post', []);
    }

    /**
     * Update MAC address
     *
     * @return UpdateMacAddressConfig Fluent configuration object
     */
    public function updateMacAddress(): UpdateMacAddressConfig
    {
        return new UpdateMacAddressConfig($this->client, '/phones', 'put', []);
    }

    /**
     * Remove MAC address
     *
     * @return RemoveMacAddressConfig Fluent configuration object
     */
    public function removeMacAddress(): RemoveMacAddressConfig
    {
        return new RemoveMacAddressConfig($this->client, '/phones', 'delete', []);
    }

    /**
     * Read Mac Addresses in Domain
     *
     * @param string $domain Domain
     * @return ReadMacAddressesInDomainConfig Fluent configuration object
     */
    public function readMacAddressesInDomain(string $domain): ReadMacAddressesInDomainConfig
    {
        return new ReadMacAddressesInDomainConfig($this->client, '/domains/{domain}/phones', 'get', ['domain' => $domain]);
    }

    /**
     * Add MAC address for Domain
     *
     * @param string $domain Domain
     * @return AddMacAddressForDomainConfig Fluent configuration object
     */
    public function addMacAddressForDomain(string $domain): AddMacAddressForDomainConfig
    {
        return new AddMacAddressForDomainConfig($this->client, '/domains/{domain}/phones', 'post', ['domain' => $domain]);
    }

    /**
     * Update MAC address in Domain
     *
     * @param string $domain Domain
     * @return UpdateMacAddressInDomainConfig Fluent configuration object
     */
    public function updateMacAddressInDomain(string $domain): UpdateMacAddressInDomainConfig
    {
        return new UpdateMacAddressInDomainConfig($this->client, '/domains/{domain}/phones', 'put', ['domain' => $domain]);
    }

    /**
     * Remove MAC address in Domain
     *
     * @param string $domain Domain
     * @return RemoveMacAddressInDomainConfig Fluent configuration object
     */
    public function removeMacAddressInDomain(string $domain): RemoveMacAddressInDomainConfig
    {
        return new RemoveMacAddressInDomainConfig($this->client, '/domains/{domain}/phones', 'delete', ['domain' => $domain]);
    }

    /**
     * Read Specific Mac Address
     *
     * @param string $mac Mac
     * @return ReadSpecificMacAddressConfig Fluent configuration object
     */
    public function readSpecificMacAddress(string $mac): ReadSpecificMacAddressConfig
    {
        return new ReadSpecificMacAddressConfig($this->client, '/phones/{mac}', 'get', ['mac' => $mac]);
    }
}

class AddMacAddressConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function mac(string $value): self
    {
        $this->data['mac'] = $value;
        return $this;
    }

    public function model(string $value): self
    {
        $this->data['model'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
        return $this;
    }

    public function subscriber_name(string $value): self
    {
        $this->data['subscriber_name'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function territory(string $value): self
    {
        $this->data['territory'] = $value;
        return $this;
    }

    public function dir_inc(string $value): self
    {
        $this->data['dir_inc'] = $value;
        return $this;
    }

    public function presence(string $value): self
    {
        $this->data['presence'] = $value;
        return $this;
    }

    public function device1(string $value): self
    {
        $this->data['device1'] = $value;
        return $this;
    }

    public function device2(string $value): self
    {
        $this->data['device2'] = $value;
        return $this;
    }

    public function device3(string $value): self
    {
        $this->data['device3'] = $value;
        return $this;
    }

    public function device4(string $value): self
    {
        $this->data['device4'] = $value;
        return $this;
    }

    public function device5(string $value): self
    {
        $this->data['device5'] = $value;
        return $this;
    }

    public function device6(string $value): self
    {
        $this->data['device6'] = $value;
        return $this;
    }

    public function device7(string $value): self
    {
        $this->data['device7'] = $value;
        return $this;
    }

    public function device8(string $value): self
    {
        $this->data['device8'] = $value;
        return $this;
    }

    public function notes(string $value): self
    {
        $this->data['notes'] = $value;
        return $this;
    }

    public function line1_share(string $value): self
    {
        $this->data['line1_share'] = $value;
        return $this;
    }

    public function line2_share(string $value): self
    {
        $this->data['line2_share'] = $value;
        return $this;
    }

    public function line3_share(string $value): self
    {
        $this->data['line3_share'] = $value;
        return $this;
    }

    public function line4_share(string $value): self
    {
        $this->data['line4_share'] = $value;
        return $this;
    }

    public function line5_share(string $value): self
    {
        $this->data['line5_share'] = $value;
        return $this;
    }

    public function line6_share(string $value): self
    {
        $this->data['line6_share'] = $value;
        return $this;
    }

    public function transport(string $value): self
    {
        $this->data['transport'] = $value;
        return $this;
    }

    public function overrides(string $value): self
    {
        $this->data['overrides'] = $value;
        return $this;
    }

    public function device_provisioning_username(string $value): self
    {
        $this->data['device-provisioning-username'] = $value;
        return $this;
    }

    public function device_provisioning_password(string $value): self
    {
        $this->data['device-provisioning-password'] = $value;
        return $this;
    }

    public function device_provisioning_last_retrieved_datetime(string $value): self
    {
        $this->data['device-provisioning-last-retrieved-datetime'] = $value;
        return $this;
    }

    public function date_created(string $value): self
    {
        $this->data['date_created'] = $value;
        return $this;
    }

    public function registration_expires_time(string $value): self
    {
        $this->data['registration_expires_time'] = $value;
        return $this;
    }

    public function mode(string $value): self
    {
        $this->data['mode'] = $value;
        return $this;
    }

    public function global_one_time_pass(string $value): self
    {
        $this->data['global-one-time-pass'] = $value;
        return $this;
    }

    public function modified(bool $value): self
    {
        $this->data['modified'] = $value;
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

class UpdateMacAddressConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function mac(string $value): self
    {
        $this->data['mac'] = $value;
        return $this;
    }

    public function model(string $value): self
    {
        $this->data['model'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
        return $this;
    }

    public function subscriber_name(string $value): self
    {
        $this->data['subscriber_name'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function territory(string $value): self
    {
        $this->data['territory'] = $value;
        return $this;
    }

    public function dir_inc(string $value): self
    {
        $this->data['dir_inc'] = $value;
        return $this;
    }

    public function presence(string $value): self
    {
        $this->data['presence'] = $value;
        return $this;
    }

    public function device1(string $value): self
    {
        $this->data['device1'] = $value;
        return $this;
    }

    public function device2(string $value): self
    {
        $this->data['device2'] = $value;
        return $this;
    }

    public function device3(string $value): self
    {
        $this->data['device3'] = $value;
        return $this;
    }

    public function device4(string $value): self
    {
        $this->data['device4'] = $value;
        return $this;
    }

    public function device5(string $value): self
    {
        $this->data['device5'] = $value;
        return $this;
    }

    public function device6(string $value): self
    {
        $this->data['device6'] = $value;
        return $this;
    }

    public function device7(string $value): self
    {
        $this->data['device7'] = $value;
        return $this;
    }

    public function device8(string $value): self
    {
        $this->data['device8'] = $value;
        return $this;
    }

    public function notes(string $value): self
    {
        $this->data['notes'] = $value;
        return $this;
    }

    public function line1_share(string $value): self
    {
        $this->data['line1_share'] = $value;
        return $this;
    }

    public function line2_share(string $value): self
    {
        $this->data['line2_share'] = $value;
        return $this;
    }

    public function line3_share(string $value): self
    {
        $this->data['line3_share'] = $value;
        return $this;
    }

    public function line4_share(string $value): self
    {
        $this->data['line4_share'] = $value;
        return $this;
    }

    public function line5_share(string $value): self
    {
        $this->data['line5_share'] = $value;
        return $this;
    }

    public function line6_share(string $value): self
    {
        $this->data['line6_share'] = $value;
        return $this;
    }

    public function transport(string $value): self
    {
        $this->data['transport'] = $value;
        return $this;
    }

    public function overrides(string $value): self
    {
        $this->data['overrides'] = $value;
        return $this;
    }

    public function device_provisioning_username(string $value): self
    {
        $this->data['device-provisioning-username'] = $value;
        return $this;
    }

    public function device_provisioning_password(string $value): self
    {
        $this->data['device-provisioning-password'] = $value;
        return $this;
    }

    public function device_provisioning_last_retrieved_datetime(string $value): self
    {
        $this->data['device-provisioning-last-retrieved-datetime'] = $value;
        return $this;
    }

    public function date_created(string $value): self
    {
        $this->data['date_created'] = $value;
        return $this;
    }

    public function registration_expires_time(string $value): self
    {
        $this->data['registration_expires_time'] = $value;
        return $this;
    }

    public function mode(string $value): self
    {
        $this->data['mode'] = $value;
        return $this;
    }

    public function global_one_time_pass(string $value): self
    {
        $this->data['global-one-time-pass'] = $value;
        return $this;
    }

    public function modified(bool $value): self
    {
        $this->data['modified'] = $value;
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

class RemoveMacAddressConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function mac(string $value): self
    {
        $this->data['mac'] = $value;
        return $this;
    }

    public function device_provisioning_username(string $value): self
    {
        $this->data['device-provisioning-username'] = $value;
        return $this;
    }

    public function device_provisioning_password(string $value): self
    {
        $this->data['device-provisioning-password'] = $value;
        return $this;
    }

    public function device_provisioning_last_retrieved_datetime(string $value): self
    {
        $this->data['device-provisioning-last-retrieved-datetime'] = $value;
        return $this;
    }

    public function global_one_time_pass(string $value): self
    {
        $this->data['global-one-time-pass'] = $value;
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

class AddMacAddressForDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function mac(string $value): self
    {
        $this->data['mac'] = $value;
        return $this;
    }

    public function model(string $value): self
    {
        $this->data['model'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
        return $this;
    }

    public function subscriber_name(string $value): self
    {
        $this->data['subscriber_name'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function territory(string $value): self
    {
        $this->data['territory'] = $value;
        return $this;
    }

    public function dir_inc(string $value): self
    {
        $this->data['dir_inc'] = $value;
        return $this;
    }

    public function presence(string $value): self
    {
        $this->data['presence'] = $value;
        return $this;
    }

    public function device1(string $value): self
    {
        $this->data['device1'] = $value;
        return $this;
    }

    public function device2(string $value): self
    {
        $this->data['device2'] = $value;
        return $this;
    }

    public function device3(string $value): self
    {
        $this->data['device3'] = $value;
        return $this;
    }

    public function device4(string $value): self
    {
        $this->data['device4'] = $value;
        return $this;
    }

    public function device5(string $value): self
    {
        $this->data['device5'] = $value;
        return $this;
    }

    public function device6(string $value): self
    {
        $this->data['device6'] = $value;
        return $this;
    }

    public function device7(string $value): self
    {
        $this->data['device7'] = $value;
        return $this;
    }

    public function device8(string $value): self
    {
        $this->data['device8'] = $value;
        return $this;
    }

    public function notes(string $value): self
    {
        $this->data['notes'] = $value;
        return $this;
    }

    public function line1_share(string $value): self
    {
        $this->data['line1_share'] = $value;
        return $this;
    }

    public function line2_share(string $value): self
    {
        $this->data['line2_share'] = $value;
        return $this;
    }

    public function line3_share(string $value): self
    {
        $this->data['line3_share'] = $value;
        return $this;
    }

    public function line4_share(string $value): self
    {
        $this->data['line4_share'] = $value;
        return $this;
    }

    public function line5_share(string $value): self
    {
        $this->data['line5_share'] = $value;
        return $this;
    }

    public function line6_share(string $value): self
    {
        $this->data['line6_share'] = $value;
        return $this;
    }

    public function transport(string $value): self
    {
        $this->data['transport'] = $value;
        return $this;
    }

    public function overrides(string $value): self
    {
        $this->data['overrides'] = $value;
        return $this;
    }

    public function device_provisioning_username(string $value): self
    {
        $this->data['device-provisioning-username'] = $value;
        return $this;
    }

    public function device_provisioning_password(string $value): self
    {
        $this->data['device-provisioning-password'] = $value;
        return $this;
    }

    public function device_provisioning_last_retrieved_datetime(string $value): self
    {
        $this->data['device-provisioning-last-retrieved-datetime'] = $value;
        return $this;
    }

    public function date_created(string $value): self
    {
        $this->data['date_created'] = $value;
        return $this;
    }

    public function registration_expires_time(string $value): self
    {
        $this->data['registration_expires_time'] = $value;
        return $this;
    }

    public function mode(string $value): self
    {
        $this->data['mode'] = $value;
        return $this;
    }

    public function global_one_time_pass(string $value): self
    {
        $this->data['global-one-time-pass'] = $value;
        return $this;
    }

    public function modified(bool $value): self
    {
        $this->data['modified'] = $value;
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

class UpdateMacAddressInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function mac(string $value): self
    {
        $this->data['mac'] = $value;
        return $this;
    }

    public function model(string $value): self
    {
        $this->data['model'] = $value;
        return $this;
    }

    public function server(string $value): self
    {
        $this->data['server'] = $value;
        return $this;
    }

    public function subscriber_name(string $value): self
    {
        $this->data['subscriber_name'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function territory(string $value): self
    {
        $this->data['territory'] = $value;
        return $this;
    }

    public function dir_inc(string $value): self
    {
        $this->data['dir_inc'] = $value;
        return $this;
    }

    public function presence(string $value): self
    {
        $this->data['presence'] = $value;
        return $this;
    }

    public function device1(string $value): self
    {
        $this->data['device1'] = $value;
        return $this;
    }

    public function device2(string $value): self
    {
        $this->data['device2'] = $value;
        return $this;
    }

    public function device3(string $value): self
    {
        $this->data['device3'] = $value;
        return $this;
    }

    public function device4(string $value): self
    {
        $this->data['device4'] = $value;
        return $this;
    }

    public function device5(string $value): self
    {
        $this->data['device5'] = $value;
        return $this;
    }

    public function device6(string $value): self
    {
        $this->data['device6'] = $value;
        return $this;
    }

    public function device7(string $value): self
    {
        $this->data['device7'] = $value;
        return $this;
    }

    public function device8(string $value): self
    {
        $this->data['device8'] = $value;
        return $this;
    }

    public function notes(string $value): self
    {
        $this->data['notes'] = $value;
        return $this;
    }

    public function line1_share(string $value): self
    {
        $this->data['line1_share'] = $value;
        return $this;
    }

    public function line2_share(string $value): self
    {
        $this->data['line2_share'] = $value;
        return $this;
    }

    public function line3_share(string $value): self
    {
        $this->data['line3_share'] = $value;
        return $this;
    }

    public function line4_share(string $value): self
    {
        $this->data['line4_share'] = $value;
        return $this;
    }

    public function line5_share(string $value): self
    {
        $this->data['line5_share'] = $value;
        return $this;
    }

    public function line6_share(string $value): self
    {
        $this->data['line6_share'] = $value;
        return $this;
    }

    public function transport(string $value): self
    {
        $this->data['transport'] = $value;
        return $this;
    }

    public function overrides(string $value): self
    {
        $this->data['overrides'] = $value;
        return $this;
    }

    public function device_provisioning_username(string $value): self
    {
        $this->data['device-provisioning-username'] = $value;
        return $this;
    }

    public function device_provisioning_password(string $value): self
    {
        $this->data['device-provisioning-password'] = $value;
        return $this;
    }

    public function device_provisioning_last_retrieved_datetime(string $value): self
    {
        $this->data['device-provisioning-last-retrieved-datetime'] = $value;
        return $this;
    }

    public function date_created(string $value): self
    {
        $this->data['date_created'] = $value;
        return $this;
    }

    public function registration_expires_time(string $value): self
    {
        $this->data['registration_expires_time'] = $value;
        return $this;
    }

    public function mode(string $value): self
    {
        $this->data['mode'] = $value;
        return $this;
    }

    public function global_one_time_pass(string $value): self
    {
        $this->data['global-one-time-pass'] = $value;
        return $this;
    }

    public function modified(bool $value): self
    {
        $this->data['modified'] = $value;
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

class RemoveMacAddressInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function mac(string $value): self
    {
        $this->data['mac'] = $value;
        return $this;
    }

    public function device_provisioning_username(string $value): self
    {
        $this->data['device-provisioning-username'] = $value;
        return $this;
    }

    public function device_provisioning_password(string $value): self
    {
        $this->data['device-provisioning-password'] = $value;
        return $this;
    }

    public function device_provisioning_last_retrieved_datetime(string $value): self
    {
        $this->data['device-provisioning-last-retrieved-datetime'] = $value;
        return $this;
    }

    public function global_one_time_pass(string $value): self
    {
        $this->data['global-one-time-pass'] = $value;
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
