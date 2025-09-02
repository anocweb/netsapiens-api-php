<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Users Endpoints v44.4
 */
class Users
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Search for Users in Domain
     *
     * @param string $domain Domain
     * @return SearchForUsersInDomainConfig Fluent configuration object
     */
    public function searchForUsersInDomain(string $domain): SearchForUsersInDomainConfig
    {
        return new SearchForUsersInDomainConfig($this->client, '/domains/{domain}/users', 'get', ['domain' => $domain]);
    }

    /**
     * Create User in Domain
     *
     * @param string $domain Domain
     * @return CreateUserInDomainConfig Fluent configuration object
     */
    public function createUserInDomain(string $domain): CreateUserInDomainConfig
    {
        return new CreateUserInDomainConfig($this->client, '/domains/{domain}/users', 'post', ['domain' => $domain]);
    }

    /**
     * Count users in Domain
     *
     * @param string $domain Domain
     * @return CountUsersInDomainConfig Fluent configuration object
     */
    public function countUsersInDomain(string $domain): CountUsersInDomainConfig
    {
        return new CountUsersInDomainConfig($this->client, '/domains/{domain}/users/count', 'get', ['domain' => $domain]);
    }

    /**
     * Delete User in Domain
     *
     * @param string $domain Domain
     * @param string $user User
     * @return DeleteUserInDomainConfig Fluent configuration object
     */
    public function deleteUserInDomain(string $domain, string $user): DeleteUserInDomainConfig
    {
        return new DeleteUserInDomainConfig($this->client, '/domains/{domain}/users/{user}', 'delete', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update a User in Domain
     *
     * @param string $domain Domain
     * @param string $user User
     * @return UpdateAUserInDomainConfig Fluent configuration object
     */
    public function updateAUserInDomain(string $domain, string $user): UpdateAUserInDomainConfig
    {
        return new UpdateAUserInDomainConfig($this->client, '/domains/{domain}/users/{user}', 'put', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Get Specific User in Domain
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetSpecificUserInDomainConfig Fluent configuration object
     */
    public function getSpecificUserInDomain(string $domain, string $user): GetSpecificUserInDomainConfig
    {
        return new GetSpecificUserInDomainConfig($this->client, '/domains/{domain}/users/{user}', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Get My User
     *
     * @return GetMyUserConfig Fluent configuration object
     */
    public function getMyUser(): GetMyUserConfig
    {
        return new GetMyUserConfig($this->client, '/domains/~/users/~', 'get', []);
    }
}

class CreateUserInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function name_first_name(string $value): self
    {
        $this->data['name-first-name'] = $value;
        return $this;
    }

    public function name_last_name(string $value): self
    {
        $this->data['name-last-name'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function email_address(string $value): self
    {
        $this->data['email-address'] = $value;
        return $this;
    }

    public function user_scope(string $value): self
    {
        $this->data['user-scope'] = $value;
        return $this;
    }

    public function department(string $value): self
    {
        $this->data['department'] = $value;
        return $this;
    }

    public function site(string $value): self
    {
        $this->data['site'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
        return $this;
    }

    public function voicemail_login_pin(int $value): self
    {
        $this->data['voicemail-login-pin'] = $value;
        return $this;
    }

    public function privacy(string $value): self
    {
        $this->data['privacy'] = $value;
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

    public function status_message(string $value): self
    {
        $this->data['status-message'] = $value;
        return $this;
    }

    public function user_presence_status(string $value): self
    {
        $this->data['user-presence-status'] = $value;
        return $this;
    }

    public function directory_name_number_dtmf_mapping(int $value): self
    {
        $this->data['directory-name-number-dtmf-mapping'] = $value;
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

    public function ring_no_answer_timeout_seconds(int $value): self
    {
        $this->data['ring-no-answer-timeout-seconds'] = $value;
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

    public function directory_override_order_duplicate_dtmf_mapping(int $value): self
    {
        $this->data['directory-override-order-duplicate-dtmf-mapping'] = $value;
        return $this;
    }

    public function voicemail_greeting_index(int $value): self
    {
        $this->data['voicemail-greeting-index'] = $value;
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

    public function email_send_alert_new_voicemail_cc_list_csv(string $value): self
    {
        $this->data['email-send-alert-new-voicemail-cc-list-csv'] = $value;
        return $this;
    }

    public function email_send_alert_new_voicemail_behavior(string $value): self
    {
        $this->data['email-send-alert-new-voicemail-behavior'] = $value;
        return $this;
    }

    public function email_send_alert_new_voicemail_enabled(string $value): self
    {
        $this->data['email-send-alert-new-voicemail-enabled'] = $value;
        return $this;
    }

    public function email_send_alert_new_missed_call_enabled(string $value): self
    {
        $this->data['email-send-alert-new-missed-call-enabled'] = $value;
        return $this;
    }

    public function email_send_alert_data_storage_limit_reached_enabled(string $value): self
    {
        $this->data['email-send-alert-data-storage-limit-reached-enabled'] = $value;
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

    public function service_code(string $value): self
    {
        $this->data['service-code'] = $value;
        return $this;
    }

    public function voicemail_transcription_enabled(string $value): self
    {
        $this->data['voicemail-transcription-enabled'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function call_recordings_hide_from_others_enabled(string $value): self
    {
        $this->data['call-recordings-hide-from-others-enabled'] = $value;
        return $this;
    }

    public function music_on_hold_randomized_enabled(string $value): self
    {
        $this->data['music-on-hold-randomized-enabled'] = $value;
        return $this;
    }

    public function music_on_hold_comfort_message_repeat_interval_seconds(int $value): self
    {
        $this->data['music-on-hold-comfort-message-repeat-interval-seconds'] = $value;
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

    public function account_status(string $value): self
    {
        $this->data['account-status'] = $value;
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

class UpdateAUserInDomainConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function name_first_name(string $value): self
    {
        $this->data['name-first-name'] = $value;
        return $this;
    }

    public function name_last_name(string $value): self
    {
        $this->data['name-last-name'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function email_address(string $value): self
    {
        $this->data['email-address'] = $value;
        return $this;
    }

    public function user_scope(string $value): self
    {
        $this->data['user-scope'] = $value;
        return $this;
    }

    public function department(string $value): self
    {
        $this->data['department'] = $value;
        return $this;
    }

    public function site(string $value): self
    {
        $this->data['site'] = $value;
        return $this;
    }

    public function time_zone(string $value): self
    {
        $this->data['time-zone'] = $value;
        return $this;
    }

    public function voicemail_login_pin(int $value): self
    {
        $this->data['voicemail-login-pin'] = $value;
        return $this;
    }

    public function privacy(string $value): self
    {
        $this->data['privacy'] = $value;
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

    public function status_message(string $value): self
    {
        $this->data['status-message'] = $value;
        return $this;
    }

    public function user_presence_status(string $value): self
    {
        $this->data['user-presence-status'] = $value;
        return $this;
    }

    public function directory_name_number_dtmf_mapping(int $value): self
    {
        $this->data['directory-name-number-dtmf-mapping'] = $value;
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

    public function ring_no_answer_timeout_seconds(int $value): self
    {
        $this->data['ring-no-answer-timeout-seconds'] = $value;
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

    public function directory_override_order_duplicate_dtmf_mapping(int $value): self
    {
        $this->data['directory-override-order-duplicate-dtmf-mapping'] = $value;
        return $this;
    }

    public function voicemail_greeting_index(int $value): self
    {
        $this->data['voicemail-greeting-index'] = $value;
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

    public function email_send_alert_new_voicemail_cc_list_csv(string $value): self
    {
        $this->data['email-send-alert-new-voicemail-cc-list-csv'] = $value;
        return $this;
    }

    public function email_send_alert_new_voicemail_behavior(string $value): self
    {
        $this->data['email-send-alert-new-voicemail-behavior'] = $value;
        return $this;
    }

    public function email_send_alert_new_voicemail_enabled(string $value): self
    {
        $this->data['email-send-alert-new-voicemail-enabled'] = $value;
        return $this;
    }

    public function email_send_alert_new_missed_call_enabled(string $value): self
    {
        $this->data['email-send-alert-new-missed-call-enabled'] = $value;
        return $this;
    }

    public function email_send_alert_data_storage_limit_reached_enabled(string $value): self
    {
        $this->data['email-send-alert-data-storage-limit-reached-enabled'] = $value;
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

    public function service_code(string $value): self
    {
        $this->data['service-code'] = $value;
        return $this;
    }

    public function voicemail_transcription_enabled(string $value): self
    {
        $this->data['voicemail-transcription-enabled'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function call_recordings_hide_from_others_enabled(string $value): self
    {
        $this->data['call-recordings-hide-from-others-enabled'] = $value;
        return $this;
    }

    public function music_on_hold_randomized_enabled(string $value): self
    {
        $this->data['music-on-hold-randomized-enabled'] = $value;
        return $this;
    }

    public function music_on_hold_comfort_message_repeat_interval_seconds(int $value): self
    {
        $this->data['music-on-hold-comfort-message-repeat-interval-seconds'] = $value;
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

    public function account_status(string $value): self
    {
        $this->data['account-status'] = $value;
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
