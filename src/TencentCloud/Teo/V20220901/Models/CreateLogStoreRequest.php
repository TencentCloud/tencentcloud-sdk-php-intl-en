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
 * CreateLogStore request structure.
 *
 * @method string getZoneId() Obtain <p>ID of the site to which the log store belongs.</p>
 * @method void setZoneId(string $ZoneId) Set <p>ID of the site to which the log store belongs.</p>
 * @method string getLogType() Obtain <p>Log type. Valid values:</p><ul><li>l7-access-logs: Layer-7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
 * @method void setLogType(string $LogType) Set <p>Log type. Valid values:</p><ul><li>l7-access-logs: Layer-7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
 * @method string getArea() Obtain <p>Data region. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
 * @method void setArea(string $Area) Set <p>Data region. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
 * @method integer getRetentionDays() Obtain <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
 * @method void setRetentionDays(integer $RetentionDays) Set <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
 */
class CreateLogStoreRequest extends AbstractModel
{
    /**
     * @var string <p>ID of the site to which the log store belongs.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Log type. Valid values:</p><ul><li>l7-access-logs: Layer-7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
     */
    public $LogType;

    /**
     * @var string <p>Data region. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
     */
    public $Area;

    /**
     * @var integer <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
     */
    public $RetentionDays;

    /**
     * @param string $ZoneId <p>ID of the site to which the log store belongs.</p>
     * @param string $LogType <p>Log type. Valid values:</p><ul><li>l7-access-logs: Layer-7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
     * @param string $Area <p>Data region. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
     * @param integer $RetentionDays <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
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

        if (array_key_exists("LogType",$param) and $param["LogType"] !== null) {
            $this->LogType = $param["LogType"];
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }
    }
}
