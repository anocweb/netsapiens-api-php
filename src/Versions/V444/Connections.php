<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Connections Endpoints v44.4
 */
class Connections
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get All Connections
     *
     * @return GetAllConnectionsConfig Fluent configuration object
     */
    public function getAllConnections(): GetAllConnectionsConfig
    {
        return new GetAllConnectionsConfig($this->client, '/connections', 'get', []);
    }

    /**
     * Create a Connection
     *
     * @return CreateAConnectionConfig Fluent configuration object
     */
    public function createAConnection(): CreateAConnectionConfig
    {
        return new CreateAConnectionConfig($this->client, '/connections', 'post', []);
    }

    /**
     * Count All Conections
     *
     * @return CountAllConectionsConfig Fluent configuration object
     */
    public function countAllConections(): CountAllConectionsConfig
    {
        return new CountAllConectionsConfig($this->client, '/connections/count', 'get', []);
    }

    /**
     * Get All Connections for a Domain
     *
     * @param string $domain Domain
     * @return GetAllConnectionsForADomainConfig Fluent configuration object
     */
    public function getAllConnectionsForADomain(string $domain): GetAllConnectionsForADomainConfig
    {
        return new GetAllConnectionsForADomainConfig($this->client, '/domains/{domain}/connections', 'get', ['domain' => $domain]);
    }

    /**
     * Get Specific Connection for a Domain
     *
     * @param string $domain Domain
     * @param string $connection_orig_match_pattern Connection-orig-match-pattern
     * @return GetSpecificConnectionForADomainConfig Fluent configuration object
     */
    public function getSpecificConnectionForADomain(string $domain, string $connection_orig_match_pattern): GetSpecificConnectionForADomainConfig
    {
        return new GetSpecificConnectionForADomainConfig($this->client, '/domains/{domain}/connections/{connection-orig-match-pattern}', 'get', ['domain' => $domain, 'connection-orig-match-pattern' => $connection_orig_match_pattern]);
    }

    /**
     * Delete a Specific Connection for a Domain
     *
     * @param string $domain Domain
     * @param string $connection_orig_match_pattern Connection-orig-match-pattern
     * @return DeleteASpecificConnectionForADomainConfig Fluent configuration object
     */
    public function deleteASpecificConnectionForADomain(string $domain, string $connection_orig_match_pattern): DeleteASpecificConnectionForADomainConfig
    {
        return new DeleteASpecificConnectionForADomainConfig($this->client, '/domains/{domain}/connections/{connection-orig-match-pattern}', 'delete', ['domain' => $domain, 'connection-orig-match-pattern' => $connection_orig_match_pattern]);
    }

    /**
     * Update a Connection
     *
     * @param string $domain Domain
     * @param string $connection_orig_match_pattern Connection-orig-match-pattern
     * @return UpdateAConnectionConfig Fluent configuration object
     */
    public function updateAConnection(string $domain, string $connection_orig_match_pattern): UpdateAConnectionConfig
    {
        return new UpdateAConnectionConfig($this->client, '/domains/{domain}/connections/{connection-orig-match-pattern}', 'put', ['domain' => $domain, 'connection-orig-match-pattern' => $connection_orig_match_pattern]);
    }
}

class CreateAConnectionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function connection_orig_match_pattern(string $value): self
    {
        $this->data['connection-orig-match-pattern'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function connection_term_match_pattern(string $value): self
    {
        $this->data['connection-term-match-pattern'] = $value;
        return $this;
    }

    public function connection_audio_relay_enabled(string $value): self
    {
        $this->data['connection-audio-relay-enabled'] = $value;
        return $this;
    }

    public function connection_address(string $value): self
    {
        $this->data['connection-address'] = $value;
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

    public function limits_max_active_calls_orig(int $value): self
    {
        $this->data['limits-max-active-calls-orig'] = $value;
        return $this;
    }

    public function limits_max_active_calls_term(int $value): self
    {
        $this->data['limits-max-active-calls-term'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function connection_linked_billing_user(string $value): self
    {
        $this->data['connection-linked-billing-user'] = $value;
        return $this;
    }

    public function connection_sip_registration_username(string $value): self
    {
        $this->data['connection-sip-registration-username'] = $value;
        return $this;
    }

    public function connection_sip_registration_password(string $value): self
    {
        $this->data['connection-sip-registration-password'] = $value;
        return $this;
    }

    public function connection_sip_registration_realm(string $value): self
    {
        $this->data['connection-sip-registration-realm'] = $value;
        return $this;
    }

    public function connection_orig_enabled(string $value): self
    {
        $this->data['connection-orig-enabled'] = $value;
        return $this;
    }

    public function connection_term_enabled(string $value): self
    {
        $this->data['connection-term-enabled'] = $value;
        return $this;
    }

    public function connection_translation_request_host(string $value): self
    {
        $this->data['connection-translation-request-host'] = $value;
        return $this;
    }

    public function connection_translation_destination_host(string $value): self
    {
        $this->data['connection-translation-destination-host'] = $value;
        return $this;
    }

    public function connection_translation_request_user(string $value): self
    {
        $this->data['connection-translation-request-user'] = $value;
        return $this;
    }

    public function connection_translation_destination_user(string $value): self
    {
        $this->data['connection-translation-destination-user'] = $value;
        return $this;
    }

    public function connection_translation_source_user(string $value): self
    {
        $this->data['connection-translation-source-user'] = $value;
        return $this;
    }

    public function connection_source_ip_checking_enabled(string $value): self
    {
        $this->data['connection-source-ip-checking-enabled'] = $value;
        return $this;
    }

    public function connection_include_server_header_enabled(string $value): self
    {
        $this->data['connection-include-server-header-enabled'] = $value;
        return $this;
    }

    public function connection_relay_comfort_noise_enabled(string $value): self
    {
        $this->data['connection-relay-comfort-noise-enabled'] = $value;
        return $this;
    }

    public function connection_pcmu_only_enabled(string $value): self
    {
        $this->data['connection-pcmu-only-enabled'] = $value;
        return $this;
    }

    public function connection_enforce_minimum_duration_enabled(string $value): self
    {
        $this->data['connection-enforce-minimum-duration-enabled'] = $value;
        return $this;
    }

    public function connection_bind_to_alternate_interface_enabled(string $value): self
    {
        $this->data['connection-bind-to-alternate-interface-enabled'] = $value;
        return $this;
    }

    public function connection_block_video_in_sdp_enabled(string $value): self
    {
        $this->data['connection-block-video-in-sdp-enabled'] = $value;
        return $this;
    }

    public function connection_sip_get_new_dialog_destination_from(string $value): self
    {
        $this->data['connection-sip-get-new-dialog-destination-from'] = $value;
        return $this;
    }

    public function connection_sip_get_response_destination_from(string $value): self
    {
        $this->data['connection-sip-get-response-destination-from'] = $value;
        return $this;
    }

    public function connection_require_encrypted_audio_enabled(string $value): self
    {
        $this->data['connection-require-encrypted-audio-enabled'] = $value;
        return $this;
    }

    public function connection_sip_transport_protocol(string $value): self
    {
        $this->data['connection-sip-transport-protocol'] = $value;
        return $this;
    }

    public function connection_check_orig_matching_sip_header(string $value): self
    {
        $this->data['connection-check-orig-matching-sip-header'] = $value;
        return $this;
    }

    public function connection_sip_session_timer_enabled(string $value): self
    {
        $this->data['connection-sip-session-timer-enabled'] = $value;
        return $this;
    }

    public function connection_prevent_rtp_port_change_enabled(string $value): self
    {
        $this->data['connection-prevent-rtp-port-change-enabled'] = $value;
        return $this;
    }

    public function connection_hide_post_dial_delay_with_ringback_enabled(string $value): self
    {
        $this->data['connection-hide-post-dial-delay-with-ringback-enabled'] = $value;
        return $this;
    }

    public function connection_remote_ringback_handling(string $value): self
    {
        $this->data['connection-remote-ringback-handling'] = $value;
        return $this;
    }

    public function connection_block_media_in_sip_180_ringing(string $value): self
    {
        $this->data['connection-block-media-in-sip-180-ringing'] = $value;
        return $this;
    }

    public function connection_allow_mid_call_uri_updates_enabled(string $value): self
    {
        $this->data['connection-allow-mid-call-uri-updates-enabled'] = $value;
        return $this;
    }

    public function connection_record_all_calls_enabled(string $value): self
    {
        $this->data['connection-record-all-calls-enabled'] = $value;
        return $this;
    }

    public function connection_custom_p_asserted_id_format(string $value): self
    {
        $this->data['connection-custom-p-asserted-id-format'] = $value;
        return $this;
    }

    public function connection_require_sip_authentication_enabled(string $value): self
    {
        $this->data['connection-require-sip-authentication-enabled'] = $value;
        return $this;
    }

    public function connection_translation_source_host(string $value): self
    {
        $this->data['connection-translation-source-host'] = $value;
        return $this;
    }

    public function utc_offset(string $value): self
    {
        $this->data['utc-offset'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
        return $this;
    }

    public function minimum_call_duration_seconds(int $value): self
    {
        $this->data['minimum-call-duration-seconds'] = $value;
        return $this;
    }

    public function connection_sip_registration_expires_datetime(string $value): self
    {
        $this->data['connection-sip-registration-expires-datetime'] = $value;
        return $this;
    }

    public function connection_sip_authenticate_as_client_enabled(string $value): self
    {
        $this->data['connection-sip-authenticate-as-client-enabled'] = $value;
        return $this;
    }

    public function connection_is_carrier_trunk(string $value): self
    {
        $this->data['connection-is-carrier-trunk'] = $value;
        return $this;
    }

    public function call_routing(string $value): self
    {
        $this->data['call-routing'] = $value;
        return $this;
    }

    public function connection_sip_registration_datetime(string $value): self
    {
        $this->data['connection-sip-registration-datetime'] = $value;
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

class UpdateAConnectionConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function connection_term_match_pattern(string $value): self
    {
        $this->data['connection-term-match-pattern'] = $value;
        return $this;
    }

    public function connection_audio_relay_enabled(string $value): self
    {
        $this->data['connection-audio-relay-enabled'] = $value;
        return $this;
    }

    public function connection_address(string $value): self
    {
        $this->data['connection-address'] = $value;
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

    public function limits_max_active_calls_orig(int $value): self
    {
        $this->data['limits-max-active-calls-orig'] = $value;
        return $this;
    }

    public function limits_max_active_calls_term(int $value): self
    {
        $this->data['limits-max-active-calls-term'] = $value;
        return $this;
    }

    public function limits_max_active_calls_total(int $value): self
    {
        $this->data['limits-max-active-calls-total'] = $value;
        return $this;
    }

    public function connection_linked_billing_user(string $value): self
    {
        $this->data['connection-linked-billing-user'] = $value;
        return $this;
    }

    public function connection_sip_registration_username(string $value): self
    {
        $this->data['connection-sip-registration-username'] = $value;
        return $this;
    }

    public function connection_sip_registration_password(string $value): self
    {
        $this->data['connection-sip-registration-password'] = $value;
        return $this;
    }

    public function connection_sip_registration_realm(string $value): self
    {
        $this->data['connection-sip-registration-realm'] = $value;
        return $this;
    }

    public function connection_orig_enabled(string $value): self
    {
        $this->data['connection-orig-enabled'] = $value;
        return $this;
    }

    public function connection_term_enabled(string $value): self
    {
        $this->data['connection-term-enabled'] = $value;
        return $this;
    }

    public function connection_translation_request_host(string $value): self
    {
        $this->data['connection-translation-request-host'] = $value;
        return $this;
    }

    public function connection_translation_destination_host(string $value): self
    {
        $this->data['connection-translation-destination-host'] = $value;
        return $this;
    }

    public function connection_translation_request_user(string $value): self
    {
        $this->data['connection-translation-request-user'] = $value;
        return $this;
    }

    public function connection_translation_destination_user(string $value): self
    {
        $this->data['connection-translation-destination-user'] = $value;
        return $this;
    }

    public function connection_translation_source_user(string $value): self
    {
        $this->data['connection-translation-source-user'] = $value;
        return $this;
    }

    public function connection_source_ip_checking_enabled(string $value): self
    {
        $this->data['connection-source-ip-checking-enabled'] = $value;
        return $this;
    }

    public function connection_include_server_header_enabled(string $value): self
    {
        $this->data['connection-include-server-header-enabled'] = $value;
        return $this;
    }

    public function connection_relay_comfort_noise_enabled(string $value): self
    {
        $this->data['connection-relay-comfort-noise-enabled'] = $value;
        return $this;
    }

    public function connection_pcmu_only_enabled(string $value): self
    {
        $this->data['connection-pcmu-only-enabled'] = $value;
        return $this;
    }

    public function connection_enforce_minimum_duration_enabled(string $value): self
    {
        $this->data['connection-enforce-minimum-duration-enabled'] = $value;
        return $this;
    }

    public function connection_bind_to_alternate_interface_enabled(string $value): self
    {
        $this->data['connection-bind-to-alternate-interface-enabled'] = $value;
        return $this;
    }

    public function connection_block_video_in_sdp_enabled(string $value): self
    {
        $this->data['connection-block-video-in-sdp-enabled'] = $value;
        return $this;
    }

    public function connection_sip_get_new_dialog_destination_from(string $value): self
    {
        $this->data['connection-sip-get-new-dialog-destination-from'] = $value;
        return $this;
    }

    public function connection_sip_get_response_destination_from(string $value): self
    {
        $this->data['connection-sip-get-response-destination-from'] = $value;
        return $this;
    }

    public function connection_require_encrypted_audio_enabled(string $value): self
    {
        $this->data['connection-require-encrypted-audio-enabled'] = $value;
        return $this;
    }

    public function connection_sip_transport_protocol(string $value): self
    {
        $this->data['connection-sip-transport-protocol'] = $value;
        return $this;
    }

    public function connection_check_orig_matching_sip_header(string $value): self
    {
        $this->data['connection-check-orig-matching-sip-header'] = $value;
        return $this;
    }

    public function connection_sip_session_timer_enabled(string $value): self
    {
        $this->data['connection-sip-session-timer-enabled'] = $value;
        return $this;
    }

    public function connection_prevent_rtp_port_change_enabled(string $value): self
    {
        $this->data['connection-prevent-rtp-port-change-enabled'] = $value;
        return $this;
    }

    public function connection_hide_post_dial_delay_with_ringback_enabled(string $value): self
    {
        $this->data['connection-hide-post-dial-delay-with-ringback-enabled'] = $value;
        return $this;
    }

    public function connection_remote_ringback_handling(string $value): self
    {
        $this->data['connection-remote-ringback-handling'] = $value;
        return $this;
    }

    public function connection_block_media_in_sip_180_ringing(string $value): self
    {
        $this->data['connection-block-media-in-sip-180-ringing'] = $value;
        return $this;
    }

    public function connection_allow_mid_call_uri_updates_enabled(string $value): self
    {
        $this->data['connection-allow-mid-call-uri-updates-enabled'] = $value;
        return $this;
    }

    public function connection_record_all_calls_enabled(string $value): self
    {
        $this->data['connection-record-all-calls-enabled'] = $value;
        return $this;
    }

    public function connection_custom_p_asserted_id_format(string $value): self
    {
        $this->data['connection-custom-p-asserted-id-format'] = $value;
        return $this;
    }

    public function connection_require_sip_authentication_enabled(string $value): self
    {
        $this->data['connection-require-sip-authentication-enabled'] = $value;
        return $this;
    }

    public function connection_translation_source_host(string $value): self
    {
        $this->data['connection-translation-source-host'] = $value;
        return $this;
    }

    public function utc_offset(string $value): self
    {
        $this->data['utc-offset'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
        return $this;
    }

    public function minimum_call_duration_seconds(int $value): self
    {
        $this->data['minimum-call-duration-seconds'] = $value;
        return $this;
    }

    public function connection_sip_registration_expires_datetime(string $value): self
    {
        $this->data['connection-sip-registration-expires-datetime'] = $value;
        return $this;
    }

    public function connection_sip_authenticate_as_client_enabled(string $value): self
    {
        $this->data['connection-sip-authenticate-as-client-enabled'] = $value;
        return $this;
    }

    public function connection_is_carrier_trunk(string $value): self
    {
        $this->data['connection-is-carrier-trunk'] = $value;
        return $this;
    }

    public function call_routing(string $value): self
    {
        $this->data['call-routing'] = $value;
        return $this;
    }

    public function active_calls_max_last_month(int $value): self
    {
        $this->data['active-calls-max-last-month'] = $value;
        return $this;
    }

    public function active_calls_max_this_month(int $value): self
    {
        $this->data['active-calls-max-this-month'] = $value;
        return $this;
    }

    public function active_calls_orig_current(int $value): self
    {
        $this->data['active-calls-orig-current'] = $value;
        return $this;
    }

    public function active_calls_orig_since_startup(int $value): self
    {
        $this->data['active-calls-orig-since-startup'] = $value;
        return $this;
    }

    public function active_calls_term_current(int $value): self
    {
        $this->data['active-calls-term-current'] = $value;
        return $this;
    }

    public function active_calls_term_since_startup(int $value): self
    {
        $this->data['active-calls-term-since-startup'] = $value;
        return $this;
    }

    public function connection_sip_registration_datetime(string $value): self
    {
        $this->data['connection-sip-registration-datetime'] = $value;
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
