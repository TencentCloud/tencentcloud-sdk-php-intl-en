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
 * DescribeLogStores request structure.
 *
 * @method array getZoneIds() Obtain <p>List of zone IDs. You can pass in up to 100 zone IDs. To query data of all zones under the Tencent Cloud root account, use <code>["*"]</code> instead. To query account-level data, you must have permissions for all zone resources of this API.</p>
 * @method void setZoneIds(array $ZoneIds) Set <p>List of zone IDs. You can pass in up to 100 zone IDs. To query data of all zones under the Tencent Cloud root account, use <code>["*"]</code> instead. To query account-level data, you must have permissions for all zone resources of this API.</p>
 * @method array getFilters() Obtain <p>Filter criteria. The maximum number of Filters.Values is 20. The detailed filter criteria are as follows:</p><ul><li>log-store-id: filters by log store ID;</li><li>area: filters by data area. Valid values: <ol>mainland: Chinese mainland;</ol><ol>overseas: global (excluding the Chinese mainland);</ol></li><li>log-type: filters by log type. Valid values: <ol>l7-access-logs: L7 access logs;</ol><ol>web-attack: managed rule logs.</ol></li></ul><p></p>
 * @method void setFilters(array $Filters) Set <p>Filter criteria. The maximum number of Filters.Values is 20. The detailed filter criteria are as follows:</p><ul><li>log-store-id: filters by log store ID;</li><li>area: filters by data area. Valid values: <ol>mainland: Chinese mainland;</ol><ol>overseas: global (excluding the Chinese mainland);</ol></li><li>log-type: filters by log type. Valid values: <ol>l7-access-logs: L7 access logs;</ol><ol>web-attack: managed rule logs.</ol></li></ul><p></p>
 * @method integer getLimit() Obtain <p>Number limit of paginated query. Default value: 20. Maximum value: 100.</p>
 * @method void setLimit(integer $Limit) Set <p>Number limit of paginated query. Default value: 20. Maximum value: 100.</p>
 * @method integer getOffset() Obtain <p>Offset of paginated query. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset of paginated query. Default value: 0.</p>
 */
class DescribeLogStoresRequest extends AbstractModel
{
    /**
     * @var array <p>List of zone IDs. You can pass in up to 100 zone IDs. To query data of all zones under the Tencent Cloud root account, use <code>["*"]</code> instead. To query account-level data, you must have permissions for all zone resources of this API.</p>
     */
    public $ZoneIds;

    /**
     * @var array <p>Filter criteria. The maximum number of Filters.Values is 20. The detailed filter criteria are as follows:</p><ul><li>log-store-id: filters by log store ID;</li><li>area: filters by data area. Valid values: <ol>mainland: Chinese mainland;</ol><ol>overseas: global (excluding the Chinese mainland);</ol></li><li>log-type: filters by log type. Valid values: <ol>l7-access-logs: L7 access logs;</ol><ol>web-attack: managed rule logs.</ol></li></ul><p></p>
     */
    public $Filters;

    /**
     * @var integer <p>Number limit of paginated query. Default value: 20. Maximum value: 100.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Offset of paginated query. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @param array $ZoneIds <p>List of zone IDs. You can pass in up to 100 zone IDs. To query data of all zones under the Tencent Cloud root account, use <code>["*"]</code> instead. To query account-level data, you must have permissions for all zone resources of this API.</p>
     * @param array $Filters <p>Filter criteria. The maximum number of Filters.Values is 20. The detailed filter criteria are as follows:</p><ul><li>log-store-id: filters by log store ID;</li><li>area: filters by data area. Valid values: <ol>mainland: Chinese mainland;</ol><ol>overseas: global (excluding the Chinese mainland);</ol></li><li>log-type: filters by log type. Valid values: <ol>l7-access-logs: L7 access logs;</ol><ol>web-attack: managed rule logs.</ol></li></ul><p></p>
     * @param integer $Limit <p>Number limit of paginated query. Default value: 20. Maximum value: 100.</p>
     * @param integer $Offset <p>Offset of paginated query. Default value: 0.</p>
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
        if (array_key_exists("ZoneIds",$param) and $param["ZoneIds"] !== null) {
            $this->ZoneIds = $param["ZoneIds"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new AdvancedFilter();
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
    }
}
