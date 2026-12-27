<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Network\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Network endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/service/{id}/ip', 'networkServices->ip()', ''],
        ['GET', '/service/{id}/rdns', 'networkServices->rdns()', ''],
        ['POST', '/service/{id}/rdns', 'networkServices->uprdns()', ''],
        ['GET', '/service/{id}/ipsingle/info', 'ipprovisioningSingle->info()', ''],
        ['GET', '/service/{id}/htcipam/ips', 'hiTechCloudIpam->ips()', ''],
        ['GET', '/service/{id}/htcipam/subnets', 'hiTechCloudIpam->subnets()', ''],
        ['GET', '/service/{id}/htcipam/rdns', 'hiTechCloudIpam->getrdns()', ''],
        ['POST', '/service/{id}/htcipam/rdns', 'hiTechCloudIpam->setrdns()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:network:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Network API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudNetwork::client()->...');

        return self::SUCCESS;
    }
}
