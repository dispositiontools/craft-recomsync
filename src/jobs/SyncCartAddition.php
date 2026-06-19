<?php

namespace dispositiontools\recomsync\jobs;

use Craft;
use craft\queue\BaseJob;
use dispositiontools\recomsync\RecomSync as RecomSync;
/**
 * Sync Cart Addition queue job
 */
 /*
                [
                    // optional parameters:
                    'timestamp' => <string / number>,
                    'cascadeCreate' => <boolean>,
                    'amount' => <number>,
                    'price' => <number>,
                    'recommId' => <string>
                ]
                 */
class SyncCartAddition extends BaseJob
{

    public ?int $userId = null;
    public ?string $itemUid = null;
    public array $itemData = [];


    function execute($queue): void
    {

         RecomSync::$plugin->syncPurchases->syncCartAddition( $this->userId, $this->itemUid, $this->itemData );
        
    }

    protected function defaultDescription(): ?string
    {
        return "Queue cart addition #{$this->itemUid} for user #{$this->userId} for syncing with Recombee";
    }
}
