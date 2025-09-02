<?php

namespace NetSapiens\Versions\V444;

use NetSapiens\NetSapiensV2;
use NetSapiens\Response;

/**
 * Backup & Restore Endpoints v44.4
 */
class BackupRestore
{
    private NetSapiensV2 $client;

    public function __construct(NetSapiensV2 $client)
    {
        $this->client = $client;
    }

    /**
     * Manually Backup a Domain
     *
     * @param string $domain Domain
     * @return ManuallyBackupADomainConfig Fluent configuration object
     */
    public function manuallyBackupADomain(string $domain): ManuallyBackupADomainConfig
    {
        return new ManuallyBackupADomainConfig($this->client, '/domains/{domain}/backup', 'post', ['domain' => $domain]);
    }

    /**
     * Request a Full System backup
     *
     * @return RequestAFullSystemBackupConfig Fluent configuration object
     */
    public function requestAFullSystemBackup(): RequestAFullSystemBackupConfig
    {
        return new RequestAFullSystemBackupConfig($this->client, '/backup', 'post', []);
    }

    /**
     * Read Available Restore Points
     *
     * @return ReadAvailableRestorePointsConfig Fluent configuration object
     */
    public function readAvailableRestorePoints(): ReadAvailableRestorePointsConfig
    {
        return new ReadAvailableRestorePointsConfig($this->client, '/restore', 'get', []);
    }

    /**
     * Restore a Specifc Domain Backup
     *
     * @return RestoreASpecifcDomainBackupConfig Fluent configuration object
     */
    public function restoreASpecifcDomainBackup(): RestoreASpecifcDomainBackupConfig
    {
        return new RestoreASpecifcDomainBackupConfig($this->client, '/restore', 'put', []);
    }
}

class RestoreASpecifcDomainBackupConfig
{
    public function __construct(private NetSapiensV2 $client, private string $path, private string $httpMethod, private array $pathParams, private array $data = [])
    {
    }

    public function hostname(string $value): self
    {
        $this->data['hostname'] = $value;
        return $this;
    }

    public function domain(string $value): self
    {
        $this->data['domain'] = $value;
        return $this;
    }

    public function type(string $value): self
    {
        $this->data['type'] = $value;
        return $this;
    }

    public function index(string $value): self
    {
        $this->data['index'] = $value;
        return $this;
    }

    public function confirmation_value(string $value): self
    {
        $this->data['confirmation-value'] = $value;
        return $this;
    }

    public function geo(string $value): self
    {
        $this->data['geo'] = $value;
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
