<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Network for Laravel"></p>

# HiTechCloud Network for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

IP lists and reverse DNS inside your Laravel network inventory.

Download: [PowerPoint](hitechcloud-network-laravel-en.pptx) · [PDF](hitechcloud-network-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| The inventory application is filled in by hand | A scheduled job imports addresses, subnets and PTR names |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="Assigned IPs; Reverse DNS; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/network-laravel | This package: provider, facade, config file and commands |
| hitechcloud/network-sdk | PHP client with 17 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-network.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/network-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-network-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:network:ping
php artisan hitechcloud:network:endpoints
```

## Limits to plan for

- **No traffic settings.** Load balancer rules, VPN peers and CDN caching are not in this API
- **PTR needs a matching record.** Create the forward record first, or mail servers will still reject the address
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-network-laravel-en.pdf)
