<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Voicemail Reminders Endpoints v44.4
 */
class VoicemailReminders
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Get Voicemail Reminders for Specific User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return GetVoicemailRemindersForSpecificUserConfig Fluent configuration object
     */
    public function getVoicemailRemindersForSpecificUser(string $domain, string $user): GetVoicemailRemindersForSpecificUserConfig
    {
        return new GetVoicemailRemindersForSpecificUserConfig($this->client, '/domains/{domain}/users/{user}/vmailnag', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Delete Voicemail Reminders for Specific User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return DeleteVoicemailRemindersForSpecificUserConfig Fluent configuration object
     */
    public function deleteVoicemailRemindersForSpecificUser(string $domain, string $user): DeleteVoicemailRemindersForSpecificUserConfig
    {
        return new DeleteVoicemailRemindersForSpecificUserConfig($this->client, '/domains/{domain}/users/{user}/vmailnag', 'delete', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create Voicemail Reminder
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateVoicemailReminderConfig Fluent configuration object
     */
    public function createVoicemailReminder(string $domain, string $user): CreateVoicemailReminderConfig
    {
        return new CreateVoicemailReminderConfig($this->client, '/domains/{domain}/users/{user}/vmailnag', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update Voicemail Reminders for Specific User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return UpdateVoicemailRemindersForSpecificUserConfig Fluent configuration object
     */
    public function updateVoicemailRemindersForSpecificUser(string $domain, string $user): UpdateVoicemailRemindersForSpecificUserConfig
    {
        return new UpdateVoicemailRemindersForSpecificUserConfig($this->client, '/domains/{domain}/users/{user}/vmailnag', 'put', ['domain' => $domain, 'user' => $user]);
    }
}

class CreateVoicemailReminderConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function voicemail_reminder_phonecall_enabled(string $value): self
    {
        $this->data['voicemail-reminder-phonecall-enabled'] = $value;
        return $this;
    }

    public function voicemail_reminder_phonecall_phonenumber_array(array $value): self
    {
        $this->data['voicemail-reminder-phonecall-phonenumber-array'] = $value;
        return $this;
    }

    public function voicemail_reminder_sms_enabled(string $value): self
    {
        $this->data['voicemail-reminder-sms-enabled'] = $value;
        return $this;
    }

    public function voicemail_reminder_sms_phonenumber_array(array $value): self
    {
        $this->data['voicemail-reminder-sms-phonenumber-array'] = $value;
        return $this;
    }

    public function voicemail_reminder_email_enabled(string $value): self
    {
        $this->data['voicemail-reminder-email-enabled'] = $value;
        return $this;
    }

    public function voicemail_reminder_email_address_array(array $value): self
    {
        $this->data['voicemail-reminder-email-address-array'] = $value;
        return $this;
    }

    public function voicemail_reminder_interval_minutes(int $value): self
    {
        $this->data['voicemail-reminder-interval-minutes'] = $value;
        return $this;
    }

    public function voicemail_reminder_last_sent(int $value): self
    {
        $this->data['voicemail-reminder-last-sent'] = $value;
        return $this;
    }

    public function voicemail_reminder_control_server(string $value): self
    {
        $this->data['voicemail-reminder-control-server'] = $value;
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

class UpdateVoicemailRemindersForSpecificUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function voicemail_reminder_phonecall_enabled(string $value): self
    {
        $this->data['voicemail-reminder-phonecall-enabled'] = $value;
        return $this;
    }

    public function voicemail_reminder_phonecall_phonenumber_array(array $value): self
    {
        $this->data['voicemail-reminder-phonecall-phonenumber-array'] = $value;
        return $this;
    }

    public function voicemail_reminder_sms_enabled(string $value): self
    {
        $this->data['voicemail-reminder-sms-enabled'] = $value;
        return $this;
    }

    public function voicemail_reminder_sms_phonenumber_array(array $value): self
    {
        $this->data['voicemail-reminder-sms-phonenumber-array'] = $value;
        return $this;
    }

    public function voicemail_reminder_email_enabled(string $value): self
    {
        $this->data['voicemail-reminder-email-enabled'] = $value;
        return $this;
    }

    public function voicemail_reminder_email_address_array(array $value): self
    {
        $this->data['voicemail-reminder-email-address-array'] = $value;
        return $this;
    }

    public function voicemail_reminder_interval_minutes(int $value): self
    {
        $this->data['voicemail-reminder-interval-minutes'] = $value;
        return $this;
    }

    public function voicemail_reminder_last_sent(int $value): self
    {
        $this->data['voicemail-reminder-last-sent'] = $value;
        return $this;
    }

    public function voicemail_reminder_control_server(string $value): self
    {
        $this->data['voicemail-reminder-control-server'] = $value;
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
