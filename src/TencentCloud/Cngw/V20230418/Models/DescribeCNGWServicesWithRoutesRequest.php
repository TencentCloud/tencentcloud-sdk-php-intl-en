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
 * DescribeCNGWServicesWithRoutes request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway ID.</p>
 * @method integer getLimit() Obtain <p>Number of items in the list.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items in the list.</p>
 * @method integer getOffset() Obtain <p>List offset.</p>
 * @method void setOffset(integer $Offset) Set <p>List offset.</p>
 * @method array getFilters() Obtain <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filters: name and upstreamType.</p>
 * @method void setFilters(array $Filters) Set <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filters: name and upstreamType.</p>
 */
class DescribeCNGWServicesWithRoutesRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway ID.</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>Number of items in the list.</p>
     */
    public $Limit;

    /**
     * @var integer <p>List offset.</p>
     */
    public $Offset;

    /**
     * @var array <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filters: name and upstreamType.</p>
     */
    public $Filters;

    /**
     * @param string $GatewayId <p>Gateway ID.</p>
     * @param integer $Limit <p>Number of items in the list.</p>
     * @param integer $Offset <p>List offset.</p>
     * @param array $Filters <p>Filtering criteria. Multiple filtering criteria are combined with an AND relationship. Supported filters: name and upstreamType.</p>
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

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new ListFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }
    }
}
