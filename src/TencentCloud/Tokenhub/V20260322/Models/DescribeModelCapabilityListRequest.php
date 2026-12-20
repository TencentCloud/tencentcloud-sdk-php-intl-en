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
 * DescribeModelCapabilityList request structure.
 *
 * @method string getSource() Obtain <p>API source. Value: Model (model plaza), ApiKey (inference service). Default value: Model.</p>
 * @method void setSource(string $Source) Set <p>API source. Value: Model (model plaza), ApiKey (inference service). Default value: Model.</p>
 * @method string getModelId() Obtain <p>Model ID. If not passed, query all capabilities. If passed, query the capability of the specified model. You can obtain it through the DescribeModelList API.</p>
 * @method void setModelId(string $ModelId) Set <p>Model ID. If not passed, query all capabilities. If passed, query the capability of the specified model. You can obtain it through the DescribeModelList API.</p>
 * @method integer getLimit() Obtain <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
 * @method integer getOffset() Obtain <p>Offset. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset. Default value: 0.</p>
 * @method array getFilters() Obtain <p>Filter criteria list. Supported filter field: CapabilityName.</p>
 * @method void setFilters(array $Filters) Set <p>Filter criteria list. Supported filter field: CapabilityName.</p>
 * @method array getSorts() Obtain <p>Sorting criteria list.</p>
 * @method void setSorts(array $Sorts) Set <p>Sorting criteria list.</p>
 */
class DescribeModelCapabilityListRequest extends AbstractModel
{
    /**
     * @var string <p>API source. Value: Model (model plaza), ApiKey (inference service). Default value: Model.</p>
     */
    public $Source;

    /**
     * @var string <p>Model ID. If not passed, query all capabilities. If passed, query the capability of the specified model. You can obtain it through the DescribeModelList API.</p>
     */
    public $ModelId;

    /**
     * @var integer <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Offset. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var array <p>Filter criteria list. Supported filter field: CapabilityName.</p>
     */
    public $Filters;

    /**
     * @var array <p>Sorting criteria list.</p>
     */
    public $Sorts;

    /**
     * @param string $Source <p>API source. Value: Model (model plaza), ApiKey (inference service). Default value: Model.</p>
     * @param string $ModelId <p>Model ID. If not passed, query all capabilities. If passed, query the capability of the specified model. You can obtain it through the DescribeModelList API.</p>
     * @param integer $Limit <p>Number of returned results. Default value: 20. Maximum value: 100.</p>
     * @param integer $Offset <p>Offset. Default value: 0.</p>
     * @param array $Filters <p>Filter criteria list. Supported filter field: CapabilityName.</p>
     * @param array $Sorts <p>Sorting criteria list.</p>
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
        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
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
