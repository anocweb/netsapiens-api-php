# NetSapiens PHP SDK

A PHP SDK for interacting with NetSapiens API v1 and v2.

## Installation

```bash
composer require anocweb/netsapiens-api-php
```

## Usage

### Configuration Options

The SDK supports both traditional array configuration and OOP-style configuration:

#### Traditional Array Configuration
```php
use NetSapiens\NetSapiensV2;
use NetSapiens\ApiVersion;

$client = new NetSapiensV2([
    'base_url' => 'https://your-netsapiens-server.com/v2',
    'access_token' => 'your-access-token',
    'timeout' => 60,
    'verify' => true
], ApiVersion::V44_4);
```

#### OOP-Style Configuration
```php
use NetSapiens\NetSapiensV2;
use NetSapiens\Config;
use NetSapiens\ApiVersion;

// Method chaining
$config = Config::create()
    ->baseUrl('https://your-netsapiens-server.com/v2')
    ->accessToken('your-access-token')
    ->timeout(60)
    ->verify(true);

$client = new NetSapiensV2($config, ApiVersion::V44_4);

// Or traditional setters
$config = new Config();
$config->setBaseUrl('https://your-netsapiens-server.com/v2');
$config->setAccessToken('your-access-token');
$config->setTimeout(60);
$config->setVerify(true);

$client = new NetSapiensV2($config, ApiVersion::V44_4);
```

### NetSapiens API v2 (Versioned)

```php
// Use specific API version (e.g., v44.4)
use NetSapiens\NetSapiensV2;
use NetSapiens\ApiVersion;

$client = new NetSapiensV2([
    'base_url' => 'https://your-netsapiens-server.com/v2',
    'access_token' => 'your-access-token'
], ApiVersion::V44_4);

// Get domains (organized by endpoint)
$domains = $client->domains->searchDomains();

// Get users in a domain
$users = $client->users->searchUsers('your-domain');

// Create a user
$user = $client->users->createUser('your-domain', [
    'user' => 'john.doe',
    'first_name' => 'John',
    'last_name' => 'Doe'
]);

// Authentication - Individual parameters (with validation)
$token = $client->authentication->getAccessTokenFromUserpass(
    'password',
    'client-id',
    'client-secret', 
    'your-username',
    'your-password'
);

// Authentication - Configuration array
$token = $client->authentication->getAccessTokenFromUserpassWithConfig([
    'grant_type' => 'password',
    'client_id' => 'client-id',
    'client_secret' => 'client-secret',
    'username' => 'your-username',
    'password' => 'your-password'
]);
```

### NetSapiens API v1

```php
use NetSapiens\NetSapiensV1;
use NetSapiens\Config;

// Array configuration
$client = new NetSapiensV1([
    'base_url' => 'https://your-netsapiens-server.com',
    'access_token' => 'your-access-token'
]);

// Or OOP configuration
$config = Config::create()
    ->baseUrl('https://your-netsapiens-server.com')
    ->accessToken('your-access-token');

$client = new NetSapiensV1($config);

// Get queue statistics
$stats = $client->getQueueStats();

// Get CDR agent stats
$cdrStats = $client->getCDRAgentStats();
```

## Configuration

### Environment Variables
You can configure the SDK using environment variables:

```bash
NETSAPIENS_BASE_URL=https://your-netsapiens-server.com
NETSAPIENS_ACCESS_TOKEN=your-access-token
```

### Configuration Options
- `base_url`: NetSapiens server URL
- `access_token`: API access token
- `timeout`: Request timeout in seconds (default: 30)
- `verify`: SSL certificate verification (default: false)

### Dynamic Configuration Updates
```php
// Access and modify configuration after client creation
$config = $client->getConfig();
$config->setTimeout(120);
$config->setVerify(true);
```

## Available Versions

- **v44.4**: `ApiVersion::V44_4`
- **v45.1**: `ApiVersion::V45_1`

```php
// Default version (v44.4)
$client = new NetSapiensV2($config);

// Specific version
$client = new NetSapiensV2($config, ApiVersion::V45_1);
```

## Endpoint Configuration

Each endpoint method supports both individual parameters and configuration arrays:

### Individual Parameters (Recommended)
```php
// Type-safe with validation and IDE support
$response = $client->authentication->getAccessTokenFromUserpass(
    'password',           // grant_type
    'your-client-id',     // client_id  
    'your-client-secret', // client_secret
    'user@domain.com',    // username
    'password123'         // password
);
```

### Fluent Configuration
```php
// Readable method chaining with self-documenting parameters
$response = $client->authentication->getAccessTokenFromUserpass()
    ->grant_type('password')
    ->client_id('your-client-id')
    ->client_secret('your-client-secret')
    ->username('user@domain.com')
    ->password('password123')
    ->request();
```

## Response Handling

All methods return Response objects that support both array and object access:

### Object Property Access
```php
$token = $client->authentication->getAccessTokenFromUserpass(...);

// Object properties
echo $token->status_code;  // HTTP status code
echo $token->bodyData;     // Response body data
echo $token->success;      // Boolean success flag
echo $token->error;        // Error message (if any)

// Methods
if ($token->isSuccess()) {
    $data = $token->getData();
}
```

### Array Access (Backward Compatible)
```php
// Array access - maintains backward compatibility
echo $token['status'];     // HTTP status code
echo $token['data'];       // Response body data
echo $token['success'];    // Boolean success flag
echo $token['error'];      // Error message

// Traditional usage
if ($token['success']) {
    $accessToken = $token['data']['access_token'];
}
```

## Endpoint Organization

Endpoints are organized by functionality:

- **Authentication**: Token management
- **Users**: User CRUD operations
- **Domains**: Domain management
- **PhoneNumbers**: Phone number operations
- **CallQueues**: Call center queue management
- **Voicemail**: Voicemail operations
- **And many more...**

## Requirements

- PHP 8.1 or higher
- Guzzle HTTP client
- Composer for dependency management

## License

GPL-3.0-only