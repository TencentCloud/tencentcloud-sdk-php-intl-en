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
namespace TencentCloud\Tcsas\V20250106\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Response of the detailed superapp report data query.
 *
 * @method array getDataList() Obtain <p>List of daily report data.</p>
 * @method void setDataList(array $DataList) Set <p>List of daily report data.</p>
 * @method integer getTotalCount() Obtain <p>Total number of entries.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of entries.</p>
 */
class DescribeAppReportDetailRes extends AbstractModel
{
    /**
     * @var array <p>List of daily report data.</p>
     */
    public $DataList;

    /**
     * @var integer <p>Total number of entries.</p>
     */
    public $TotalCount;

    /**
     * @param array $DataList <p>List of daily report data.</p>
     * @param integer $TotalCount <p>Total number of entries.</p>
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
        if (array_key_exists("DataList",$param) and $param["DataList"] !== null) {
            $this->DataList = [];
            foreach ($param["DataList"] as $key => $value){
                $obj = new DescribeAppReportDetailedData();
                $obj->deserialize($value);
                array_push($this->DataList, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
