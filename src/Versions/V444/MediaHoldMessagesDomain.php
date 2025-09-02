<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * Media/Hold Messages/Domain Endpoints v44.4
 */
class MediaHoldMessagesDomain
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Hold Messages for Domain
     *
     * @param string $domain Domain
     * @return ReadHoldMessagesForDomainConfig Fluent configuration object
     */
    public function readHoldMessagesForDomain(string $domain): ReadHoldMessagesForDomainConfig
    {
        return new ReadHoldMessagesForDomainConfig($this->client, '/domains/{domain}/msg', 'get', ['domain' => $domain]);
    }

    /**
     * Create a new Hold Messge for Domain from Upload (Multipart/Mixed Post)
     *
     * @param string $domain Domain
     * @return CreateANewHoldMessgeForDomainFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function createANewHoldMessgeForDomainFromUploadMultipartmixedPost(string $domain): CreateANewHoldMessgeForDomainFromUploadMultipartmixedPostConfig
    {
        return new CreateANewHoldMessgeForDomainFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/msg', 'post', ['domain' => $domain]);
    }

    /**
     * Update Hold Messge for Domain from Upload (Multipart/Mixed Post)
     *
     * @param string $domain Domain
     * @param string $index Index
     * @return UpdateHoldMessgeForDomainFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function updateHoldMessgeForDomainFromUploadMultipartmixedPost(string $domain, string $index): UpdateHoldMessgeForDomainFromUploadMultipartmixedPostConfig
    {
        return new UpdateHoldMessgeForDomainFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/msg/{index}', 'put', ['domain' => $domain, 'index' => $index]);
    }

    /**
     * Delete Hold Messge for Domain
     *
     * @param string $domain Domain
     * @param string $index Index
     * @return DeleteHoldMessgeForDomainConfig Fluent configuration object
     */
    public function deleteHoldMessgeForDomain(string $domain, string $index): DeleteHoldMessgeForDomainConfig
    {
        return new DeleteHoldMessgeForDomainConfig($this->client, '/domains/{domain}/msg/{index}', 'delete', ['domain' => $domain, 'index' => $index]);
    }
}
