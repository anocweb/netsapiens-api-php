<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Voicemail Endpoints v44.4
 */
class Voicemail
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Read Voicemail for User by Folder
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $folder Folder
     * @return ReadVoicemailForUserByFolderConfig Fluent configuration object
     */
    public function readVoicemailForUserByFolder(string $domain, string $user, string $folder): ReadVoicemailForUserByFolderConfig
    {
        return new ReadVoicemailForUserByFolderConfig($this->client, '/domains/{domain}/users/{user}/voicemails/{folder}', 'get', ['domain' => $domain, 'user' => $user, 'folder' => $folder]);
    }

    /**
     * Read Specific Voicemail for User
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $folder Folder
     * @param string $filename Filename
     * @return ReadSpecificVoicemailForUserConfig Fluent configuration object
     */
    public function readSpecificVoicemailForUser(string $domain, string $user, string $folder, string $filename): ReadSpecificVoicemailForUserConfig
    {
        return new ReadSpecificVoicemailForUserConfig($this->client, '/domains/{domain}/users/{user}/voicemails/{folder}/{filename}', 'get', ['domain' => $domain, 'user' => $user, 'folder' => $folder, 'filename' => $filename]);
    }

    /**
     * Delete Voicemail
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $folder Folder
     * @param string $filename Filename
     * @return DeleteVoicemailConfig Fluent configuration object
     */
    public function deleteVoicemail(string $domain, string $user, string $folder, string $filename): DeleteVoicemailConfig
    {
        return new DeleteVoicemailConfig($this->client, '/domains/{domain}/users/{user}/voicemails/{folder}/{filename}', 'delete', ['domain' => $domain, 'user' => $user, 'folder' => $folder, 'filename' => $filename]);
    }

    /**
     * Move Voicemail to save folder
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $folder Folder
     * @param string $filename Filename
     * @return MoveVoicemailToSaveFolderConfig Fluent configuration object
     */
    public function moveVoicemailToSaveFolder(string $domain, string $user, string $folder, string $filename): MoveVoicemailToSaveFolderConfig
    {
        return new MoveVoicemailToSaveFolderConfig($this->client, '/domains/{domain}/users/{user}/voicemails/{folder}/{filename}/save', 'patch', ['domain' => $domain, 'user' => $user, 'folder' => $folder, 'filename' => $filename]);
    }

    /**
     * Forward Voicemail to another user
     *
     * @param string $domain Domain
     * @param string $user User
     * @param string $folder Folder
     * @param string $filename Filename
     * @return ForwardVoicemailToAnotherUserConfig Fluent configuration object
     */
    public function forwardVoicemailToAnotherUser(string $domain, string $user, string $folder, string $filename): ForwardVoicemailToAnotherUserConfig
    {
        return new ForwardVoicemailToAnotherUserConfig($this->client, '/domains/{domain}/users/{user}/voicemails/{folder}/{filename}/forward', 'patch', ['domain' => $domain, 'user' => $user, 'folder' => $folder, 'filename' => $filename]);
    }
}

class ForwardVoicemailToAnotherUserConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function voicemail_forward_new_destination(string $value): self
    {
        $this->data['voicemail-forward-new-destination'] = $value;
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
