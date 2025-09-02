<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Answer Rules Endpoints v44.4
 */
class AnswerRules
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Answerrules for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadAnswerrulesForAUserConfig Fluent configuration object
     */
    public function readAnswerrulesForAUser(string $domain, string $user): ReadAnswerrulesForAUserConfig
    {
        return new ReadAnswerrulesForAUserConfig($this->client, '/domains/{domain}/users/{user}/answerrules', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Add a Answerrule for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return AddAAnswerruleForAUserConfig Fluent configuration object
     */
    public function addAAnswerruleForAUser(string $domain, string $user): AddAAnswerruleForAUserConfig
    {
        return new AddAAnswerruleForAUserConfig($this->client, '/domains/{domain}/users/{user}/answerrules', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Read Answerrules for my  User
     *
     * @return ReadAnswerrulesForMyUserConfig Fluent configuration object
     */
    public function readAnswerrulesForMyUser(): ReadAnswerrulesForMyUserConfig
    {
        return new ReadAnswerrulesForMyUserConfig($this->client, '/domains/~/users/~/answerrules', 'get', []);
    }

    /**
     * Read Specifc Timeframe Answerrule for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $timeframe Timeframe
     * @return ReadSpecifcTimeframeAnswerruleForUserConfig Fluent configuration object
     */
    public function readSpecifcTimeframeAnswerruleForUser(string $domain, string $user, string $timeframe): ReadSpecifcTimeframeAnswerruleForUserConfig
    {
        return new ReadSpecifcTimeframeAnswerruleForUserConfig($this->client, '/domains/{domain}/users/{user}/answerrules/{timeframe}', 'get', ['domain' => $domain, 'user' => $user, 'timeframe' => $timeframe]);
    }

    /**
     * Delete a Answerrule for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $timeframe Timeframe
     * @return DeleteAAnswerruleForAUserConfig Fluent configuration object
     */
    public function deleteAAnswerruleForAUser(string $domain, string $user, string $timeframe): DeleteAAnswerruleForAUserConfig
    {
        return new DeleteAAnswerruleForAUserConfig($this->client, '/domains/{domain}/users/{user}/answerrules/{timeframe}', 'delete', ['domain' => $domain, 'user' => $user, 'timeframe' => $timeframe]);
    }

    /**
     * Update a Answerrule for a User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $timeframe Timeframe
     * @return UpdateAAnswerruleForAUserConfig Fluent configuration object
     */
    public function updateAAnswerruleForAUser(string $domain, string $user, string $timeframe): UpdateAAnswerruleForAUserConfig
    {
        return new UpdateAAnswerruleForAUserConfig($this->client, '/domains/{domain}/users/{user}/answerrules/{timeframe}', 'put', ['domain' => $domain, 'user' => $user, 'timeframe' => $timeframe]);
    }

    /**
     * Reorder Answerrules for my User
     *
     * To reorder the answerrules, give an array of time frames used in the user's current answerrules in the order desired. Please be sure to include all time frames and no extraneous ones. Be sure to include "Default" when necessary which is named "*".
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReorderAnswerrulesForMyUserConfig Fluent configuration object
     */
    public function reorderAnswerrulesForMyUser(string $domain, string $user): ReorderAnswerrulesForMyUserConfig
    {
        return new ReorderAnswerrulesForMyUserConfig($this->client, '/domains/{domain}/users/{user}/answerrules/reorder', 'put', ['domain' => $domain, 'user' => $user]);
    }
}

class AddAAnswerruleForAUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function time_frame(string $value): self
    {
        $this->data['time-frame'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function is_active(bool $value): self
    {
        $this->data['is-active'] = $value;
        return $this;
    }

    public function order(int $value): self
    {
        $this->data['order'] = $value;
        return $this;
    }

    public function simultaneous_ring(array $value): self
    {
        $this->data['simultaneous-ring'] = $value;
        return $this;
    }

    public function do_not_disturb(array $value): self
    {
        $this->data['do-not-disturb'] = $value;
        return $this;
    }

    public function forward_always(string $value): self
    {
        $this->data['forward-always'] = $value;
        return $this;
    }

    public function forward_on_active(string $value): self
    {
        $this->data['forward-on-active'] = $value;
        return $this;
    }

    public function forward_on_busy(string $value): self
    {
        $this->data['forward-on-busy'] = $value;
        return $this;
    }

    public function forward_no_answer(string $value): self
    {
        $this->data['forward-no-answer'] = $value;
        return $this;
    }

    public function forward_when_unregistered(string $value): self
    {
        $this->data['forward-when-unregistered'] = $value;
        return $this;
    }

    public function forward_on_dnd(string $value): self
    {
        $this->data['forward-on-dnd'] = $value;
        return $this;
    }

    public function forward_on_spam_call(string $value): self
    {
        $this->data['forward-on-spam-call'] = $value;
        return $this;
    }

    public function call_screening(array $value): self
    {
        $this->data['call-screening'] = $value;
        return $this;
    }

    public function phone_numbers_to_allow(string $value): self
    {
        $this->data['phone-numbers-to-allow'] = $value;
        return $this;
    }

    public function new_position(string $value): self
    {
        $this->data['new-position'] = $value;
        return $this;
    }

    public function phone_numbers_to_reject(string $value): self
    {
        $this->data['phone-numbers-to-reject'] = $value;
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

class UpdateAAnswerruleForAUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function is_active(bool $value): self
    {
        $this->data['is-active'] = $value;
        return $this;
    }

    public function order(int $value): self
    {
        $this->data['order'] = $value;
        return $this;
    }

    public function simultaneous_ring(array $value): self
    {
        $this->data['simultaneous-ring'] = $value;
        return $this;
    }

    public function do_not_disturb(array $value): self
    {
        $this->data['do-not-disturb'] = $value;
        return $this;
    }

    public function forward_always(string $value): self
    {
        $this->data['forward-always'] = $value;
        return $this;
    }

    public function forward_on_active(string $value): self
    {
        $this->data['forward-on-active'] = $value;
        return $this;
    }

    public function forward_on_busy(string $value): self
    {
        $this->data['forward-on-busy'] = $value;
        return $this;
    }

    public function forward_no_answer(string $value): self
    {
        $this->data['forward-no-answer'] = $value;
        return $this;
    }

    public function forward_when_unregistered(string $value): self
    {
        $this->data['forward-when-unregistered'] = $value;
        return $this;
    }

    public function forward_on_dnd(string $value): self
    {
        $this->data['forward-on-dnd'] = $value;
        return $this;
    }

    public function forward_on_spam_call(string $value): self
    {
        $this->data['forward-on-spam-call'] = $value;
        return $this;
    }

    public function call_screening(array $value): self
    {
        $this->data['call-screening'] = $value;
        return $this;
    }

    public function phone_numbers_to_allow(string $value): self
    {
        $this->data['phone-numbers-to-allow'] = $value;
        return $this;
    }

    public function new_position(string $value): self
    {
        $this->data['new-position'] = $value;
        return $this;
    }

    public function phone_numbers_to_reject(string $value): self
    {
        $this->data['phone-numbers-to-reject'] = $value;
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
