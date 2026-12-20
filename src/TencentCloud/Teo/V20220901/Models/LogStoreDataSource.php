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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Log source in the log store. Currently, the supported log source is real-time log shipping task.
You can call the [DescribeRealtimeLogDeliveryTasks](https://www.tencentcloud.com/document/product/1552/104110?from_cn_redirect=1) API to query the details of the corresponding real-time log shipping task.
 *
 * @method string getZoneId() Obtain <p>ID of the site to which the real-time log shipping task belongs.</p>
 * @method void setZoneId(string $ZoneId) Set <p>ID of the site to which the real-time log shipping task belongs.</p>
 * @method string getRealtimeLogDeliveryTaskId() Obtain <p>ID of the real-time log shipping task that writes to this log store.</p>
 * @method void setRealtimeLogDeliveryTaskId(string $RealtimeLogDeliveryTaskId) Set <p>ID of the real-time log shipping task that writes to this log store.</p>
 */
class LogStoreDataSource extends AbstractModel
{
    /**
     * @var string <p>ID of the site to which the real-time log shipping task belongs.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the real-time log shipping task that writes to this log store.</p>
     */
    public $RealtimeLogDeliveryTaskId;

    /**
     * @param string $ZoneId <p>ID of the site to which the real-time log shipping task belongs.</p>
     * @param string $RealtimeLogDeliveryTaskId <p>ID of the real-time log shipping task that writes to this log store.</p>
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

        if (array_key_exists("RealtimeLogDeliveryTaskId",$param) and $param["RealtimeLogDeliveryTaskId"] !== null) {
            $this->RealtimeLogDeliveryTaskId = $param["RealtimeLogDeliveryTaskId"];
        }
    }
}
