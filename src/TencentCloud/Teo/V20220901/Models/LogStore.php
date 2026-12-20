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
 * Log analysis log store.
 *
 * @method string getZoneId() Obtain <p>ID of the zone to which the log store belongs.</p>
 * @method void setZoneId(string $ZoneId) Set <p>ID of the zone to which the log store belongs.</p>
 * @method string getLogStoreId() Obtain <p>Log store ID.</p>
 * @method void setLogStoreId(string $LogStoreId) Set <p>Log store ID.</p>
 * @method string getLogType() Obtain <p>Log type. Valid values:</p><ul><li>l7-access-logs: L7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
 * @method void setLogType(string $LogType) Set <p>Log type. Valid values:</p><ul><li>l7-access-logs: L7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
 * @method string getArea() Obtain <p>Data area. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
 * @method void setArea(string $Area) Set <p>Data area. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
 * @method integer getUsedStorageSize() Obtain <p>Current storage capacity of the log store, in the unit of <code>Byte</code>.</p>
 * @method void setUsedStorageSize(integer $UsedStorageSize) Set <p>Current storage capacity of the log store, in the unit of <code>Byte</code>.</p>
 * @method integer getRetentionDays() Obtain <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
 * @method void setRetentionDays(integer $RetentionDays) Set <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
 * @method array getDataSources() Obtain <p>List of log source details in the log store.</p>
 * @method void setDataSources(array $DataSources) Set <p>List of log source details in the log store.</p>
 * @method string getCreateTime() Obtain <p>Creation time.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time.</p>
 * @method string getUpdateTime() Obtain <p>Update time.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Update time.</p>
 */
class LogStore extends AbstractModel
{
    /**
     * @var string <p>ID of the zone to which the log store belongs.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Log store ID.</p>
     */
    public $LogStoreId;

    /**
     * @var string <p>Log type. Valid values:</p><ul><li>l7-access-logs: L7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
     */
    public $LogType;

    /**
     * @var string <p>Data area. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
     */
    public $Area;

    /**
     * @var integer <p>Current storage capacity of the log store, in the unit of <code>Byte</code>.</p>
     */
    public $UsedStorageSize;

    /**
     * @var integer <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
     */
    public $RetentionDays;

    /**
     * @var array <p>List of log source details in the log store.</p>
     */
    public $DataSources;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Update time.</p>
     */
    public $UpdateTime;

    /**
     * @param string $ZoneId <p>ID of the zone to which the log store belongs.</p>
     * @param string $LogStoreId <p>Log store ID.</p>
     * @param string $LogType <p>Log type. Valid values:</p><ul><li>l7-access-logs: L7 access logs;</li><li>web-attack: Managed rule logs.</li></ul><p></p>
     * @param string $Area <p>Data area. Valid values:</p><ul><li>mainland: Chinese mainland;</li><li>overseas: Global (excluding the Chinese mainland).</li></ul><p></p>
     * @param integer $UsedStorageSize <p>Current storage capacity of the log store, in the unit of <code>Byte</code>.</p>
     * @param integer $RetentionDays <p>Retention period of logs in the log store, in the unit of days. Valid values:</p><ul><li>31;</li><li>183;</li><li>365.</li></ul><p></p>
     * @param array $DataSources <p>List of log source details in the log store.</p>
     * @param string $CreateTime <p>Creation time.</p>
     * @param string $UpdateTime <p>Update time.</p>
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

        if (array_key_exists("LogType",$param) and $param["LogType"] !== null) {
            $this->LogType = $param["LogType"];
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("UsedStorageSize",$param) and $param["UsedStorageSize"] !== null) {
            $this->UsedStorageSize = $param["UsedStorageSize"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }

        if (array_key_exists("DataSources",$param) and $param["DataSources"] !== null) {
            $this->DataSources = [];
            foreach ($param["DataSources"] as $key => $value){
                $obj = new LogStoreDataSource();
                $obj->deserialize($value);
                array_push($this->DataSources, $obj);
            }
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
