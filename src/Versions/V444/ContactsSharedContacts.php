<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Contacts/Shared Contacts Endpoints v44.4
 */
class ContactsSharedContacts
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Domain Contacts
     *
     * @param string $domain Domain
     * @return GetDomainContactsConfig Fluent configuration object
     */
    public function getDomainContacts(string $domain): GetDomainContactsConfig
    {
        return new GetDomainContactsConfig($this->client, '/domains/{domain}/contacts', 'get', ['domain' => $domain]);
    }

    /**
     * Create Shared Contact
     *
     * @param string $domain Domain
     * @return CreateSharedContactConfig Fluent configuration object
     */
    public function createSharedContact(string $domain): CreateSharedContactConfig
    {
        return new CreateSharedContactConfig($this->client, '/domains/{domain}/contacts', 'post', ['domain' => $domain]);
    }

    /**
     * Get Specific Domain Contact
     *
     * @param string $domain Domain
     * @param string $contact_id Contact_id
     * @return GetSpecificDomainContactConfig Fluent configuration object
     */
    public function getSpecificDomainContact(string $domain, string $contact_id): GetSpecificDomainContactConfig
    {
        return new GetSpecificDomainContactConfig($this->client, '/domains/{domain}/contacts/{contact_id}', 'get', ['domain' => $domain, 'contact_id' => $contact_id]);
    }

    /**
     * Update Shared Contact
     *
     * @param string $domain Domain
     * @param string $contact_id Contact_id
     * @return UpdateSharedContactConfig Fluent configuration object
     */
    public function updateSharedContact(string $domain, string $contact_id): UpdateSharedContactConfig
    {
        return new UpdateSharedContactConfig($this->client, '/domains/{domain}/contacts/{contact_id}', 'put', ['domain' => $domain, 'contact_id' => $contact_id]);
    }

    /**
     * Delete Shared Contact
     *
     * @param string $domain Domain
     * @param string $contact_id Contact_id
     * @return DeleteSharedContactConfig Fluent configuration object
     */
    public function deleteSharedContact(string $domain, string $contact_id): DeleteSharedContactConfig
    {
        return new DeleteSharedContactConfig($this->client, '/domains/{domain}/contacts/{contact_id}', 'delete', ['domain' => $domain, 'contact_id' => $contact_id]);
    }
}

class CreateSharedContactConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function name_first_name(string $value): self
    {
        $this->data['name-first-name'] = $value;
        return $this;
    }

    public function name_middle_name(string $value): self
    {
        $this->data['name-middle-name'] = $value;
        return $this;
    }

    public function name_last_name(string $value): self
    {
        $this->data['name-last-name'] = $value;
        return $this;
    }

    public function email(string $value): self
    {
        $this->data['email'] = $value;
        return $this;
    }

    public function company(string $value): self
    {
        $this->data['company'] = $value;
        return $this;
    }

    public function phonenumber_work(string $value): self
    {
        $this->data['phonenumber-work'] = $value;
        return $this;
    }

    public function phonenumber_cell(string $value): self
    {
        $this->data['phonenumber-cell'] = $value;
        return $this;
    }

    public function phonenumber_fax(string $value): self
    {
        $this->data['phonenumber-fax'] = $value;
        return $this;
    }

    public function phonenumber_home(string $value): self
    {
        $this->data['phonenumber-home'] = $value;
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

class UpdateSharedContactConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function name_first_name(string $value): self
    {
        $this->data['name-first-name'] = $value;
        return $this;
    }

    public function name_middle_name(string $value): self
    {
        $this->data['name-middle-name'] = $value;
        return $this;
    }

    public function name_last_name(string $value): self
    {
        $this->data['name-last-name'] = $value;
        return $this;
    }

    public function email(string $value): self
    {
        $this->data['email'] = $value;
        return $this;
    }

    public function company(string $value): self
    {
        $this->data['company'] = $value;
        return $this;
    }

    public function phonenumber_work(string $value): self
    {
        $this->data['phonenumber-work'] = $value;
        return $this;
    }

    public function phonenumber_cell(string $value): self
    {
        $this->data['phonenumber-cell'] = $value;
        return $this;
    }

    public function phonenumber_fax(string $value): self
    {
        $this->data['phonenumber-fax'] = $value;
        return $this;
    }

    public function phonenumber_home(string $value): self
    {
        $this->data['phonenumber-home'] = $value;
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
