<?php

namespace dispositiontools\recomsync\jobs;

use Craft;
use craft\queue\BaseJob;
use dispositiontools\recomsync\RecomSync as RecomSync;

/**
 * Sync Order queue job
 */
class SyncOrder extends BaseJob
{

    public ?int $orderId = null;

    function execute($queue): void
    {
        // ...
        RecomSync::$plugin->syncPurchases->syncOrder( $this->orderId );
    }

    protected function defaultDescription(): ?string
    {
        return "Queue order #{$this->orderId} for syncing with Recombee";
    }
}
