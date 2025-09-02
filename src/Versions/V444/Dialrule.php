<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Dialrule Endpoints v44.4
 */
class Dialrule
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Dialrules in a Dialplan
     *
     * @param string $domain Domain
     * @param string $dialplan Dialplan
     * @return ReadDialrulesInADialplanConfig Fluent configuration object
     */
    public function readDialrulesInADialplan(string $domain, string $dialplan): ReadDialrulesInADialplanConfig
    {
        return new ReadDialrulesInADialplanConfig($this->client, '/domains/{domain}/dialplans/{dialplan}/dialrules', 'get', ['domain' => $domain, 'dialplan' => $dialplan]);
    }

    /**
     * Add a new dial rule into a dial plan
     *
     * @param string $domain Domain
     * @param string $dialplan Dialplan
     * @return AddANewDialRuleIntoADialPlanConfig Fluent configuration object
     */
    public function addANewDialRuleIntoADialPlan(string $domain, string $dialplan): AddANewDialRuleIntoADialPlanConfig
    {
        return new AddANewDialRuleIntoADialPlanConfig($this->client, '/domains/{domain}/dialplans/{dialplan}/dialrules', 'post', ['domain' => $domain, 'dialplan' => $dialplan]);
    }

    /**
     * Read Specific Dialrule in a Dialplan
     *
     * @param string $domain Domain
     * @param string $dialplan Dialplan
     * @param string $dialrule Dialrule
     * @return ReadSpecificDialruleInADialplanConfig Fluent configuration object
     */
    public function readSpecificDialruleInADialplan(string $domain, string $dialplan, string $dialrule): ReadSpecificDialruleInADialplanConfig
    {
        return new ReadSpecificDialruleInADialplanConfig($this->client, '/domains/{domain}/dialplans/{dialplan}/dialrules/{dialrule}', 'get', ['domain' => $domain, 'dialplan' => $dialplan, 'dialrule' => $dialrule]);
    }

    /**
     * Update a dial rule by ID in a dial plan
     *
     * @param string $domain Domain
     * @param string $dialplan Dialplan
     * @param string $dialrule Dialrule
     * @return UpdateADialRuleByIdInADialPlanConfig Fluent configuration object
     */
    public function updateADialRuleByIdInADialPlan(string $domain, string $dialplan, string $dialrule): UpdateADialRuleByIdInADialPlanConfig
    {
        return new UpdateADialRuleByIdInADialPlanConfig($this->client, '/domains/{domain}/dialplans/{dialplan}/dialrules/{dialrule}', 'put', ['domain' => $domain, 'dialplan' => $dialplan, 'dialrule' => $dialrule]);
    }

    /**
     * Delete a dial rule by ID in a dial plan
     *
     * @param string $domain Domain
     * @param string $dialplan Dialplan
     * @param string $dialrule Dialrule
     * @return DeleteADialRuleByIdInADialPlanConfig Fluent configuration object
     */
    public function deleteADialRuleByIdInADialPlan(string $domain, string $dialplan, string $dialrule): DeleteADialRuleByIdInADialPlanConfig
    {
        return new DeleteADialRuleByIdInADialPlanConfig($this->client, '/domains/{domain}/dialplans/{dialplan}/dialrules/{dialrule}', 'delete', ['domain' => $domain, 'dialplan' => $dialplan, 'dialrule' => $dialrule]);
    }
}

class AddANewDialRuleIntoADialPlanConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function synchronous(string $value): self
    {
        $this->data['synchronous'] = $value;
        return $this;
    }

    public function dail_rule_matching_to_uri(string $value): self
    {
        $this->data['dail-rule-matching-to-uri'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dail_rule_matching_from_uri(string $value): self
    {
        $this->data['dail-rule-matching-from-uri'] = $value;
        return $this;
    }

    public function dial_rule_matching_day_of_week(string $value): self
    {
        $this->data['dial-rule-matching-day-of-week'] = $value;
        return $this;
    }

    public function dial_rule_matching_start_date(string $value): self
    {
        $this->data['dial-rule-matching-start-date'] = $value;
        return $this;
    }

    public function dial_rule_matching_end_date(string $value): self
    {
        $this->data['dial-rule-matching-end-date'] = $value;
        return $this;
    }

    public function dial_rule_matching_start_time(string $value): self
    {
        $this->data['dial-rule-matching-start-time'] = $value;
        return $this;
    }

    public function dial_rule_matching_end_time(string $value): self
    {
        $this->data['dial-rule-matching-end-time'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_scheme(string $value): self
    {
        $this->data['dial-rule-translation-destination-scheme'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_scheme(string $value): self
    {
        $this->data['dial-rule-translation-source-scheme'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_user(string $value): self
    {
        $this->data['dial-rule-translation-source-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_host(string $value): self
    {
        $this->data['dial-rule-translation-source-host'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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

class UpdateADialRuleByIdInADialPlanConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function dail_rule_matching_to_uri(string $value): self
    {
        $this->data['dail-rule-matching-to-uri'] = $value;
        return $this;
    }

    public function dialrule(string $value): self
    {
        $this->data['dialrule'] = $value;
        return $this;
    }

    public function enabled(string $value): self
    {
        $this->data['enabled'] = $value;
        return $this;
    }

    public function dail_rule_matching_from_uri(string $value): self
    {
        $this->data['dail-rule-matching-from-uri'] = $value;
        return $this;
    }

    public function dial_rule_matching_day_of_week(string $value): self
    {
        $this->data['dial-rule-matching-day-of-week'] = $value;
        return $this;
    }

    public function dial_rule_matching_start_date(string $value): self
    {
        $this->data['dial-rule-matching-start-date'] = $value;
        return $this;
    }

    public function dial_rule_matching_end_date(string $value): self
    {
        $this->data['dial-rule-matching-end-date'] = $value;
        return $this;
    }

    public function dial_rule_matching_start_time(string $value): self
    {
        $this->data['dial-rule-matching-start-time'] = $value;
        return $this;
    }

    public function dial_rule_matching_end_time(string $value): self
    {
        $this->data['dial-rule-matching-end-time'] = $value;
        return $this;
    }

    public function dial_rule_application(string $value): self
    {
        $this->data['dial-rule-application'] = $value;
        return $this;
    }

    public function dial_rule_parameter(string $value): self
    {
        $this->data['dial-rule-parameter'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_scheme(string $value): self
    {
        $this->data['dial-rule-translation-destination-scheme'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_user(string $value): self
    {
        $this->data['dial-rule-translation-destination-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_destination_host(string $value): self
    {
        $this->data['dial-rule-translation-destination-host'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_name(string $value): self
    {
        $this->data['dial-rule-translation-source-name'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_scheme(string $value): self
    {
        $this->data['dial-rule-translation-source-scheme'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_user(string $value): self
    {
        $this->data['dial-rule-translation-source-user'] = $value;
        return $this;
    }

    public function dial_rule_translation_source_host(string $value): self
    {
        $this->data['dial-rule-translation-source-host'] = $value;
        return $this;
    }

    public function dial_rule_description(string $value): self
    {
        $this->data['dial-rule-description'] = $value;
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
