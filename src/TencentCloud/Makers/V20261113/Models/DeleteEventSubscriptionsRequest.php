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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteEventSubscriptions request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method array getSubscriptionIds() Obtain <p>List of subscription IDs to delete. Each item is a numeric string. A maximum of 100 items is allowed.</p>
 * @method void setSubscriptionIds(array $SubscriptionIds) Set <p>List of subscription IDs to delete. Each item is a numeric string. A maximum of 100 items is allowed.</p>
 */
class DeleteEventSubscriptionsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var array <p>List of subscription IDs to delete. Each item is a numeric string. A maximum of 100 items is allowed.</p>
     */
    public $SubscriptionIds;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param array $SubscriptionIds <p>List of subscription IDs to delete. Each item is a numeric string. A maximum of 100 items is allowed.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("SubscriptionIds",$param) and $param["SubscriptionIds"] !== null) {
            $this->SubscriptionIds = $param["SubscriptionIds"];
        }
    }
}
