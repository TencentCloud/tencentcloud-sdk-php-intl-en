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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * catalog feature table details.
 *
 * @method array getPrimaryKeys() Obtain List of primary key fields of the feature table.
 * @method void setPrimaryKeys(array $PrimaryKeys) Set List of primary key fields of the feature table.
 * @method string getTimestampField() Obtain Name of the timestamp field of the feature table.
 * @method void setTimestampField(string $TimestampField) Set Name of the timestamp field of the feature table.
 * @method string getSourceTableName() Obtain Name of the source table (offline table) corresponding to the online feature table.
 * @method void setSourceTableName(string $SourceTableName) Set Name of the source table (offline table) corresponding to the online feature table.
 * @method string getWorkflowId() Obtain ID of the workflow associated with the online feature table.
 * @method void setWorkflowId(string $WorkflowId) Set ID of the workflow associated with the online feature table.
 * @method string getOnlineTableName() Obtain Name of the online feature table generated from the offline feature table.
 * @method void setOnlineTableName(string $OnlineTableName) Set Name of the online feature table generated from the offline feature table.
 * @method string getOnlineTableType() Obtain <p>Type of the online feature table generated from the offline feature table. Valid values: TENCENT_POSTGRESQL | REDIS. Default value: TENCENT_POSTGRESQL.</p>
 * @method void setOnlineTableType(string $OnlineTableType) Set <p>Type of the online feature table generated from the offline feature table. Valid values: TENCENT_POSTGRESQL | REDIS. Default value: TENCENT_POSTGRESQL.</p>
 * @method string getConnectionId() Obtain <p>ConnectionId of the online feature table generated from the offline feature table.</p>
 * @method void setConnectionId(string $ConnectionId) Set <p>ConnectionId of the online feature table generated from the offline feature table.</p>
 */
class FeatureTableDetail extends AbstractModel
{
    /**
     * @var array List of primary key fields of the feature table.
     */
    public $PrimaryKeys;

    /**
     * @var string Name of the timestamp field of the feature table.
     */
    public $TimestampField;

    /**
     * @var string Name of the source table (offline table) corresponding to the online feature table.
     */
    public $SourceTableName;

    /**
     * @var string ID of the workflow associated with the online feature table.
     */
    public $WorkflowId;

    /**
     * @var string Name of the online feature table generated from the offline feature table.
     */
    public $OnlineTableName;

    /**
     * @var string <p>Type of the online feature table generated from the offline feature table. Valid values: TENCENT_POSTGRESQL | REDIS. Default value: TENCENT_POSTGRESQL.</p>
     */
    public $OnlineTableType;

    /**
     * @var string <p>ConnectionId of the online feature table generated from the offline feature table.</p>
     */
    public $ConnectionId;

    /**
     * @param array $PrimaryKeys List of primary key fields of the feature table.
     * @param string $TimestampField Name of the timestamp field of the feature table.
     * @param string $SourceTableName Name of the source table (offline table) corresponding to the online feature table.
     * @param string $WorkflowId ID of the workflow associated with the online feature table.
     * @param string $OnlineTableName Name of the online feature table generated from the offline feature table.
     * @param string $OnlineTableType <p>Type of the online feature table generated from the offline feature table. Valid values: TENCENT_POSTGRESQL | REDIS. Default value: TENCENT_POSTGRESQL.</p>
     * @param string $ConnectionId <p>ConnectionId of the online feature table generated from the offline feature table.</p>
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
        if (array_key_exists("PrimaryKeys",$param) and $param["PrimaryKeys"] !== null) {
            $this->PrimaryKeys = $param["PrimaryKeys"];
        }

        if (array_key_exists("TimestampField",$param) and $param["TimestampField"] !== null) {
            $this->TimestampField = $param["TimestampField"];
        }

        if (array_key_exists("SourceTableName",$param) and $param["SourceTableName"] !== null) {
            $this->SourceTableName = $param["SourceTableName"];
        }

        if (array_key_exists("WorkflowId",$param) and $param["WorkflowId"] !== null) {
            $this->WorkflowId = $param["WorkflowId"];
        }

        if (array_key_exists("OnlineTableName",$param) and $param["OnlineTableName"] !== null) {
            $this->OnlineTableName = $param["OnlineTableName"];
        }

        if (array_key_exists("OnlineTableType",$param) and $param["OnlineTableType"] !== null) {
            $this->OnlineTableType = $param["OnlineTableType"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }
    }
}
