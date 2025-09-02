<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Meetings Endpoints v44.4
 */
class Meetings
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Create a Meeting with Id
     *
     * API v1 create meeting passing in newly requested meeting Id
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $id Id
     * @return CreateAMeetingWithIdConfig Fluent configuration object
     */
    public function createAMeetingWithId(string $domain, string $user, string $id): CreateAMeetingWithIdConfig
    {
        return new CreateAMeetingWithIdConfig($this->client, '/domains/{domain}/users/{user}/meetings/{id}', 'post', ['domain' => $domain, 'user' => $user, 'id' => $id]);
    }

    /**
     * Read Meeting
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $id Id
     * @return ReadMeetingConfig Fluent configuration object
     */
    public function readMeeting(string $domain, string $user, string $id): ReadMeetingConfig
    {
        return new ReadMeetingConfig($this->client, '/domains/{domain}/users/{user}/meetings/{id}', 'get', ['domain' => $domain, 'user' => $user, 'id' => $id]);
    }

    /**
     * Create a Meeting
     *
     * Create a new meeting wit
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateAMeetingConfig Fluent configuration object
     */
    public function createAMeeting(string $domain, string $user): CreateAMeetingConfig
    {
        return new CreateAMeetingConfig($this->client, '/domains/{domain}/users/{user}/meetings', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Read Meetings for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadMeetingsForUserConfig Fluent configuration object
     */
    public function readMeetingsForUser(string $domain, string $user): ReadMeetingsForUserConfig
    {
        return new ReadMeetingsForUserConfig($this->client, '/domains/{domain}/users/{user}/meetings', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Count Domains Meetings
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CountDomainsMeetingsConfig Fluent configuration object
     */
    public function countDomainsMeetings(string $domain, string $user): CountDomainsMeetingsConfig
    {
        return new CountDomainsMeetingsConfig($this->client, '/domains/{domain}/users/{user}/meetings/count', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Count Meeting
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $meeting_id Meeting_id
     * @return CountMeetingConfig Fluent configuration object
     */
    public function countMeeting(string $domain, string $user, string $meeting_id): CountMeetingConfig
    {
        return new CountMeetingConfig($this->client, '/domains/{domain}/users/{user}/meetings/{meeting_id}/count', 'get', ['domain' => $domain, 'user' => $user, 'meeting_id' => $meeting_id]);
    }

    /**
     * Register Meeting
     *
     * @param string $meeting_registration_id Meeting_registration_id
     * @return RegisterMeetingConfig Fluent configuration object
     */
    public function registerMeeting(string $meeting_registration_id): RegisterMeetingConfig
    {
        return new RegisterMeetingConfig($this->client, '/meetings/register/{meeting_registration_id}', 'post', ['meeting_registration_id' => $meeting_registration_id]);
    }

    /**
     * Update a Meeting
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $meeting Meeting
     * @return UpdateAMeetingConfig Fluent configuration object
     */
    public function updateAMeeting(string $domain, string $user, string $meeting): UpdateAMeetingConfig
    {
        return new UpdateAMeetingConfig($this->client, '/domains/{domain}/users/{user}/meetings/{meeting}', 'put', ['domain' => $domain, 'user' => $user, 'meeting' => $meeting]);
    }

    /**
     * Delete a Meeting
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $meeting Meeting
     * @return DeleteAMeetingConfig Fluent configuration object
     */
    public function deleteAMeeting(string $domain, string $user, string $meeting): DeleteAMeetingConfig
    {
        return new DeleteAMeetingConfig($this->client, '/domains/{domain}/users/{user}/meetings/{meeting}', 'delete', ['domain' => $domain, 'user' => $user, 'meeting' => $meeting]);
    }

    /**
     * Request a Meeting ID
     *
     * API v1 request Id prior to create meeting
     *
     * @param string $domain Domain
     * @param string $user User
     * @return RequestAMeetingIdConfig Fluent configuration object
     */
    public function requestAMeetingId(string $domain, string $user): RequestAMeetingIdConfig
    {
        return new RequestAMeetingIdConfig($this->client, '/domains/{domain}/users/{user}/meetings/getId', 'post', ['domain' => $domain, 'user' => $user]);
    }
}

class CreateAMeetingWithIdConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function current_timestamp(string $value): self
    {
        $this->data['current_timestamp'] = $value;
        return $this;
    }

    public function meeting_calendar_invite_id(string $value): self
    {
        $this->data['meeting-calendar-invite-id'] = $value;
        return $this;
    }

    public function meeting_ordinal_sequence(int $value): self
    {
        $this->data['meeting-ordinal-sequence'] = $value;
        return $this;
    }

    public function core_server(string $value): self
    {
        $this->data['core-server'] = $value;
        return $this;
    }

    public function chat_session_id(string $value): self
    {
        $this->data['chat-session-id'] = $value;
        return $this;
    }

    public function meeting_registration_id(string $value): self
    {
        $this->data['meeting-registration-id'] = $value;
        return $this;
    }

    public function meeting_instance_id(string $value): self
    {
        $this->data['meeting-instance-id'] = $value;
        return $this;
    }

    public function meeting_name(string $value): self
    {
        $this->data['meeting-name'] = $value;
        return $this;
    }

    public function meeting_type(string $value): self
    {
        $this->data['meeting-type'] = $value;
        return $this;
    }

    public function limits_max_participants(int $value): self
    {
        $this->data['limits-max-participants'] = $value;
        return $this;
    }

    public function meeting_status(string $value): self
    {
        $this->data['meeting-status'] = $value;
        return $this;
    }

    public function meeting_schedule_start_datetime(string $value): self
    {
        $this->data['meeting-schedule-start-datetime'] = $value;
        return $this;
    }

    public function timezone(string $value): self
    {
        $this->data['timezone'] = $value;
        return $this;
    }

    public function meeting_schedule_duration_minutes(int $value): self
    {
        $this->data['meeting-schedule-duration-minutes'] = $value;
        return $this;
    }

    public function meeting_schedule_recurrence_rule(string $value): self
    {
        $this->data['meeting-schedule-recurrence-rule'] = $value;
        return $this;
    }

    public function meeting_video_allowed_from(string $value): self
    {
        $this->data['meeting-video-allowed-from'] = $value;
        return $this;
    }

    public function meeting_audio_allowed_from(string $value): self
    {
        $this->data['meeting-audio-allowed-from'] = $value;
        return $this;
    }

    public function meeting_chat_enabled(string $value): self
    {
        $this->data['meeting-chat-enabled'] = $value;
        return $this;
    }

    public function meeting_chat_history_enabled(string $value): self
    {
        $this->data['meeting-chat-history-enabled'] = $value;
        return $this;
    }

    public function meeting_question_answer_enabled(string $value): self
    {
        $this->data['meeting-question-answer-enabled'] = $value;
        return $this;
    }

    public function meeting_recording_enabled(string $value): self
    {
        $this->data['meeting-recording-enabled'] = $value;
        return $this;
    }

    public function meeting_join_require_invite_enabled(string $value): self
    {
        $this->data['meeting-join-require-invite-enabled'] = $value;
        return $this;
    }

    public function meeting_join_require_passcode_enabled(string $value): self
    {
        $this->data['meeting-join-require-passcode-enabled'] = $value;
        return $this;
    }

    public function meeting_require_host_to_begin_enabled(string $value): self
    {
        $this->data['meeting-require-host-to-begin-enabled'] = $value;
        return $this;
    }

    public function meeting_allow_changes_from_hosts_enabled(string $value): self
    {
        $this->data['meeting-allow-changes-from-hosts-enabled'] = $value;
        return $this;
    }

    public function meeting_hide_attendee_list_enabled(string $value): self
    {
        $this->data['meeting-hide-attendee-list-enabled'] = $value;
        return $this;
    }

    public function meeting_lock_enabled(string $value): self
    {
        $this->data['meeting-lock-enabled'] = $value;
        return $this;
    }

    public function meeting_lock_allowed(string $value): self
    {
        $this->data['meeting-lock-allowed'] = $value;
        return $this;
    }

    public function meeting_room_enabled(string $value): self
    {
        $this->data['meeting-room-enabled'] = $value;
        return $this;
    }

    public function meeting_dial_in_number_blob(string $value): self
    {
        $this->data['meeting-dial-in-number-blob'] = $value;
        return $this;
    }

    public function meeting_passcode(string $value): self
    {
        $this->data['meeting-passcode'] = $value;
        return $this;
    }

    public function meeting_previous_presenter_attendee_id(string $value): self
    {
        $this->data['meeting-previous-presenter-attendee-id'] = $value;
        return $this;
    }

    public function meeting_presenter_attendee_id(string $value): self
    {
        $this->data['meeting-presenter-attendee-id'] = $value;
        return $this;
    }

    public function meeting_video_layout(int $value): self
    {
        $this->data['meeting-video-layout '] = $value;
        return $this;
    }

    public function last_modified_datetime(string $value): self
    {
        $this->data['last-modified-datetime'] = $value;
        return $this;
    }

    public function meeting_instance_actual_start_datetime(string $value): self
    {
        $this->data['meeting-instance-actual-start-datetime'] = $value;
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

class CreateAMeetingConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function current_timestamp(string $value): self
    {
        $this->data['current_timestamp'] = $value;
        return $this;
    }

    public function meeting_calendar_invite_id(string $value): self
    {
        $this->data['meeting-calendar-invite-id'] = $value;
        return $this;
    }

    public function meeting_ordinal_sequence(int $value): self
    {
        $this->data['meeting-ordinal-sequence'] = $value;
        return $this;
    }

    public function core_server(string $value): self
    {
        $this->data['core-server'] = $value;
        return $this;
    }

    public function chat_session_id(string $value): self
    {
        $this->data['chat-session-id'] = $value;
        return $this;
    }

    public function meeting_registration_id(string $value): self
    {
        $this->data['meeting-registration-id'] = $value;
        return $this;
    }

    public function meeting_instance_id(string $value): self
    {
        $this->data['meeting-instance-id'] = $value;
        return $this;
    }

    public function meeting_name(string $value): self
    {
        $this->data['meeting-name'] = $value;
        return $this;
    }

    public function meeting_type(string $value): self
    {
        $this->data['meeting-type'] = $value;
        return $this;
    }

    public function limits_max_participants(int $value): self
    {
        $this->data['limits-max-participants'] = $value;
        return $this;
    }

    public function meeting_status(string $value): self
    {
        $this->data['meeting-status'] = $value;
        return $this;
    }

    public function meeting_schedule_start_datetime(string $value): self
    {
        $this->data['meeting-schedule-start-datetime'] = $value;
        return $this;
    }

    public function timezone(string $value): self
    {
        $this->data['timezone'] = $value;
        return $this;
    }

    public function meeting_schedule_duration_minutes(int $value): self
    {
        $this->data['meeting-schedule-duration-minutes'] = $value;
        return $this;
    }

    public function meeting_schedule_recurrence_rule(string $value): self
    {
        $this->data['meeting-schedule-recurrence-rule'] = $value;
        return $this;
    }

    public function meeting_video_allowed_from(string $value): self
    {
        $this->data['meeting-video-allowed-from'] = $value;
        return $this;
    }

    public function meeting_audio_allowed_from(string $value): self
    {
        $this->data['meeting-audio-allowed-from'] = $value;
        return $this;
    }

    public function meeting_chat_enabled(string $value): self
    {
        $this->data['meeting-chat-enabled'] = $value;
        return $this;
    }

    public function meeting_chat_history_enabled(string $value): self
    {
        $this->data['meeting-chat-history-enabled'] = $value;
        return $this;
    }

    public function meeting_question_answer_enabled(string $value): self
    {
        $this->data['meeting-question-answer-enabled'] = $value;
        return $this;
    }

    public function meeting_recording_enabled(string $value): self
    {
        $this->data['meeting-recording-enabled'] = $value;
        return $this;
    }

    public function meeting_join_require_invite_enabled(string $value): self
    {
        $this->data['meeting-join-require-invite-enabled'] = $value;
        return $this;
    }

    public function meeting_join_require_passcode_enabled(string $value): self
    {
        $this->data['meeting-join-require-passcode-enabled'] = $value;
        return $this;
    }

    public function meeting_require_host_to_begin_enabled(string $value): self
    {
        $this->data['meeting-require-host-to-begin-enabled'] = $value;
        return $this;
    }

    public function meeting_allow_changes_from_hosts_enabled(string $value): self
    {
        $this->data['meeting-allow-changes-from-hosts-enabled'] = $value;
        return $this;
    }

    public function meeting_hide_attendee_list_enabled(string $value): self
    {
        $this->data['meeting-hide-attendee-list-enabled'] = $value;
        return $this;
    }

    public function meeting_lock_enabled(string $value): self
    {
        $this->data['meeting-lock-enabled'] = $value;
        return $this;
    }

    public function meeting_lock_allowed(string $value): self
    {
        $this->data['meeting-lock-allowed'] = $value;
        return $this;
    }

    public function meeting_room_enabled(string $value): self
    {
        $this->data['meeting-room-enabled'] = $value;
        return $this;
    }

    public function meeting_dial_in_number_blob(string $value): self
    {
        $this->data['meeting-dial-in-number-blob'] = $value;
        return $this;
    }

    public function meeting_passcode(string $value): self
    {
        $this->data['meeting-passcode'] = $value;
        return $this;
    }

    public function meeting_previous_presenter_attendee_id(string $value): self
    {
        $this->data['meeting-previous-presenter-attendee-id'] = $value;
        return $this;
    }

    public function meeting_presenter_attendee_id(string $value): self
    {
        $this->data['meeting-presenter-attendee-id'] = $value;
        return $this;
    }

    public function meeting_video_layout(string $value): self
    {
        $this->data['meeting-video-layout '] = $value;
        return $this;
    }

    public function last_modified_datetime(string $value): self
    {
        $this->data['last-modified-datetime'] = $value;
        return $this;
    }

    public function meeting_instance_actual_start_datetime(string $value): self
    {
        $this->data['meeting-instance-actual-start-datetime'] = $value;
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

class RegisterMeetingConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function name(string $value): self
    {
        $this->data['name'] = $value;
        return $this;
    }

    public function email(string $value): self
    {
        $this->data['email'] = $value;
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

class UpdateAMeetingConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function id(int $value): self
    {
        $this->data['id'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function user(string $value): self
    {
        $this->data['user'] = $value;
        return $this;
    }

    public function description(string $value): self
    {
        $this->data['description'] = $value;
        return $this;
    }

    public function meeting_name(string $value): self
    {
        $this->data['meeting-name'] = $value;
        return $this;
    }

    public function meeting_type(string $value): self
    {
        $this->data['meeting-type'] = $value;
        return $this;
    }

    public function limits_max_participants(int $value): self
    {
        $this->data['limits-max-participants'] = $value;
        return $this;
    }

    public function meeting_status(string $value): self
    {
        $this->data['meeting-status'] = $value;
        return $this;
    }

    public function meeting_schedule_start_datetime(string $value): self
    {
        $this->data['meeting-schedule-start-datetime'] = $value;
        return $this;
    }

    public function timezone(string $value): self
    {
        $this->data['timezone'] = $value;
        return $this;
    }

    public function meeting_schedule_duration_minutes(int $value): self
    {
        $this->data['meeting-schedule-duration-minutes'] = $value;
        return $this;
    }

    public function meeting_schedule_recurrence_rule(string $value): self
    {
        $this->data['meeting-schedule-recurrence-rule'] = $value;
        return $this;
    }

    public function meeting_video_allowed_from(string $value): self
    {
        $this->data['meeting-video-allowed-from'] = $value;
        return $this;
    }

    public function meeting_audio_allowed_from(string $value): self
    {
        $this->data['meeting-audio-allowed-from'] = $value;
        return $this;
    }

    public function meeting_chat_enabled(string $value): self
    {
        $this->data['meeting-chat-enabled'] = $value;
        return $this;
    }

    public function meeting_chat_history_enabled(string $value): self
    {
        $this->data['meeting-chat-history-enabled'] = $value;
        return $this;
    }

    public function meeting_question_answer_enabled(string $value): self
    {
        $this->data['meeting-question-answer-enabled'] = $value;
        return $this;
    }

    public function meeting_recording_enabled(string $value): self
    {
        $this->data['meeting-recording-enabled'] = $value;
        return $this;
    }

    public function meeting_join_require_invite_enabled(string $value): self
    {
        $this->data['meeting-join-require-invite-enabled'] = $value;
        return $this;
    }

    public function meeting_join_require_passcode_enabled(string $value): self
    {
        $this->data['meeting-join-require-passcode-enabled'] = $value;
        return $this;
    }

    public function meeting_require_host_to_begin_enabled(string $value): self
    {
        $this->data['meeting-require-host-to-begin-enabled'] = $value;
        return $this;
    }

    public function meeting_allow_changes_from_hosts_enabled(string $value): self
    {
        $this->data['meeting-allow-changes-from-hosts-enabled'] = $value;
        return $this;
    }

    public function meeting_hide_attendee_list_enabled(string $value): self
    {
        $this->data['meeting-hide-attendee-list-enabled'] = $value;
        return $this;
    }

    public function meeting_lock_enabled(string $value): self
    {
        $this->data['meeting-lock-enabled'] = $value;
        return $this;
    }

    public function meeting_lock_allowed(string $value): self
    {
        $this->data['meeting-lock-allowed'] = $value;
        return $this;
    }

    public function meeting_room_enabled(string $value): self
    {
        $this->data['meeting-room-enabled'] = $value;
        return $this;
    }

    public function meeting_passcode(string $value): self
    {
        $this->data['meeting-passcode'] = $value;
        return $this;
    }

    public function meeting_previous_presenter_attendee_id(string $value): self
    {
        $this->data['meeting-previous-presenter-attendee-id'] = $value;
        return $this;
    }

    public function meeting_presenter_attendee_id(string $value): self
    {
        $this->data['meeting-presenter-attendee-id'] = $value;
        return $this;
    }

    public function meeting_video_layout(string $value): self
    {
        $this->data['meeting-video-layout '] = $value;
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

class DeleteAMeetingConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function meeting_instance_schedule_start_datetime(string $value): self
    {
        $this->data['meeting-instance-schedule-start-datetime'] = $value;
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
