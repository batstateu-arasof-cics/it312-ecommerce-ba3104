<?php

namespace App\Modules\Shipping\Services;

use App\Contracts\ShippingServiceInterface;
use App\Modules\Shipping\Models\Shipment;
use App\Modules\Shipping\Models\ShippingRate;
use App\Modules\Users\Models\Address;

class ShippingService implements ShippingServiceInterface
{
    public const DEFAULT_FEE = 150.00;

    public function getShippingFee(?Address $address): float
    {
        if (! $address) {
            return self::DEFAULT_FEE;
        }

        if (filled($address->province)) {
            $provinceRate = ShippingRate::query()
                ->whereNotNull('province')
                ->whereRaw('LOWER(province) = ?', [mb_strtolower(trim($address->province))])
                ->orderByDesc('id')->value('fee');

            if ($provinceRate !== null) {
                return (float) $provinceRate;
            }
        }

        if (filled($address->region)) {
            $regionRate = ShippingRate::query()
                ->whereNull('province')
                ->whereNotNull('region')
                ->whereRaw('LOWER(region) = ?', [mb_strtolower(trim($address->region))])
                ->orderByDesc('id')->value('fee');

            if ($regionRate !== null) {
                return (float) $regionRate;
            }
        }

        return self::DEFAULT_FEE;
    }

    public function getTracking(int $orderId): ?Shipment
    {
        return Shipment::where('order_id', $orderId)->first();
    }
}
