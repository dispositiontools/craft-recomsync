<?php

namespace dispositiontools\recomsync\console\controllers;

use Craft;
use craft\console\Controller;
use yii\console\ExitCode;
use dispositiontools\recomsync\RecomSync as RecomSync;
/**
 * Sync controller
 */
class SyncController extends Controller
{
    public $defaultAction = 'index';

    public function options($actionID): array
    {
        $options = parent::options($actionID);
        switch ($actionID) {
            case 'index':
                // $options[] = '...';
                break;
        }
        return $options;
    }

    /**
     * recomsync/sync command
     */

    // recomsync/sync/send-purchase-to-recombee 
    public function actionSendPurchaseToRecombee($customerId, $productUid): int
    {
        // ...
        RecomSync::$plugin->apiCall->sendPurchaseToRecombee( $customerId, $productUid);
                    
        return ExitCode::OK;
    }


    // recomsync/sync/send-order-to-recombee  
    public function actionSendOrderToRecombee($orderId): int
    {
        // ...
        RecomSync::$plugin->syncPurchases->syncOrder( $orderId );
        
                    
        return ExitCode::OK;
    }

    // recomsync/sync/queue-past-orders 
    public function actionQueuePastOrders($limit=50, $offset=0): int
    {
        // ...
        RecomSync::$plugin->syncPurchases->queueOldOrders($limit, $offset);
                    
        return ExitCode::OK;
    }

     // recomsync/sync/get-recommendation-for-user  
    public function actionGetRecommendationForUser($userId = 1, $limit = 3): int
    {
        // ...

        RecomSync::$plugin->recommender->getRecommendationForUser($userId , $limit );
                    
        return ExitCode::OK;
    }


    
}
