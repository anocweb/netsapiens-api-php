<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Domains Endpoints v44.4
 */
class Domains
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Domains
     *
     * This API is the same for both Super User and Reseller. If using Reseller scopped access there territory/reseller will be used from the access rights for the filter.
     *
     * @return GetDomainsConfig Fluent configuration object
     */
    public function getDomains(): GetDomainsConfig
    {
        return new GetDomainsConfig($this->client, '/domains', 'get', []);
    }

    /**
     * Create a Domain
     *
     * This API will allow a new domain to be created. Version 2 of the api will assist in creating some resources that previously were not auto created on api domain create inlcuding creating a "domain" subscriber  for the owner to hold the defaults and creating a dialplan with a name that matches the domain that is chained up to a system wide table.
     *
     * @return CreateADomainConfig Fluent configuration object
     */
    public function createADomain(): CreateADomainConfig
    {
        return new CreateADomainConfig($this->client, '/domains', 'post', []);
    }

    /**
     * Count Domains
     *
     * This API is the same for both Super User and Reseller. If using Reseller scopped access there territory/reseller will be used from the access rights for the filter.
     *
     * @return CountDomainsConfig Fluent configuration object
     */
    public function countDomains(): CountDomainsConfig
    {
        return new CountDomainsConfig($this->client, '/domains/count', 'get', []);
    }

    /**
     * Get Specific Domain
     *
     * @param string $domain Domain
     * @return GetSpecificDomainConfig Fluent configuration object
     */
    public function getSpecificDomain(string $domain): GetSpecificDomainConfig
    {
        return new GetSpecificDomainConfig($this->client, '/domains/{domain}', 'get', ['domain' => $domain]);
    }

    /**
     * Update a Domain
     *
     * @param string $domain Domain
     * @return UpdateADomainConfig Fluent configuration object
     */
    public function updateADomain(string $domain): UpdateADomainConfig
    {
        return new UpdateADomainConfig($this->client, '/domains/{domain}', 'put', ['domain' => $domain]);
    }

    /**
     * Delete a Domain
     *
     * @param string $domain Domain
     * @return DeleteADomainConfig Fluent configuration object
     */
    public function deleteADomain(string $domain): DeleteADomainConfig
    {
        return new DeleteADomainConfig($this->client, '/domains/{domain}', 'delete', ['domain' => $domain]);
    }

    /**
     * Get Specific Domain With Billing Summary
     *
     * @param string $domain Domain
     * @return GetSpecificDomainWithBillingSummaryConfig Fluent configuration object
     */
    public function getSpecificDomainWithBillingSummary(string $domain): GetSpecificDomainWithBillingSummaryConfig
    {
        return new GetSpecificDomainWithBillingSummaryConfig($this->client, '/domains/{domain}/billing', 'get', ['domain' => $domain]);
    }

    /**
     * Get My Domain Info
     *
     * @return GetMyDomainInfoConfig Fluent configuration object
     */
    public function getMyDomainInfo(): GetMyDomainInfoConfig
    {
        return new GetMyDomainInfoConfig($this->client, '/domains/~', 'get', []);
    }

    /**
     * Check if Domain Exists
     *
     * @param string $domain Domain
     * @return CheckIfDomainExistsConfig Fluent configuration object
     */
    public function checkIfDomainExists(string $domain): CheckIfDomainExistsConfig
    {
        return new CheckIfDomainExistsConfig($this->client, '/domains/{domain}/count', 'get', ['domain' => $domain]);
    }
}

class CreateADomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function music_on_hold_enabled(string $value): self
    {
        $this->data['music-on-hold-enabled'] = $value;
        return $this;
    }

    public function music_on_ring_enabled(string $value): self
    {
        $this->data['music-on-ring-enabled'] = $value;
        return $this;
    }

    public function music_on_hold_randomized_enabled(string $value): self
    {
        $this->data['music-on-hold-randomized-enabled'] = $value;
        return $this;
    }

    public function domain_type(string $value): self
    {
        $this->data['domain-type'] = $value;
        return $this;
    }

    public function dial_plan(string $value): self
    {
        $this->data['dial-plan'] = $value;
        return $this;
    }

    public function dial_policy(string $value): self
    {
        $this->data['dial-policy'] = $value;
        return $this;
    }

    public function email_send_from_address(string $value): self
    {
        $this->data['email-send-from-address'] = $value;
        return $this;
    }

    public function single_sign_on_enabled(string $value): self
    {
        $this->data['single-sign-on-enabled'] = $value;
        return $this;
    }

    public function area_code(float $value): self
    {
        $this->data['area-code'] = $value;
        return $this;
    }

    public function caller_id_name(string $value): self
    {
        $this->data['caller-id-name'] = $value;
        return $this;
    }

    public function caller_id_number(float $value): self
    {
        $this->data['caller-id-number'] = $value;
        return $this;
    }

    public function caller_id_number_emergency(float $value): self
    {
        $this->data['caller-id-number-emergency'] = $value;
        return $this;
    }

    public function limits_max_subcriber_resources_total(int $value): self
    {
        $this->data['limits-max-subcriber-resources-total'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function limits_max_active_calls_offnet(int $value): self
    {
        $this->data['limits-max-active-calls-offnet'] = $value;
        return $this;
    }

    public function limits_max_call_queues(int $value): self
    {
        $this->data['limits-max-call-queues'] = $value;
        return $this;
    }

    public function limits_max_auto_attendants(int $value): self
    {
        $this->data['limits-max-auto-attendants'] = $value;
        return $this;
    }

    public function limits_max_conferences(int $value): self
    {
        $this->data['limits-max-conferences'] = $value;
        return $this;
    }

    public function limits_max_departments(int $value): self
    {
        $this->data['limits-max-departments'] = $value;
        return $this;
    }

    public function limits_max_users(int $value): self
    {
        $this->data['limits-max-users'] = $value;
        return $this;
    }

    public function limits_max_sites(int $value): self
    {
        $this->data['limits-max-sites'] = $value;
        return $this;
    }

    public function limits_max_fax_accounts(int $value): self
    {
        $this->data['limits-max-fax-accounts'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
        return $this;
    }

    public function email_send_smtp_hostname(string $value): self
    {
        $this->data['email-send-smtp-hostname'] = $value;
        return $this;
    }

    public function email_send_smtp_port(string $value): self
    {
        $this->data['email-send-smtp-port'] = $value;
        return $this;
    }

    public function email_send_smtp_username(string $value): self
    {
        $this->data['email-send-smtp-username'] = $value;
        return $this;
    }

    public function email_send_smtp_password(string $value): self
    {
        $this->data['email-send-smtp-password'] = $value;
        return $this;
    }

    public function active_calls_total_current(int $value): self
    {
        $this->data['active-calls-total-current'] = $value;
        return $this;
    }

    public function active_calls_against_license_count(int $value): self
    {
        $this->data['active-calls-against-license-count'] = $value;
        return $this;
    }

    public function active_calls_offnet_current(int $value): self
    {
        $this->data['active-calls-offnet-current'] = $value;
        return $this;
    }

    public function count_subcriber_resources_total(int $value): self
    {
        $this->data['count-subcriber-resources-total'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function voicemail_enabled(string $value): self
    {
        $this->data['voicemail-enabled'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function voicemail_transcription_enabled(string $value): self
    {
        $this->data['voicemail-transcription-enabled'] = $value;
        return $this;
    }

    public function language_token(string $value): self
    {
        $this->data['language-token'] = $value;
        return $this;
    }

    public function is_domain_locked(string $value): self
    {
        $this->data['is-domain-locked'] = $value;
        return $this;
    }

    public function is_stir_enabled(string $value): self
    {
        $this->data['is-stir-enabled'] = $value;
        return $this;
    }

    public function is_ivr_forward_change_blocked(string $value): self
    {
        $this->data['is-ivr-forward-change-blocked'] = $value;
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

class UpdateADomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function reseller(string $value): self
    {
        $this->data['reseller'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function music_on_hold_enabled(string $value): self
    {
        $this->data['music-on-hold-enabled'] = $value;
        return $this;
    }

    public function music_on_ring_enabled(string $value): self
    {
        $this->data['music-on-ring-enabled'] = $value;
        return $this;
    }

    public function music_on_hold_randomized_enabled(string $value): self
    {
        $this->data['music-on-hold-randomized-enabled'] = $value;
        return $this;
    }

    public function domain_type(string $value): self
    {
        $this->data['domain-type'] = $value;
        return $this;
    }

    public function dial_plan(string $value): self
    {
        $this->data['dial-plan'] = $value;
        return $this;
    }

    public function dial_policy(string $value): self
    {
        $this->data['dial-policy'] = $value;
        return $this;
    }

    public function email_send_from_address(string $value): self
    {
        $this->data['email-send-from-address'] = $value;
        return $this;
    }

    public function single_sign_on_enabled(string $value): self
    {
        $this->data['single-sign-on-enabled'] = $value;
        return $this;
    }

    public function area_code(float $value): self
    {
        $this->data['area-code'] = $value;
        return $this;
    }

    public function caller_id_name(string $value): self
    {
        $this->data['caller-id-name'] = $value;
        return $this;
    }

    public function caller_id_number(float $value): self
    {
        $this->data['caller-id-number'] = $value;
        return $this;
    }

    public function caller_id_number_emergency(float $value): self
    {
        $this->data['caller-id-number-emergency'] = $value;
        return $this;
    }

    public function limits_max_subcriber_resources_total(int $value): self
    {
        $this->data['limits-max-subcriber-resources-total'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function limits_max_active_calls_offnet(int $value): self
    {
        $this->data['limits-max-active-calls-offnet'] = $value;
        return $this;
    }

    public function limits_max_call_queues(int $value): self
    {
        $this->data['limits-max-call-queues'] = $value;
        return $this;
    }

    public function limits_max_auto_attendants(int $value): self
    {
        $this->data['limits-max-auto-attendants'] = $value;
        return $this;
    }

    public function limits_max_conferences(int $value): self
    {
        $this->data['limits-max-conferences'] = $value;
        return $this;
    }

    public function limits_max_departments(int $value): self
    {
        $this->data['limits-max-departments'] = $value;
        return $this;
    }

    public function limits_max_users(int $value): self
    {
        $this->data['limits-max-users'] = $value;
        return $this;
    }

    public function limits_max_sites(int $value): self
    {
        $this->data['limits-max-sites'] = $value;
        return $this;
    }

    public function limits_max_fax_accounts(int $value): self
    {
        $this->data['limits-max-fax-accounts'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
        return $this;
    }

    public function email_send_smtp_hostname(string $value): self
    {
        $this->data['email-send-smtp-hostname'] = $value;
        return $this;
    }

    public function email_send_smtp_port(string $value): self
    {
        $this->data['email-send-smtp-port'] = $value;
        return $this;
    }

    public function email_send_smtp_username(string $value): self
    {
        $this->data['email-send-smtp-username'] = $value;
        return $this;
    }

    public function email_send_smtp_password(string $value): self
    {
        $this->data['email-send-smtp-password'] = $value;
        return $this;
    }

    public function active_calls_total_current(int $value): self
    {
        $this->data['active-calls-total-current'] = $value;
        return $this;
    }

    public function active_calls_against_license_count(int $value): self
    {
        $this->data['active-calls-against-license-count'] = $value;
        return $this;
    }

    public function active_calls_offnet_current(int $value): self
    {
        $this->data['active-calls-offnet-current'] = $value;
        return $this;
    }

    public function count_subcriber_resources_total(int $value): self
    {
        $this->data['count-subcriber-resources-total'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function voicemail_enabled(string $value): self
    {
        $this->data['voicemail-enabled'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function voicemail_transcription_enabled(string $value): self
    {
        $this->data['voicemail-transcription-enabled'] = $value;
        return $this;
    }

    public function language_token(string $value): self
    {
        $this->data['language-token'] = $value;
        return $this;
    }

    public function is_domain_locked(string $value): self
    {
        $this->data['is-domain-locked'] = $value;
        return $this;
    }

    public function is_stir_enabled(string $value): self
    {
        $this->data['is-stir-enabled'] = $value;
        return $this;
    }

    public function is_ivr_forward_change_blocked(string $value): self
    {
        $this->data['is-ivr-forward-change-blocked'] = $value;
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
