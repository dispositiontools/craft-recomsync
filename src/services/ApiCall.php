<?php

namespace dispositiontools\recomsync\services;

use Craft;
use yii\base\Component;
use dispositiontools\recomsync\RecomSync as RecomSync;
use Recombee\RecommApi\Client;
use Recombee\RecommApi\Requests as Reqs;
use Recombee\RecommApi\Exceptions as Ex;


/**
 * Api Call service
 */
class ApiCall extends Component
{

    public static $_client = null;


    public function getClient()
    {




         $DatabaseId = RecomSync::$plugin->getSettings()->getDatabaseID(true);
         $PrivateToken = RecomSync::$plugin->getSettings()->getPrivateToken(true);
         $PublicToken = RecomSync::$plugin->getSettings()->getPublicToken(true);

        // get the right API key and base ID from the plugin settings
        // get the right region from plugin settings
        $client = new Client($DatabaseId , $PrivateToken, ['region' => 'eu-west']);
        return $client;
    }


    // apiCall->sendPurchaseToRecombee( $customerId, $productUid);
    public function sendPurchaseToRecombee( $customerId, $productUid)
    {


        $request = new Reqs\AddPurchase("user-{$customerId}", "product-{$productUid}",
            ['cascadeCreate' => true] // Use cascadeCreate to create the yet non-existing users and items
        );

        $client = $this->getClient();

        try
        {
            $res = $client->send($request);  
        }
        catch(Ex\ApiTimeoutException $e)
        {
            //Handle timeout => use fallback
        }
        catch(Ex\ResponseException $e)
        {
            //Handle errorneous request => use fallback
        }
        catch(Ex\ApiException $e)
        {
            //ApiException is parent of both ResponseException and ApiTimeoutException
        }

    }

    // RecomSync::$plugin->apiCall->sendPurchasesToRecombee( $customerId, $purchases);
    public function sendPurchasesToRecombee( $customerId, $purchases)
    {
        $purchase_requests = [];

        foreach($purchases as $purchase)
        {
            $productUid = $purchase['productUid'];
            $productDetails =   $purchase['productDetails'];
            $request = new Reqs\AddPurchase("user-{$customerId}", "product-{$productUid}", $productDetails );
            array_push($purchase_requests, $request);
        }
        
        
        $client = $this->getClient();
        

        try
        {
            $res = $client->send(new Reqs\Batch($purchase_requests)); //Use Batch for faster processing of larger data
        }
        catch(Ex\ApiTimeoutException $e)
        {
            //Handle timeout => use fallback
        }
        catch(Ex\ResponseException $e)
        {
            //Handle errorneous request => use fallback
        }
        catch(Ex\ApiException $e)
        {
            //ApiException is parent of both ResponseException and ApiTimeoutException
        }
    }


        public function sendCartAdditionToRecombee( $customerId, $productUid, $itemDetails)
        {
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


                 # TODO: Make it a setting for user- and product- 
                 # TODO: Make it a setting for cart addition
                 # TODO: Make it a setting product vs variant
             $client = $this->getClient();
            try
            {
                $res = $client->send(
                    new Reqs\AddCartAddition("user-{$customerId}", "product-{$productUid}", $itemDetails )
                );
            }
            catch(Ex\ApiTimeoutException $e)
            {
                //Handle timeout => use fallback
            }
            catch(Ex\ResponseException $e)
            {
                //Handle errorneous request => use fallback
            }
            catch(Ex\ApiException $e)
            {
                //ApiException is parent of both ResponseException and ApiTimeoutException
            }
        }


        // RecomSync::$plugin->apiCall->getRecommendedItemsToUser(  $customerId, $numberOfItems, $requestDetails);
        public function getRecommendedItemsToUser( $customerId, $numberOfItems, $requestDetails)
        {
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


                 # TODO: Make it a setting for user- and product- 
                 # TODO: Make it a setting for cart addition
                 # TODO: Make it a setting product vs variant
             $client = $this->getClient();
            try
            {
                $res = $client->send(
                    new Reqs\RecommendItemsToUser("user-{$customerId}", $numberOfItems, $requestDetails)
                );

                return $res;

            }
            catch(Ex\ApiTimeoutException $e)
            {
                //Handle timeout => use fallback
            }
            catch(Ex\ResponseException $e)
            {
                //Handle errorneous request => use fallback
            }
            catch(Ex\ApiException $e)
            {
                //ApiException is parent of both ResponseException and ApiTimeoutException
            }
        }
    
}
