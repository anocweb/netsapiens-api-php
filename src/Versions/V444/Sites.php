<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Sites Endpoints v44.4
 */
class Sites
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Sites in Domain
     *
     * @param string $domain Domain
     * @return ReadSitesInDomainConfig Fluent configuration object
     */
    public function readSitesInDomain(string $domain): ReadSitesInDomainConfig
    {
        return new ReadSitesInDomainConfig($this->client, '/domains/{domain}/sites', 'get', ['domain' => $domain]);
    }

    /**
     * Create Site in Domain
     *
     * @param string $domain Domain
     * @return CreateSiteInDomainConfig Fluent configuration object
     */
    public function createSiteInDomain(string $domain): CreateSiteInDomainConfig
    {
        return new CreateSiteInDomainConfig($this->client, '/domains/{domain}/sites', 'post', ['domain' => $domain]);
    }

    /**
     * Update Site in Domain
     *
     * @param string $domain Domain
     * @param string $site Site
     * @return UpdateSiteInDomainConfig Fluent configuration object
     */
    public function updateSiteInDomain(string $domain, string $site): UpdateSiteInDomainConfig
    {
        return new UpdateSiteInDomainConfig($this->client, '/domains/{domain}/sites/{site}', 'put', ['domain' => $domain, 'site' => $site]);
    }

    /**
     * Read Specific Site in Domain
     *
     * @param string $domain Domain
     * @param string $site Site
     * @return ReadSpecificSiteInDomainConfig Fluent configuration object
     */
    public function readSpecificSiteInDomain(string $domain, string $site): ReadSpecificSiteInDomainConfig
    {
        return new ReadSpecificSiteInDomainConfig($this->client, '/domains/{domain}/sites/{site}', 'get', ['domain' => $domain, 'site' => $site]);
    }
}

class CreateSiteInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function site(string $value): self
    {
        $this->data['site'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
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

    public function voicemail_user_control_enabled(string $value): self
    {
        $this->data['voicemail-user-control-enabled'] = $value;
        return $this;
    }

    public function phone_numbers_to_allow_enabled(string $value): self
    {
        $this->data['phone-numbers-to-allow-enabled'] = $value;
        return $this;
    }

    public function phone_numbers_to_reject_enabled(string $value): self
    {
        $this->data['phone-numbers-to-reject-enabled'] = $value;
        return $this;
    }

    public function call_screening_enabled(string $value): self
    {
        $this->data['call-screening-enabled'] = $value;
        return $this;
    }

    public function language_token(string $value): self
    {
        $this->data['language-token'] = $value;
        return $this;
    }

    public function limits_max_data_storage_kilobytes(int $value): self
    {
        $this->data['limits-max-data-storage-kilobytes'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function directory_annouce_in_dial_by_name_enabled(string $value): self
    {
        $this->data['directory-annouce-in-dial-by-name-enabled'] = $value;
        return $this;
    }

    public function voicemail_enabled(string $value): self
    {
        $this->data['voicemail-enabled'] = $value;
        return $this;
    }

    public function voicemail_receive_broadcast_enabled(string $value): self
    {
        $this->data['voicemail-receive-broadcast-enabled'] = $value;
        return $this;
    }

    public function reject_anonymous_calls_enabled(string $value): self
    {
        $this->data['reject-anonymous-calls-enabled'] = $value;
        return $this;
    }

    public function voicemail_playback_announce_datetime_received(string $value): self
    {
        $this->data['voicemail-playback-announce-datetime-received'] = $value;
        return $this;
    }

    public function voicemail_playback_announce_caller_id(string $value): self
    {
        $this->data['voicemail-playback-announce-caller-id'] = $value;
        return $this;
    }

    public function voicemail_playback_sort_newest_to_oldest(string $value): self
    {
        $this->data['voicemail-playback-sort-newest-to-oldest'] = $value;
        return $this;
    }

    public function caller_id_number(int $value): self
    {
        $this->data['caller-id-number'] = $value;
        return $this;
    }

    public function caller_id_name(string $value): self
    {
        $this->data['caller-id-name'] = $value;
        return $this;
    }

    public function caller_id_number_emergency(int $value): self
    {
        $this->data['caller-id-number-emergency'] = $value;
        return $this;
    }

    public function area_code(int $value): self
    {
        $this->data['area-code'] = $value;
        return $this;
    }

    public function directory_name_visible_in_list_enabled(string $value): self
    {
        $this->data['directory-name-visible-in-list-enabled'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function music_on_hold_randomized_enabled(string $value): self
    {
        $this->data['music-on-hold-randomized-enabled'] = $value;
        return $this;
    }

    public function active_calls_total_current(int $value): self
    {
        $this->data['active-calls-total-current'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function created_datetime(string $value): self
    {
        $this->data['created-datetime'] = $value;
        return $this;
    }

    public function last_modified_datetime(string $value): self
    {
        $this->data['last-modified-datetime'] = $value;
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

class UpdateSiteInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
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

    public function voicemail_user_control_enabled(string $value): self
    {
        $this->data['voicemail-user-control-enabled'] = $value;
        return $this;
    }

    public function phone_numbers_to_allow_enabled(string $value): self
    {
        $this->data['phone-numbers-to-allow-enabled'] = $value;
        return $this;
    }

    public function phone_numbers_to_reject_enabled(string $value): self
    {
        $this->data['phone-numbers-to-reject-enabled'] = $value;
        return $this;
    }

    public function call_screening_enabled(string $value): self
    {
        $this->data['call-screening-enabled'] = $value;
        return $this;
    }

    public function language_token(string $value): self
    {
        $this->data['language-token'] = $value;
        return $this;
    }

    public function limits_max_data_storage_kilobytes(int $value): self
    {
        $this->data['limits-max-data-storage-kilobytes'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function directory_annouce_in_dial_by_name_enabled(string $value): self
    {
        $this->data['directory-annouce-in-dial-by-name-enabled'] = $value;
        return $this;
    }

    public function voicemail_enabled(string $value): self
    {
        $this->data['voicemail-enabled'] = $value;
        return $this;
    }

    public function voicemail_receive_broadcast_enabled(string $value): self
    {
        $this->data['voicemail-receive-broadcast-enabled'] = $value;
        return $this;
    }

    public function reject_anonymous_calls_enabled(string $value): self
    {
        $this->data['reject-anonymous-calls-enabled'] = $value;
        return $this;
    }

    public function voicemail_playback_announce_datetime_received(string $value): self
    {
        $this->data['voicemail-playback-announce-datetime-received'] = $value;
        return $this;
    }

    public function voicemail_playback_announce_caller_id(string $value): self
    {
        $this->data['voicemail-playback-announce-caller-id'] = $value;
        return $this;
    }

    public function voicemail_playback_sort_newest_to_oldest(string $value): self
    {
        $this->data['voicemail-playback-sort-newest-to-oldest'] = $value;
        return $this;
    }

    public function caller_id_number(int $value): self
    {
        $this->data['caller-id-number'] = $value;
        return $this;
    }

    public function caller_id_name(string $value): self
    {
        $this->data['caller-id-name'] = $value;
        return $this;
    }

    public function caller_id_number_emergency(int $value): self
    {
        $this->data['caller-id-number-emergency'] = $value;
        return $this;
    }

    public function area_code(int $value): self
    {
        $this->data['area-code'] = $value;
        return $this;
    }

    public function directory_name_visible_in_list_enabled(string $value): self
    {
        $this->data['directory-name-visible-in-list-enabled'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function music_on_hold_randomized_enabled(string $value): self
    {
        $this->data['music-on-hold-randomized-enabled'] = $value;
        return $this;
    }

    public function active_calls_total_current(int $value): self
    {
        $this->data['active-calls-total-current'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function created_datetime(string $value): self
    {
        $this->data['created-datetime'] = $value;
        return $this;
    }

    public function last_modified_datetime(string $value): self
    {
        $this->data['last-modified-datetime'] = $value;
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
