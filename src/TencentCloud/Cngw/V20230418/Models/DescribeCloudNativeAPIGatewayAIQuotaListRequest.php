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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCloudNativeAPIGatewayAIQuotaList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method integer getLimit() Obtain <p>Number of items per page.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page.</p>
 * @method integer getOffset() Obtain <p>Start position.</p>
 * @method void setOffset(integer $Offset) Set <p>Start position.</p>
 * @method string getKeyword() Obtain <p>When ResourceType=User, a case-sensitive literal substring match is performed by user ID, with a maximum length of 128 bytes. Only rules for the specified user are matched. An empty string does not filter. For other principals, the original keyword search is used, with a maximum length of 60 characters.</p>
 * @method void setKeyword(string $Keyword) Set <p>When ResourceType=User, a case-sensitive literal substring match is performed by user ID, with a maximum length of 128 bytes. Only rules for the specified user are matched. An empty string does not filter. For other principals, the original keyword search is used, with a maximum length of 60 characters.</p>
 * @method array getFilters() Obtain <p>Filter conditions.</p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions.</p>
 * @method array getAlarmLevels() Obtain <p>Quota alert level.</p><p>Enumeration values:</p><ul><li>Normal: Normal</li><li>Warning: Warning</li><li>NearLimit: Near limit</li><li>Exceeded: Limit exceeded</li></ul>
 * @method void setAlarmLevels(array $AlarmLevels) Set <p>Quota alert level.</p><p>Enumeration values:</p><ul><li>Normal: Normal</li><li>Warning: Warning</li><li>NearLimit: Near limit</li><li>Exceeded: Limit exceeded</li></ul>
 */
class DescribeCloudNativeAPIGatewayAIQuotaListRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of items per page.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Start position.</p>
     */
    public $Offset;

    /**
     * @var string <p>When ResourceType=User, a case-sensitive literal substring match is performed by user ID, with a maximum length of 128 bytes. Only rules for the specified user are matched. An empty string does not filter. For other principals, the original keyword search is used, with a maximum length of 60 characters.</p>
     */
    public $Keyword;

    /**
     * @var array <p>Filter conditions.</p>
     */
    public $Filters;

    /**
     * @var array <p>Quota alert level.</p><p>Enumeration values:</p><ul><li>Normal: Normal</li><li>Warning: Warning</li><li>NearLimit: Near limit</li><li>Exceeded: Limit exceeded</li></ul>
     */
    public $AlarmLevels;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param integer $Limit <p>Number of items per page.</p>
     * @param integer $Offset <p>Start position.</p>
     * @param string $Keyword <p>When ResourceType=User, a case-sensitive literal substring match is performed by user ID, with a maximum length of 128 bytes. Only rules for the specified user are matched. An empty string does not filter. For other principals, the original keyword search is used, with a maximum length of 60 characters.</p>
     * @param array $Filters <p>Filter conditions.</p>
     * @param array $AlarmLevels <p>Quota alert level.</p><p>Enumeration values:</p><ul><li>Normal: Normal</li><li>Warning: Warning</li><li>NearLimit: Near limit</li><li>Exceeded: Limit exceeded</li></ul>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("AlarmLevels",$param) and $param["AlarmLevels"] !== null) {
            $this->AlarmLevels = $param["AlarmLevels"];
        }
    }
}
