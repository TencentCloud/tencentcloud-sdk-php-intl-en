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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Describes the billing mode of the workspace.
 *
 * @method integer getPeriod() Obtain Purchase duration of the instance, in months. Valid values: 1, 2, 3, 12, 24, and 36. Default value: 1.
 * @method void setPeriod(integer $Period) Set Purchase duration of the instance, in months. Valid values: 1, 2, 3, 12, 24, and 36. Default value: 1.
 * @method string getRenewFlag() Obtain Auto-renewal flag. Valid values:

NOTIFY_AND_AUTO_RENEW: Notify on expiration and auto-renew

NOTIFY_AND_MANUAL_RENEW: Notify on expiration without auto-renewal

DISABLE_NOTIFY_AND_MANUAL_RENEW: No notification on expiration and no auto-renewal


Default value: NOTIFY_AND_MANUAL_RENEW. If this parameter is set to NOTIFY_AND_AUTO_RENEW, the instance will be automatically renewed on a monthly basis upon expiration if the account balance is sufficient.
 * @method void setRenewFlag(string $RenewFlag) Set Auto-renewal flag. Valid values:

NOTIFY_AND_AUTO_RENEW: Notify on expiration and auto-renew

NOTIFY_AND_MANUAL_RENEW: Notify on expiration without auto-renewal

DISABLE_NOTIFY_AND_MANUAL_RENEW: No notification on expiration and no auto-renewal


Default value: NOTIFY_AND_MANUAL_RENEW. If this parameter is set to NOTIFY_AND_AUTO_RENEW, the instance will be automatically renewed on a monthly basis upon expiration if the account balance is sufficient.
 */
class SpaceChargePrepaid extends AbstractModel
{
    /**
     * @var integer Purchase duration of the instance, in months. Valid values: 1, 2, 3, 12, 24, and 36. Default value: 1.
     */
    public $Period;

    /**
     * @var string Auto-renewal flag. Valid values:

NOTIFY_AND_AUTO_RENEW: Notify on expiration and auto-renew

NOTIFY_AND_MANUAL_RENEW: Notify on expiration without auto-renewal

DISABLE_NOTIFY_AND_MANUAL_RENEW: No notification on expiration and no auto-renewal


Default value: NOTIFY_AND_MANUAL_RENEW. If this parameter is set to NOTIFY_AND_AUTO_RENEW, the instance will be automatically renewed on a monthly basis upon expiration if the account balance is sufficient.
     */
    public $RenewFlag;

    /**
     * @param integer $Period Purchase duration of the instance, in months. Valid values: 1, 2, 3, 12, 24, and 36. Default value: 1.
     * @param string $RenewFlag Auto-renewal flag. Valid values:

NOTIFY_AND_AUTO_RENEW: Notify on expiration and auto-renew

NOTIFY_AND_MANUAL_RENEW: Notify on expiration without auto-renewal

DISABLE_NOTIFY_AND_MANUAL_RENEW: No notification on expiration and no auto-renewal


Default value: NOTIFY_AND_MANUAL_RENEW. If this parameter is set to NOTIFY_AND_AUTO_RENEW, the instance will be automatically renewed on a monthly basis upon expiration if the account balance is sufficient.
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
        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }
    }
}
