<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * CDR Endpoints v44.4
 */
class CDR
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read CDRs
     *
     * @return ReadCdrsConfig Fluent configuration object
     */
    public function readCdrs(): ReadCdrsConfig
    {
        return new ReadCdrsConfig($this->client, '/cdrs', 'get', []);
    }

    /**
     * Read CDRs for Domain
     *
     * @param string $domain Domain
     * @return ReadCdrsForDomainConfig Fluent configuration object
     */
    public function readCdrsForDomain(string $domain): ReadCdrsForDomainConfig
    {
        return new ReadCdrsForDomainConfig($this->client, '/domains/{domain}/cdrs', 'get', ['domain' => $domain]);
    }

    /**
     *  Read CDRs for Specific User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadCdrsForSpecificUserConfig Fluent configuration object
     */
    public function readCdrsForSpecificUser(string $domain, string $user): ReadCdrsForSpecificUserConfig
    {
        return new ReadCdrsForSpecificUserConfig($this->client, '/domains/{domain}/users/{user}/cdrs', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Search CDRs for Domain
     *
     * @param string $domain Domain
     * @return SearchCdrsForDomainConfig Fluent configuration object
     */
    public function searchCdrsForDomain(string $domain): SearchCdrsForDomainConfig
    {
        return new SearchCdrsForDomainConfig($this->client, '/domains/{domain}/cdrs', 'get', ['domain' => $domain]);
    }

    /**
     * Read CDRs for Site in Domain
     *
     * @param string $domain Domain
     * @return ReadCdrsForSiteInDomainConfig Fluent configuration object
     */
    public function readCdrsForSiteInDomain(string $domain): ReadCdrsForSiteInDomainConfig
    {
        return new ReadCdrsForSiteInDomainConfig($this->client, '/domains/{domain}/cdrs', 'get', ['domain' => $domain]);
    }

    /**
     * Count CDRs and SUM minutes
     *
     * @return CountCdrsAndSumMinutesConfig Fluent configuration object
     */
    public function countCdrsAndSumMinutes(): CountCdrsAndSumMinutesConfig
    {
        return new CountCdrsAndSumMinutesConfig($this->client, '/cdrs/count', 'get', []);
    }

    /**
     * Count CDRs and SUM minutes for Domain
     *
     * @param string $domain Domain
     * @return CountCdrsAndSumMinutesForDomainConfig Fluent configuration object
     */
    public function countCdrsAndSumMinutesForDomain(string $domain): CountCdrsAndSumMinutesForDomainConfig
    {
        return new CountCdrsAndSumMinutesForDomainConfig($this->client, '/domains/{domain}/cdrs/count', 'get', ['domain' => $domain]);
    }

    /**
     * Count CDRs and SUM minutes for Specifc User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CountCdrsAndSumMinutesForSpecifcUserConfig Fluent configuration object
     */
    public function countCdrsAndSumMinutesForSpecifcUser(string $domain, string $user): CountCdrsAndSumMinutesForSpecifcUserConfig
    {
        return new CountCdrsAndSumMinutesForSpecifcUserConfig($this->client, '/domains/{domain}/users/{user}/cdrs/count', 'get', ['domain' => $domain, 'user' => $user]);
    }
}
