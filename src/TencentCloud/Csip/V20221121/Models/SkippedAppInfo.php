<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Accounts removed and reasons for removal.
 *
 * @method integer getAppID() Obtain Account AppID.
 * @method void setAppID(integer $AppID) Set Account AppID.
 * @method string getReason() Obtain Reason for removal
Valid values:
SELF: The shared account includes the operator.
NOT_MANAGED: The account is not within the manageable scope of the current order account.
SELF_BOUGHT: The account has purchased the quota for this module on its own.
SHARED_BY_OTHER: The quota for this module has been shared with the account by another account.
 * @method void setReason(string $Reason) Set Reason for removal
Valid values:
SELF: The shared account includes the operator.
NOT_MANAGED: The account is not within the manageable scope of the current order account.
SELF_BOUGHT: The account has purchased the quota for this module on its own.
SHARED_BY_OTHER: The quota for this module has been shared with the account by another account.
 */
class SkippedAppInfo extends AbstractModel
{
    /**
     * @var integer Account AppID.
     */
    public $AppID;

    /**
     * @var string Reason for removal
Valid values:
SELF: The shared account includes the operator.
NOT_MANAGED: The account is not within the manageable scope of the current order account.
SELF_BOUGHT: The account has purchased the quota for this module on its own.
SHARED_BY_OTHER: The quota for this module has been shared with the account by another account.
     */
    public $Reason;

    /**
     * @param integer $AppID Account AppID.
     * @param string $Reason Reason for removal
Valid values:
SELF: The shared account includes the operator.
NOT_MANAGED: The account is not within the manageable scope of the current order account.
SELF_BOUGHT: The account has purchased the quota for this module on its own.
SHARED_BY_OTHER: The quota for this module has been shared with the account by another account.
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
