<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Network for Laravel: IP lists and reverse DNS inside your Laravel network inventory"></p>

# HiTechCloud Network for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Network. It registers the PHP client `hitechcloud/network-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus a my.hitechcloud.vn token.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-network-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-network-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: Assigned IPs; Reverse DNS; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-network-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-network-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/network-laravel)](https://packagist.org/packages/hitechcloud/network-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/network-sdk`](https://github.com/hitechcloudvn/hitechcloud-network-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/network-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/network-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-network-config
```

The service provider and the `HiTechCloudNetwork` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Set `HITECHCLOUD_API_URL=ote` to use the OTE sandbox: reads return your real data, writes are simulated.

Other keys in `config/hitechcloud-network.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Network\NetworkClient;
use HiTechCloud\Laravel\Network\Facades\Network;

$result = Network::client()->services->service();

// or inject the client
public function show(NetworkClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\Network\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `services` | 9 | List services; Service details; List service methods; Cancel Service |
| `networkServices` | 3 | IP Addresses; Reverse DNS; Update rDNS |
| `ipprovisioningSingle` | 1 | Assigned IPs |
| `hiTechCloudIpam` | 4 | Service IP addresses; Service subnets; Read reverse DNS; Set reverse DNS |

Each group is a property of the client, for example `Network::client()->services`. `php artisan hitechcloud:network:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-network-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:network:ping        # check configuration and connectivity
php artisan hitechcloud:network:endpoints   # list the 17 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Network\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
