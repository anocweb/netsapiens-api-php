<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Contacts Endpoints v44.4
 */
class Contacts
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Contacts for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetContactsForUserConfig Fluent configuration object
     */
    public function getContactsForUser(string $domain, string $user): GetContactsForUserConfig
    {
        return new GetContactsForUserConfig($this->client, '/domains/{domain}/users/{user}/contacts', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create Contact
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateContactConfig Fluent configuration object
     */
    public function createContact(string $domain, string $user): CreateContactConfig
    {
        return new CreateContactConfig($this->client, '/domains/{domain}/users/{user}/contacts', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Get Specific Contact for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $contact_id Contact_id
     * @return GetSpecificContactForUserConfig Fluent configuration object
     */
    public function getSpecificContactForUser(string $domain, string $user, string $contact_id): GetSpecificContactForUserConfig
    {
        return new GetSpecificContactForUserConfig($this->client, '/domains/{domain}/users/{user}/contacts/{contact_id}', 'get', ['domain' => $domain, 'user' => $user, 'contact_id' => $contact_id]);
    }

    /**
     * Update Contact
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $contact_id Contact_id
     * @return UpdateContactConfig Fluent configuration object
     */
    public function updateContact(string $domain, string $user, string $contact_id): UpdateContactConfig
    {
        return new UpdateContactConfig($this->client, '/domains/{domain}/users/{user}/contacts/{contact_id}', 'put', ['domain' => $domain, 'user' => $user, 'contact_id' => $contact_id]);
    }

    /**
     * Delete Contact
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $contact_id Contact_id
     * @return DeleteContactConfig Fluent configuration object
     */
    public function deleteContact(string $domain, string $user, string $contact_id): DeleteContactConfig
    {
        return new DeleteContactConfig($this->client, '/domains/{domain}/users/{user}/contacts/{contact_id}', 'delete', ['domain' => $domain, 'user' => $user, 'contact_id' => $contact_id]);
    }

    /**
     * Count Contacts for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CountContactsForUserConfig Fluent configuration object
     */
    public function countContactsForUser(string $domain, string $user): CountContactsForUserConfig
    {
        return new CountContactsForUserConfig($this->client, '/domains/{domain}/users/{user}/contacts/count', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Get My Contacts
     *
     * @return GetMyContactsConfig Fluent configuration object
     */
    public function getMyContacts(): GetMyContactsConfig
    {
        return new GetMyContactsConfig($this->client, '/domains/~/users/~/contacts', 'get', []);
    }
}

class CreateContactConfig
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

class UpdateContactConfig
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

    public function created_datetime(string $value): self
    {
        $this->data['created-datetime'] = $value;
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
