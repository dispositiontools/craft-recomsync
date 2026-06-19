<?php

namespace dispositiontools\recomsync;

use Craft;
use craft\base\Model;
use craft\base\Plugin;
use craft\commerce\elements\Order;
use craft\commerce\events\LineItemEvent;
use craft\commerce\services\LineItems;
use craft\helpers\Queue as QueueHelper;
use dispositiontools\recomsync\jobs\SyncCartAddition as SyncCartAdditionJob;
use dispositiontools\recomsync\jobs\SyncOrder as SyncOrderJob;
use dispositiontools\recomsync\models\Settings;
use dispositiontools\recomsync\services\ApiCall;
use dispositiontools\recomsync\services\Recommender;
use dispositiontools\recomsync\services\SyncProducts;
use dispositiontools\recomsync\services\SyncPurchases;
use yii\base\Event;

/**
 * RecomSync plugin
 *
 * @method static RecomSync getInstance()
 * @method Settings getSettings()
 * @author Disposition Tools <support@disposition.tools>
 * @copyright Disposition Tools
 * @license https://craftcms.github.io/license/ Craft License
 * @property-read ApiCall $apiCall
 * @property-read SyncProducts $syncProducts
 * @property-read SyncPurchases $syncPurchases
 * @property-read Recommender $recommender
 */
class RecomSync extends Plugin
{
    public string $schemaVersion = '1.0.0';
    public bool $hasCpSettings = true;
    public static $plugin;

    public static function config(): array
    {
        return [
            'components' => ['apiCall' => ApiCall::class, 'syncProducts' => SyncProducts::class, 'syncPurchases' => SyncPurchases::class, 'recommender' => Recommender::class],
        ];
    }

    public function init(): void
    {
        parent::init();
        self::$plugin = $this;
        $this->attachEventHandlers();

        // Any code that creates an element query or loads Twig should be deferred until
        // after Craft is fully initialized, to avoid conflicts with other plugins/modules
        Craft::$app->onInit(function() {
            // ...
        });
    }

    protected function createSettingsModel(): ?Model
    {
        return Craft::createObject(Settings::class);
    }

    protected function settingsHtml(): ?string
    {
        return Craft::$app->view->renderTemplate('recomsync/_settings.twig', [
            'plugin' => $this,
            'settings' => $this->getSettings(),
        ]);
    }

    private function attachEventHandlers(): void
    {
        // Register event handlers here ...
        // (see https://craftcms.com/docs/4.x/extend/events.html to get started)


         Event::on(Order::class, Order::EVENT_AFTER_COMPLETE_ORDER, function(Event $e) {
            $order = $e->sender;
            QueueHelper::push( new SyncOrderJob([
                'orderId' => $order->id,
            ]) );
         });


            Event::on(
                LineItems::class,
                LineItems::EVENT_CREATE_LINE_ITEM,
                function (LineItemEvent $event) {

                    $user = Craft::$app->getUser()->getIdentity();
  
                    if( $user ){
                        // ...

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

                        $lineItem = $event->lineItem;
                        $variant = $lineItem->getPurchasable();
                        //ray( $variant);
                        $product = $variant->getProduct();
                        //ray($product );



                        // get product from lineitem    

                        if($product && isset($product->uid) ){

                            $itemData =    [
                                'timestamp' => date("Y-m-d H:i:s"),
                                'cascadeCreate' => true,
                                'amount' =>  $lineItem->qty,
                                'price' => $lineItem->salePrice
                            ];

                            if( isset($lineItem->options['recommId']) ){
                                $itemData['recommId'] = $lineItem->options['recommId'];
                            }

                             $queueData = [
                                'userId' => $user->id,
                                'itemUid' => $product->uid,
                                'itemData' => $itemData,
                            ];

                        

                            QueueHelper::push( new SyncCartAdditionJob($queueData) );
                        }
                        
                    }
                   
                   
                }
            );
   
        

  
    }
        
}
