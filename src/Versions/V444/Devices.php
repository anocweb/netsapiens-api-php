<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Devices Endpoints v44.4
 */
class Devices
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Devices for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetDevicesForUserConfig Fluent configuration object
     */
    public function getDevicesForUser(string $domain, string $user): GetDevicesForUserConfig
    {
        return new GetDevicesForUserConfig($this->client, '/domains/{domain}/users/{user}/devices', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create Device for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateDeviceForUserConfig Fluent configuration object
     */
    public function createDeviceForUser(string $domain, string $user): CreateDeviceForUserConfig
    {
        return new CreateDeviceForUserConfig($this->client, '/domains/{domain}/users/{user}/devices', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update Device for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $device Device
     * @return UpdateDeviceForUserConfig Fluent configuration object
     */
    public function updateDeviceForUser(string $domain, string $user, string $device): UpdateDeviceForUserConfig
    {
        return new UpdateDeviceForUserConfig($this->client, '/domains/{domain}/users/{user}/devices/{device}', 'put', ['domain' => $domain, 'user' => $user, 'device' => $device]);
    }

    /**
     * Delete Device for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $device Device
     * @return DeleteDeviceForUserConfig Fluent configuration object
     */
    public function deleteDeviceForUser(string $domain, string $user, string $device): DeleteDeviceForUserConfig
    {
        return new DeleteDeviceForUserConfig($this->client, '/domains/{domain}/users/{user}/devices/{device}', 'delete', ['domain' => $domain, 'user' => $user, 'device' => $device]);
    }

    /**
     * Get Specifc Device
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $device Device
     * @return GetSpecifcDeviceConfig Fluent configuration object
     */
    public function getSpecifcDevice(string $domain, string $user, string $device): GetSpecifcDeviceConfig
    {
        return new GetSpecifcDeviceConfig($this->client, '/domains/{domain}/users/{user}/devices/{device}', 'get', ['domain' => $domain, 'user' => $user, 'device' => $device]);
    }
}

class CreateDeviceForUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function device(string $value): self
    {
        $this->data['device'] = $value;
        return $this;
    }

    public function device_sip_registration_uri(string $value): self
    {
        $this->data['device-sip-registration-uri'] = $value;
        return $this;
    }

    public function device_sip_registration_state(string $value): self
    {
        $this->data['device-sip-registration-state'] = $value;
        return $this;
    }

    public function device_sip_registration_password(string $value): self
    {
        $this->data['device-sip-registration-password'] = $value;
        return $this;
    }

    public function caller_id_number_emergency(string $value): self
    {
        $this->data['caller-id-number-emergency'] = $value;
        return $this;
    }

    public function device_force_notify_new_voicemails_enabled(string $value): self
    {
        $this->data['device-force-notify-new-voicemails-enabled'] = $value;
        return $this;
    }

    public function device_level_call_recording_enabled(string $value): self
    {
        $this->data['device-level-call-recording-enabled'] = $value;
        return $this;
    }

    public function device_push_enabled(string $value): self
    {
        $this->data['device-push-enabled'] = $value;
        return $this;
    }

    public function device_sip_registration_contact(string $value): self
    {
        $this->data['device-sip-registration-contact'] = $value;
        return $this;
    }

    public function device_sip_registration_core_server(string $value): self
    {
        $this->data['device-sip-registration-core-server'] = $value;
        return $this;
    }

    public function device_sip_registration_datetime(string $value): self
    {
        $this->data['device-sip-registration-datetime'] = $value;
        return $this;
    }

    public function device_sip_registration_expires_datetime(string $value): self
    {
        $this->data['device-sip-registration-expires-datetime'] = $value;
        return $this;
    }

    public function device_sip_registration_expiry_seconds(int $value): self
    {
        $this->data['device-sip-registration-expiry-seconds'] = $value;
        return $this;
    }

    public function device_sip_registration_ignore_for_presence_calculation(string $value): self
    {
        $this->data['device-sip-registration-ignore-for-presence-calculation'] = $value;
        return $this;
    }

    public function device_sip_registration_ignore_report_enabled(string $value): self
    {
        $this->data['device-sip-registration-ignore-report-enabled'] = $value;
        return $this;
    }

    public function device_sip_registration_ip_address(string $value): self
    {
        $this->data['device-sip-registration-ip-address'] = $value;
        return $this;
    }

    public function device_sip_registration_user_agent(string $value): self
    {
        $this->data['device-sip-registration-user-agent'] = $value;
        return $this;
    }

    public function device_sip_no_to_tag_in_cancel(string $value): self
    {
        $this->data['device-sip-no-to-tag-in-cancel'] = $value;
        return $this;
    }

    public function device_srtp_enabled(string $value): self
    {
        $this->data['device-srtp-enabled'] = $value;
        return $this;
    }

    public function auto_answer_enabled(string $value): self
    {
        $this->data['auto-answer-enabled'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function device_sip_allowed_user_agent(string $value): self
    {
        $this->data['device-sip-allowed-user-agent'] = $value;
        return $this;
    }

    public function device_sip_nat_traversal_enabled(string $value): self
    {
        $this->data['device-sip-nat-traversal-enabled'] = $value;
        return $this;
    }

    public function device_sip_latency_seconds_current(float $value): self
    {
        $this->data['device-sip-latency-seconds-current'] = $value;
        return $this;
    }

    public function device_sip_latency_seconds_average(float $value): self
    {
        $this->data['device-sip-latency-seconds-average'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function error_reading_from_endpoint_module(string $value): self
    {
        $this->data['error-reading-from-endpoint-module'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function name_full_name(string $value): self
    {
        $this->data['name-full-name'] = $value;
        return $this;
    }

    public function device_models_model(string $value): self
    {
        $this->data['device-models-model'] = $value;
        return $this;
    }

    public function device_provisioning_mac_address(string $value): self
    {
        $this->data['device-provisioning-mac-address'] = $value;
        return $this;
    }

    public function device_provisioning_registration_core_server(string $value): self
    {
        $this->data['device-provisioning-registration-core-server'] = $value;
        return $this;
    }

    public function device_provisioning_sip_transport_protocol(string $value): self
    {
        $this->data['device-provisioning-sip-transport-protocol'] = $value;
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

    public function device_provisioning_line(int $value): self
    {
        $this->data['device-provisioning-line'] = $value;
        return $this;
    }

    public function device_provisioning_overrides(string $value): self
    {
        $this->data['device-provisioning-overrides'] = $value;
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

class UpdateDeviceForUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function device_sip_registration_uri(string $value): self
    {
        $this->data['device-sip-registration-uri'] = $value;
        return $this;
    }

    public function device_sip_registration_state(string $value): self
    {
        $this->data['device-sip-registration-state'] = $value;
        return $this;
    }

    public function device_sip_registration_password(string $value): self
    {
        $this->data['device-sip-registration-password'] = $value;
        return $this;
    }

    public function caller_id_number_emergency(string $value): self
    {
        $this->data['caller-id-number-emergency'] = $value;
        return $this;
    }

    public function device_force_notify_new_voicemails_enabled(string $value): self
    {
        $this->data['device-force-notify-new-voicemails-enabled'] = $value;
        return $this;
    }

    public function device_level_call_recording_enabled(string $value): self
    {
        $this->data['device-level-call-recording-enabled'] = $value;
        return $this;
    }

    public function device_push_enabled(string $value): self
    {
        $this->data['device-push-enabled'] = $value;
        return $this;
    }

    public function device_sip_registration_contact(string $value): self
    {
        $this->data['device-sip-registration-contact'] = $value;
        return $this;
    }

    public function device_sip_registration_core_server(string $value): self
    {
        $this->data['device-sip-registration-core-server'] = $value;
        return $this;
    }

    public function device_sip_registration_datetime(string $value): self
    {
        $this->data['device-sip-registration-datetime'] = $value;
        return $this;
    }

    public function device_sip_registration_expires_datetime(string $value): self
    {
        $this->data['device-sip-registration-expires-datetime'] = $value;
        return $this;
    }

    public function device_sip_registration_expiry_seconds(int $value): self
    {
        $this->data['device-sip-registration-expiry-seconds'] = $value;
        return $this;
    }

    public function device_sip_registration_ignore_for_presence_calculation(string $value): self
    {
        $this->data['device-sip-registration-ignore-for-presence-calculation'] = $value;
        return $this;
    }

    public function device_sip_registration_ignore_report_enabled(string $value): self
    {
        $this->data['device-sip-registration-ignore-report-enabled'] = $value;
        return $this;
    }

    public function device_sip_registration_ip_address(string $value): self
    {
        $this->data['device-sip-registration-ip-address'] = $value;
        return $this;
    }

    public function device_sip_registration_user_agent(string $value): self
    {
        $this->data['device-sip-registration-user-agent'] = $value;
        return $this;
    }

    public function device_sip_no_to_tag_in_cancel(string $value): self
    {
        $this->data['device-sip-no-to-tag-in-cancel'] = $value;
        return $this;
    }

    public function device_srtp_enabled(string $value): self
    {
        $this->data['device-srtp-enabled'] = $value;
        return $this;
    }

    public function auto_answer_enabled(string $value): self
    {
        $this->data['auto-answer-enabled'] = $value;
        return $this;
    }

    public function recording_configuration(string $value): self
    {
        $this->data['recording-configuration'] = $value;
        return $this;
    }

    public function device_sip_allowed_user_agent(string $value): self
    {
        $this->data['device-sip-allowed-user-agent'] = $value;
        return $this;
    }

    public function device_sip_nat_traversal_enabled(string $value): self
    {
        $this->data['device-sip-nat-traversal-enabled'] = $value;
        return $this;
    }

    public function device_sip_latency_seconds_current(float $value): self
    {
        $this->data['device-sip-latency-seconds-current'] = $value;
        return $this;
    }

    public function device_sip_latency_seconds_average(float $value): self
    {
        $this->data['device-sip-latency-seconds-average'] = $value;
        return $this;
    }

    public function emergency_address_id(string $value): self
    {
        $this->data['emergency-address-id'] = $value;
        return $this;
    }

    public function error_reading_from_endpoint_module(string $value): self
    {
        $this->data['error-reading-from-endpoint-module'] = $value;
        return $this;
    }

    public function login_username(string $value): self
    {
        $this->data['login-username'] = $value;
        return $this;
    }

    public function name_full_name(string $value): self
    {
        $this->data['name-full-name'] = $value;
        return $this;
    }

    public function device_models_model(string $value): self
    {
        $this->data['device-models-model'] = $value;
        return $this;
    }

    public function device_provisioning_mac_address(string $value): self
    {
        $this->data['device-provisioning-mac-address'] = $value;
        return $this;
    }

    public function device_provisioning_registration_core_server(string $value): self
    {
        $this->data['device-provisioning-registration-core-server'] = $value;
        return $this;
    }

    public function device_provisioning_sip_transport_protocol(string $value): self
    {
        $this->data['device-provisioning-sip-transport-protocol'] = $value;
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

    public function device_provisioning_line(int $value): self
    {
        $this->data['device-provisioning-line'] = $value;
        return $this;
    }

    public function device_provisioning_overrides(string $value): self
    {
        $this->data['device-provisioning-overrides'] = $value;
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
