<?php

namespace dispositiontools\recomsync\models;

use Craft;
use craft\base\Model;
use craft\helpers\App;

/**
 * RecomSync settings
 */
class Settings extends Model
{

     public ?string $DatabaseID = null;
    public ?string $PrivateToken = null;
    public ?string $PublicToken = null;

    public ?bool $sendOrdersToRecombee = false;
    public ?bool $sendOrdersToRecombeeViaJob = true;
    public ?bool $storeRecordOfPurchasesSentToRecombee = true;
    






    /**
     * Returns the DatabaseID.
     *
     * @param bool $parse Whether to parse the DatabaseID for an environment variable
     * @return string
     * @since 1.0.0
     */
    public function getDatabaseID(bool $parse = true): string
    {
        return ($parse ? App::parseEnv($this->DatabaseID) : $this->DatabaseID) ?? null;
    }

    /**
     * Sets the DatabaseID.
     *
     * @param string $DatabaseID
     * @since 1.0.0
     */
    public function setDatabaseID(string $DatabaseID): void
    {
        $this->DatabaseID = $DatabaseID;
    }

    /**
     * Returns the PrivateToken.
     *
     * @param bool $parse Whether to parse the PrivateToken for an environment variable
     * @return string
     * @since 1.0.0
     */
    public function getPrivateToken(bool $parse = true): string
    {
        return ($parse ? App::parseEnv($this->PrivateToken) : $this->PrivateToken) ?? null;
    }

    /**
     * Sets the PrivateToken.
     *
     * @param string $PrivateToken
     * @since 1.0.0
     */
    public function setPrivateToken(string $PrivateToken): void
    {
        $this->PrivateToken = $PrivateToken;
    }


    /**
     * Returns the PublicToken.
     *
     * @param bool $parse Whether to parse the PublicToken for an environment variable
     * @return string
     * @since 1.0.0
     */
    public function getPublicToken(bool $parse = true): string
    {
        return ($parse ? App::parseEnv($this->PublicToken) : $this->PublicToken) ?? null;
    }

    /**
     * Sets the PublicToken.
     *
     * @param string $PublicToken
     * @since 1.0.0
     */
    public function setPublicToken(string $PublicToken): void
    {
        $this->PublicToken = $PublicToken;
    }

}
