<?php

namespace dispositiontools\recomsync\services;

use Craft;
use yii\base\Component;
use dispositiontools\recomsync\RecomSync as RecomSync;
/**
 * Recommender service
 */
class Recommender extends Component
{

    // Recommender::$plugin->recommender->recommendItems($userId, $numItems);
    // Recommender::$plugin->recommender->getRecommendations($userId);

    public function getRecommendationForUser($customerId, $numberOfItems){
        // Your code to recommend items to a user goes here
        // Example:
        // $recommendations = \craft\commerce\elements\Product::find()
        //     ->relatedTo($userId, 'recommendedBy')
        //     ->limit($numItems)
        //     ->all();
        // return $recommendations;

        $requestDetails = [
                    // optional parameters:
                  //  'scenario' => 'most-suggested-item-to-user',
                    //'cascadeCreate' => <boolean>,
                    'returnProperties' => true,
                   // 'includedProperties' => <array>,
                   // 'filter' => <string>,
                    //'booster' => <string>,
                   // 'logic' => <string / array (map)>,
                    'minRelevance' => 'high',
                   // 'rotationRate' => <number>,
                   // 'rotationTime' => <number>
        ];

       $items =  RecomSync::$plugin->apiCall->getRecommendedItemsToUser(  $customerId, $numberOfItems, $requestDetails);

        ray($items);
    }
}
