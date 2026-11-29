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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeProtectionResources request structure.
 *
 * @method string getProtectionId() Obtain <p>ID of the protection instance.</p>
 * @method void setProtectionId(string $ProtectionId) Set <p>ID of the protection instance.</p>
 * @method integer getOffset() Obtain <p>Pagination query offset. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination query offset. Default value: 0.</p>
 * @method integer getLimit() Obtain <p>Maximum number of results returned by pagination query. Default value: 20. Maximum value: 100.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of results returned by pagination query. Default value: 20. Maximum value: 100.</p>
 * @method array getFilters() Obtain <p>Filter conditions.<p>The maximum number of elements in the <code>Filters</code> array is 20. If this parameter is not specified, all protected resources under the protection instance are returned.</p><p>Supported filter fields:</p><ul><li><code>ResourceType</code>: Filters by protected resource type. Valid values:<ul><li><code>cvm</code>: CVM instance.</li><li><code>lighthouse</code>: Lighthouse instance.</li><li><code>clb</code>: CLB instance.</li><li><code>eip</code>: EIP.</li><li><code>waf</code>: WAF instance.</li><li><code>teo_l7_domain</code>: EdgeOne domain.</li><li><code>teo_l4_proxy</code>: EdgeOne L4 proxy.</li></ul></li></ul></p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions.<p>The maximum number of elements in the <code>Filters</code> array is 20. If this parameter is not specified, all protected resources under the protection instance are returned.</p><p>Supported filter fields:</p><ul><li><code>ResourceType</code>: Filters by protected resource type. Valid values:<ul><li><code>cvm</code>: CVM instance.</li><li><code>lighthouse</code>: Lighthouse instance.</li><li><code>clb</code>: CLB instance.</li><li><code>eip</code>: EIP.</li><li><code>waf</code>: WAF instance.</li><li><code>teo_l7_domain</code>: EdgeOne domain.</li><li><code>teo_l4_proxy</code>: EdgeOne L4 proxy.</li></ul></li></ul></p>
 */
class DescribeProtectionResourcesRequest extends AbstractModel
{
    /**
     * @var string <p>ID of the protection instance.</p>
     */
    public $ProtectionId;

    /**
     * @var integer <p>Pagination query offset. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Maximum number of results returned by pagination query. Default value: 20. Maximum value: 100.</p>
     */
    public $Limit;

    /**
     * @var array <p>Filter conditions.<p>The maximum number of elements in the <code>Filters</code> array is 20. If this parameter is not specified, all protected resources under the protection instance are returned.</p><p>Supported filter fields:</p><ul><li><code>ResourceType</code>: Filters by protected resource type. Valid values:<ul><li><code>cvm</code>: CVM instance.</li><li><code>lighthouse</code>: Lighthouse instance.</li><li><code>clb</code>: CLB instance.</li><li><code>eip</code>: EIP.</li><li><code>waf</code>: WAF instance.</li><li><code>teo_l7_domain</code>: EdgeOne domain.</li><li><code>teo_l4_proxy</code>: EdgeOne L4 proxy.</li></ul></li></ul></p>
     */
    public $Filters;

    /**
     * @param string $ProtectionId <p>ID of the protection instance.</p>
     * @param integer $Offset <p>Pagination query offset. Default value: 0.</p>
     * @param integer $Limit <p>Maximum number of results returned by pagination query. Default value: 20. Maximum value: 100.</p>
     * @param array $Filters <p>Filter conditions.<p>The maximum number of elements in the <code>Filters</code> array is 20. If this parameter is not specified, all protected resources under the protection instance are returned.</p><p>Supported filter fields:</p><ul><li><code>ResourceType</code>: Filters by protected resource type. Valid values:<ul><li><code>cvm</code>: CVM instance.</li><li><code>lighthouse</code>: Lighthouse instance.</li><li><code>clb</code>: CLB instance.</li><li><code>eip</code>: EIP.</li><li><code>waf</code>: WAF instance.</li><li><code>teo_l7_domain</code>: EdgeOne domain.</li><li><code>teo_l4_proxy</code>: EdgeOne L4 proxy.</li></ul></li></ul></p>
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
        if (array_key_exists("ProtectionId",$param) and $param["ProtectionId"] !== null) {
            $this->ProtectionId = $param["ProtectionId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new ProtectionFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
