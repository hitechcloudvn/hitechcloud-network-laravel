<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Network\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Network\NetworkClient.
 *
 * @property-read \HiTechCloud\Network\Resources\ServicesResource $services
 * @property-read \HiTechCloud\Network\Resources\NetworkServicesResource $networkServices
 * @property-read \HiTechCloud\Network\Resources\IpprovisioningSingleResource $ipprovisioningSingle
 * @property-read \HiTechCloud\Network\Resources\HiTechCloudIpamResource $hiTechCloudIpam
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Network\NetworkClient
 */
final class Network extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-network';
    }

    /** The underlying client, for resource access: Network::client()->services->... */
    public static function client(): \HiTechCloud\Network\NetworkClient
    {
        /** @var \HiTechCloud\Network\NetworkClient */
        return static::getFacadeRoot();
    }
}
