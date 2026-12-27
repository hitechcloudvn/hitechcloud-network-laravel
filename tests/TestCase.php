<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Network\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Network\Facades\Network;
use HiTechCloud\Laravel\Network\NetworkServiceProvider;
use HiTechCloud\Network\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Network\NetworkClient::class);
        Network::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, NetworkServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudNetwork' => Network::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-network.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-network.key', 'test_key');
    }
}
