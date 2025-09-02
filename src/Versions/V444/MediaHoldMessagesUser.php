<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;

/**
 * Media/Hold Messages/User Endpoints v44.4
 */
class MediaHoldMessagesUser
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Hold Messages for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @return ReadHoldMessagesForUserConfig Fluent configuration object
     */
    public function readHoldMessagesForUser(string $domain, string $user): ReadHoldMessagesForUserConfig
    {
        return new ReadHoldMessagesForUserConfig($this->client, '/domains/{domain}/users/{user}/msg', 'get', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Create a new Hold Messge for User from Upload (Multipart/Mixed Post)
     *
     * @param string $domain Domain
     * @param string $user User
     * @return CreateANewHoldMessgeForUserFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function createANewHoldMessgeForUserFromUploadMultipartmixedPost(string $domain, string $user): CreateANewHoldMessgeForUserFromUploadMultipartmixedPostConfig
    {
        return new CreateANewHoldMessgeForUserFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/users/{user}/msg', 'post', ['domain' => $domain, 'user' => $user]);
    }

    /**
     * Update Hold Messge for User from Upload (Multipart/Mixed Post)
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return UpdateHoldMessgeForUserFromUploadMultipartmixedPostConfig Fluent configuration object
     */
    public function updateHoldMessgeForUserFromUploadMultipartmixedPost(string $domain, string $user, string $index): UpdateHoldMessgeForUserFromUploadMultipartmixedPostConfig
    {
        return new UpdateHoldMessgeForUserFromUploadMultipartmixedPostConfig($this->client, '/domains/{domain}/users/{user}/msg/{index}', 'put', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }

    /**
     * Delete Hold Messge for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $index Index
     * @return DeleteHoldMessgeForUserConfig Fluent configuration object
     */
    public function deleteHoldMessgeForUser(string $domain, string $user, string $index): DeleteHoldMessgeForUserConfig
    {
        return new DeleteHoldMessgeForUserConfig($this->client, '/domains/{domain}/users/{user}/msg/{index}', 'delete', ['domain' => $domain, 'user' => $user, 'index' => $index]);
    }
}
