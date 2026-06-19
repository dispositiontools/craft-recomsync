<?php

namespace dispositiontools\recomsync\services;

use Craft;
use yii\base\Component;
use craft\commerce\elements\Order as OrderElement;
use dispositiontools\recomsync\RecomSync as RecomSync;
use dispositiontools\recomsync\jobs\SyncOrder as SyncOrderJob;
use craft\helpers\Queue as QueueHelper;
/**
 * Sync Purchases service
 */
class SyncPurchases extends Component
{
    //  RecomSync::$plugin->syncPurchases->queueOldOrders(  );
    public function queueOldOrders($limit=50, $offset=0){
        // get old orders
        $orders = OrderElement::find()->siteId('*')->isCompleted(1)->offset($offset)->limit($limit)->orderBy("datePaid DESC")->all();
        foreach ($orders as $order) {

            QueueHelper::push( new SyncOrderJob([
                'orderId' => $order->id,
            ]) );
            echo "Queued order #{$order->id} for syncing with Recombee\n";
        }
    }

    //  RecomSync::$plugin->syncPurchases->syncOrder( $orderId );
    public function syncOrder($orderId)
    {
        // get order details
        $order = OrderElement::find()->siteId('*')->id($orderId)->one();
        if (!$order) {
            return;
        }


        // get customer details
        $customer = $order->customer;
        $dateCompleted = $order->dateOrdered;
        $timestamp = $dateCompleted->format("U");
        if (!$customer) {
            return;
        }
        // get product details
        $lineItems = $order->getLineItems();
        $purchases = [];
        foreach ($lineItems as $lineItem) {

            $lineItemSnapshot = $lineItem->snapshot;
            ray($lineItemSnapshot);
            if(! isset($lineItemSnapshot['product']['uid'])){
                continue;
            }

            $productUid = $lineItemSnapshot['product']['uid'];
            $purchase = [
                'productUid' => $productUid,
                'productDetails' =>  [
                    'amount' => $lineItem->qty,
                    'price' =>  $lineItem->total,
                    'timestamp' => $timestamp,
                    'cascadeCreate' => true,
                ]
            ];
            // get recommend id if exists in options
            $options = $lineItemSnapshot['options'];
            if(isset($options['recomm_id'])){
                $purchase['recomm_id'] = $options['recomm_id'];
            }
            $purchases[] = $purchase;
        }
       // ray($purchases);
       // ray($customer->id);
       RecomSync::$plugin->apiCall->sendPurchasesToRecombee($customer->id, $purchases);
        
    }






    //  RecomSync::$plugin->syncPurchases->syncCartAddition( $orderId );
    public function syncCartAddition($userId, $productUid, $itemDetails)
    {

       RecomSync::$plugin->apiCall->sendCartAdditionToRecombee( $userId, $productUid, $itemDetails);
        
    }




}
