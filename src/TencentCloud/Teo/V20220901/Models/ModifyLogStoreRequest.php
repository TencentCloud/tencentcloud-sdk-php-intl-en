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
 * ModifyLogStore request structure.
 *
 * @method string getZoneId() Obtain <p>The ID of the site to which the log repository to be modified belongs.</p>
 * @method void setZoneId(string $ZoneId) Set <p>The ID of the site to which the log repository to be modified belongs.</p>
 * @method string getLogStoreId() Obtain <p>The ID of the log repository to be modified.</p>
 * @method void setLogStoreId(string $LogStoreId) Set <p>The ID of the log repository to be modified.</p>
 * @method integer getRetentionDays() Obtain <p>The retention period of logs in the log repository, in the unit of days. Valid values: <ul><li>31; </li><li>183; </li><li>365. </li></ul><strong>Note</strong>: After the log retention period is modified, both existing logs and new logs will be evicted according to the modified retention period, which takes effect in about 24 hours. <strong>You cannot modify the retention period again before the previous modification takes effect. Modify it with caution.</strong></p>
 * @method void setRetentionDays(integer $RetentionDays) Set <p>The retention period of logs in the log repository, in the unit of days. Valid values: <ul><li>31; </li><li>183; </li><li>365. </li></ul><strong>Note</strong>: After the log retention period is modified, both existing logs and new logs will be evicted according to the modified retention period, which takes effect in about 24 hours. <strong>You cannot modify the retention period again before the previous modification takes effect. Modify it with caution.</strong></p>
 */
class ModifyLogStoreRequest extends AbstractModel
{
    /**
     * @var string <p>The ID of the site to which the log repository to be modified belongs.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>The ID of the log repository to be modified.</p>
     */
    public $LogStoreId;

    /**
     * @var integer <p>The retention period of logs in the log repository, in the unit of days. Valid values: <ul><li>31; </li><li>183; </li><li>365. </li></ul><strong>Note</strong>: After the log retention period is modified, both existing logs and new logs will be evicted according to the modified retention period, which takes effect in about 24 hours. <strong>You cannot modify the retention period again before the previous modification takes effect. Modify it with caution.</strong></p>
     */
    public $RetentionDays;

    /**
     * @param string $ZoneId <p>The ID of the site to which the log repository to be modified belongs.</p>
     * @param string $LogStoreId <p>The ID of the log repository to be modified.</p>
     * @param integer $RetentionDays <p>The retention period of logs in the log repository, in the unit of days. Valid values: <ul><li>31; </li><li>183; </li><li>365. </li></ul><strong>Note</strong>: After the log retention period is modified, both existing logs and new logs will be evicted according to the modified retention period, which takes effect in about 24 hours. <strong>You cannot modify the retention period again before the previous modification takes effect. Modify it with caution.</strong></p>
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

        if (array_key_exists("LogStoreId",$param) and $param["LogStoreId"] !== null) {
            $this->LogStoreId = $param["LogStoreId"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }
    }
}
