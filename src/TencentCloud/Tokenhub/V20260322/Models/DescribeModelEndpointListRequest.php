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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeModelEndpointList request structure.
 *
 * @method integer getOffset() Obtain <p>Offset, starts from 0. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset, starts from 0. Default value: 0.</p>
 * @method integer getLimit() Obtain <p>Number of results per page. Default value: 20. Maximum value: 100.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of results per page. Default value: 20. Maximum value: 100.</p>
 * @method array getFilters() Obtain <p>Filter criteria list. Supported filter fields: Status (status, parameter value ACTIVE/INACTIVE), ChargeType (billing mode, parameter value FREE/TOKEN), RequestSource (create source, parameter value MC/GW), ModelName (model name), ModelId (model ID), PaymentEnabled (whether postpaid mode is enabled, parameter value true/false).</p>
 * @method void setFilters(array $Filters) Set <p>Filter criteria list. Supported filter fields: Status (status, parameter value ACTIVE/INACTIVE), ChargeType (billing mode, parameter value FREE/TOKEN), RequestSource (create source, parameter value MC/GW), ModelName (model name), ModelId (model ID), PaymentEnabled (whether postpaid mode is enabled, parameter value true/false).</p>
 * @method array getSorts() Obtain <p>List of sorting conditions. Supported sorting fields: CreatedTime, UpdatedTime. The default sorting rule is used when not specified.</p>
 * @method void setSorts(array $Sorts) Set <p>List of sorting conditions. Supported sorting fields: CreatedTime, UpdatedTime. The default sorting rule is used when not specified.</p>
 */
class DescribeModelEndpointListRequest extends AbstractModel
{
    /**
     * @var integer <p>Offset, starts from 0. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Number of results per page. Default value: 20. Maximum value: 100.</p>
     */
    public $Limit;

    /**
     * @var array <p>Filter criteria list. Supported filter fields: Status (status, parameter value ACTIVE/INACTIVE), ChargeType (billing mode, parameter value FREE/TOKEN), RequestSource (create source, parameter value MC/GW), ModelName (model name), ModelId (model ID), PaymentEnabled (whether postpaid mode is enabled, parameter value true/false).</p>
     */
    public $Filters;

    /**
     * @var array <p>List of sorting conditions. Supported sorting fields: CreatedTime, UpdatedTime. The default sorting rule is used when not specified.</p>
     */
    public $Sorts;

    /**
     * @param integer $Offset <p>Offset, starts from 0. Default value: 0.</p>
     * @param integer $Limit <p>Number of results per page. Default value: 20. Maximum value: 100.</p>
     * @param array $Filters <p>Filter criteria list. Supported filter fields: Status (status, parameter value ACTIVE/INACTIVE), ChargeType (billing mode, parameter value FREE/TOKEN), RequestSource (create source, parameter value MC/GW), ModelName (model name), ModelId (model ID), PaymentEnabled (whether postpaid mode is enabled, parameter value true/false).</p>
     * @param array $Sorts <p>List of sorting conditions. Supported sorting fields: CreatedTime, UpdatedTime. The default sorting rule is used when not specified.</p>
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
        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new RequestFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Sorts",$param) and $param["Sorts"] !== null) {
            $this->Sorts = [];
            foreach ($param["Sorts"] as $key => $value){
                $obj = new RequestSort();
                $obj->deserialize($value);
                array_push($this->Sorts, $obj);
            }
        }
    }
}
