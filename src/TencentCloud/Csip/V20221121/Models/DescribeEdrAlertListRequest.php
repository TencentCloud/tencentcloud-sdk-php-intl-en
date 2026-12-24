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
 * DescribeEdrAlertList request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the group account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the group account.</p>
 * @method array getFilters() Obtain <p>Filter criteria. Supported Name values are as follows:<br/>[Resource attribute filtering] (prefix fuzzy match; the backend automatically queries assets and filters by instance)<br/>InstanceName - string - optional - Asset name (prefix match)<br/>InstanceID - string - optional - Instance ID (prefix match)<br/>IP - string - optional - IP address, supporting private/public IPs (prefix match)<br/>Tags - string - optional - Tencent Cloud tag, in the format tagKey$tagValue (effective only in single-account scenarios)<br/>CSIPTag - string - optional - Security Center tag name (prefix match, matching Chinese/English fields based on the language environment)<br/>AssetTagIds - string - optional - Security Center asset tag ID (exact match, with an OR relationship between multiple tag IDs; tag IDs can be obtained through the asset center tag tree API DescribeAssetTagTree)<br/>[Container dimension filtering] (prefix fuzzy match; only container alerts are returned after a match)<br/>ClusterName - string - optional - Cluster name (prefix match)<br/>ContainerName - string - optional - Container name (prefix match)<br/>[Alert field filtering] (exact match, supporting multiple values)<br/>Status - int - optional - Processing status<br/>Level - int - optional - Threat level<br/>AlertCategory - string - optional - Alert category<br/>AlertSubType - string - optional - Alert subtype<br/>AttackStage - string - optional - Attack stage<br/>DetectMode - string - optional - Detection mode<br/>AlertSource - string - optional - Alert source (HOST/CONTAINER)<br/>AlertId - string - optional - Alert ID<br/>InstanceId - string - optional - Instance ID (exact match)<br/>ContainerId - string - optional - Container ID (exact match)<br/>ClusterId - string - optional - Cluster ID (exact match)<br/>[Time range]<br/>StartTime - string - optional - Start time, in the format 2006-01-02 15:04:05 (default: last 180 days)<br/>EndTime - string - optional - End time, in the format 2006-01-02 15:04:05 (default: current time)</p>
 * @method void setFilters(array $Filters) Set <p>Filter criteria. Supported Name values are as follows:<br/>[Resource attribute filtering] (prefix fuzzy match; the backend automatically queries assets and filters by instance)<br/>InstanceName - string - optional - Asset name (prefix match)<br/>InstanceID - string - optional - Instance ID (prefix match)<br/>IP - string - optional - IP address, supporting private/public IPs (prefix match)<br/>Tags - string - optional - Tencent Cloud tag, in the format tagKey$tagValue (effective only in single-account scenarios)<br/>CSIPTag - string - optional - Security Center tag name (prefix match, matching Chinese/English fields based on the language environment)<br/>AssetTagIds - string - optional - Security Center asset tag ID (exact match, with an OR relationship between multiple tag IDs; tag IDs can be obtained through the asset center tag tree API DescribeAssetTagTree)<br/>[Container dimension filtering] (prefix fuzzy match; only container alerts are returned after a match)<br/>ClusterName - string - optional - Cluster name (prefix match)<br/>ContainerName - string - optional - Container name (prefix match)<br/>[Alert field filtering] (exact match, supporting multiple values)<br/>Status - int - optional - Processing status<br/>Level - int - optional - Threat level<br/>AlertCategory - string - optional - Alert category<br/>AlertSubType - string - optional - Alert subtype<br/>AttackStage - string - optional - Attack stage<br/>DetectMode - string - optional - Detection mode<br/>AlertSource - string - optional - Alert source (HOST/CONTAINER)<br/>AlertId - string - optional - Alert ID<br/>InstanceId - string - optional - Instance ID (exact match)<br/>ContainerId - string - optional - Container ID (exact match)<br/>ClusterId - string - optional - Cluster ID (exact match)<br/>[Time range]<br/>StartTime - string - optional - Start time, in the format 2006-01-02 15:04:05 (default: last 180 days)<br/>EndTime - string - optional - End time, in the format 2006-01-02 15:04:05 (default: current time)</p>
 * @method integer getLimit() Obtain <p>Maximum number of entries to return. Default value: 10. Maximum value: 100.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of entries to return. Default value: 10. Maximum value: 100.</p>
 * @method integer getOffset() Obtain <p>Offset. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset. Default value: 0.</p>
 * @method string getOrder() Obtain <p>Sorting order: [ASC: ascending | DESC: descending]</p>
 * @method void setOrder(string $Order) Set <p>Sorting order: [ASC: ascending | DESC: descending]</p>
 * @method string getBy() Obtain <p>Optional sorting column: [LatestDetectTime]</p>
 * @method void setBy(string $By) Set <p>Optional sorting column: [LatestDetectTime]</p>
 */
class DescribeEdrAlertListRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the group account.</p>
     */
    public $MemberId;

    /**
     * @var array <p>Filter criteria. Supported Name values are as follows:<br/>[Resource attribute filtering] (prefix fuzzy match; the backend automatically queries assets and filters by instance)<br/>InstanceName - string - optional - Asset name (prefix match)<br/>InstanceID - string - optional - Instance ID (prefix match)<br/>IP - string - optional - IP address, supporting private/public IPs (prefix match)<br/>Tags - string - optional - Tencent Cloud tag, in the format tagKey$tagValue (effective only in single-account scenarios)<br/>CSIPTag - string - optional - Security Center tag name (prefix match, matching Chinese/English fields based on the language environment)<br/>AssetTagIds - string - optional - Security Center asset tag ID (exact match, with an OR relationship between multiple tag IDs; tag IDs can be obtained through the asset center tag tree API DescribeAssetTagTree)<br/>[Container dimension filtering] (prefix fuzzy match; only container alerts are returned after a match)<br/>ClusterName - string - optional - Cluster name (prefix match)<br/>ContainerName - string - optional - Container name (prefix match)<br/>[Alert field filtering] (exact match, supporting multiple values)<br/>Status - int - optional - Processing status<br/>Level - int - optional - Threat level<br/>AlertCategory - string - optional - Alert category<br/>AlertSubType - string - optional - Alert subtype<br/>AttackStage - string - optional - Attack stage<br/>DetectMode - string - optional - Detection mode<br/>AlertSource - string - optional - Alert source (HOST/CONTAINER)<br/>AlertId - string - optional - Alert ID<br/>InstanceId - string - optional - Instance ID (exact match)<br/>ContainerId - string - optional - Container ID (exact match)<br/>ClusterId - string - optional - Cluster ID (exact match)<br/>[Time range]<br/>StartTime - string - optional - Start time, in the format 2006-01-02 15:04:05 (default: last 180 days)<br/>EndTime - string - optional - End time, in the format 2006-01-02 15:04:05 (default: current time)</p>
     */
    public $Filters;

    /**
     * @var integer <p>Maximum number of entries to return. Default value: 10. Maximum value: 100.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Offset. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var string <p>Sorting order: [ASC: ascending | DESC: descending]</p>
     */
    public $Order;

    /**
     * @var string <p>Optional sorting column: [LatestDetectTime]</p>
     */
    public $By;

    /**
     * @param array $MemberId <p>Member id of the group account.</p>
     * @param array $Filters <p>Filter criteria. Supported Name values are as follows:<br/>[Resource attribute filtering] (prefix fuzzy match; the backend automatically queries assets and filters by instance)<br/>InstanceName - string - optional - Asset name (prefix match)<br/>InstanceID - string - optional - Instance ID (prefix match)<br/>IP - string - optional - IP address, supporting private/public IPs (prefix match)<br/>Tags - string - optional - Tencent Cloud tag, in the format tagKey$tagValue (effective only in single-account scenarios)<br/>CSIPTag - string - optional - Security Center tag name (prefix match, matching Chinese/English fields based on the language environment)<br/>AssetTagIds - string - optional - Security Center asset tag ID (exact match, with an OR relationship between multiple tag IDs; tag IDs can be obtained through the asset center tag tree API DescribeAssetTagTree)<br/>[Container dimension filtering] (prefix fuzzy match; only container alerts are returned after a match)<br/>ClusterName - string - optional - Cluster name (prefix match)<br/>ContainerName - string - optional - Container name (prefix match)<br/>[Alert field filtering] (exact match, supporting multiple values)<br/>Status - int - optional - Processing status<br/>Level - int - optional - Threat level<br/>AlertCategory - string - optional - Alert category<br/>AlertSubType - string - optional - Alert subtype<br/>AttackStage - string - optional - Attack stage<br/>DetectMode - string - optional - Detection mode<br/>AlertSource - string - optional - Alert source (HOST/CONTAINER)<br/>AlertId - string - optional - Alert ID<br/>InstanceId - string - optional - Instance ID (exact match)<br/>ContainerId - string - optional - Container ID (exact match)<br/>ClusterId - string - optional - Cluster ID (exact match)<br/>[Time range]<br/>StartTime - string - optional - Start time, in the format 2006-01-02 15:04:05 (default: last 180 days)<br/>EndTime - string - optional - End time, in the format 2006-01-02 15:04:05 (default: current time)</p>
     * @param integer $Limit <p>Maximum number of entries to return. Default value: 10. Maximum value: 100.</p>
     * @param integer $Offset <p>Offset. Default value: 0.</p>
     * @param string $Order <p>Sorting order: [ASC: ascending | DESC: descending]</p>
     * @param string $By <p>Optional sorting column: [LatestDetectTime]</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new EDRFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }

        if (array_key_exists("By",$param) and $param["By"] !== null) {
            $this->By = $param["By"];
        }
    }
}
