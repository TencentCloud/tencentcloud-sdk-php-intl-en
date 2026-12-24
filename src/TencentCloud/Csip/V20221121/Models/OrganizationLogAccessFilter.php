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
 * Log ingestion filtering and pagination for organization members. If not specified, Offset is 0 and Limit is 100.
 *
 * @method array getFilters() Obtain <p>Filter conditions. Unrecognized fields are ignored.</p>
 * @method void setFilters(array $Filters) Set <p>Filter conditions. Unrecognized fields are ignored.</p>
 * @method integer getOffset() Obtain <p>Offset. If not specified, the value is 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset. If not specified, the value is 0.</p>
 * @method integer getLimit() Obtain <p>Number of returned results. If not specified or set to 0, 100 results are returned.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of returned results. If not specified or set to 0, 100 results are returned.</p>
 */
class OrganizationLogAccessFilter extends AbstractModel
{
    /**
     * @var array <p>Filter conditions. Unrecognized fields are ignored.</p>
     */
    public $Filters;

    /**
     * @var integer <p>Offset. If not specified, the value is 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Number of returned results. If not specified or set to 0, 100 results are returned.</p>
     */
    public $Limit;

    /**
     * @param array $Filters <p>Filter conditions. Unrecognized fields are ignored.</p>
     * @param integer $Offset <p>Offset. If not specified, the value is 0.</p>
     * @param integer $Limit <p>Number of returned results. If not specified or set to 0, 100 results are returned.</p>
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
        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new OrganizationLogAccessFilterItem();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
