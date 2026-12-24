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
 * Cloud resource configuration check single remediation category trend
 *
 * @method string getClassify() Obtain <p>Remediation category</p>
 * @method void setClassify(string $Classify) Set <p>Remediation category</p>
 * @method string getClassifyName() Obtain <p>Category name.</p>
 * @method void setClassifyName(string $ClassifyName) Set <p>Category name.</p>
 * @method array getTrendList() Obtain <p>Trend statistics item.</p>
 * @method void setTrendList(array $TrendList) Set <p>Trend statistics item.</p>
 */
class CFGRiskClassifyTrendItem extends AbstractModel
{
    /**
     * @var string <p>Remediation category</p>
     */
    public $Classify;

    /**
     * @var string <p>Category name.</p>
     */
    public $ClassifyName;

    /**
     * @var array <p>Trend statistics item.</p>
     */
    public $TrendList;

    /**
     * @param string $Classify <p>Remediation category</p>
     * @param string $ClassifyName <p>Category name.</p>
     * @param array $TrendList <p>Trend statistics item.</p>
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
        if (array_key_exists("Classify",$param) and $param["Classify"] !== null) {
            $this->Classify = $param["Classify"];
        }

        if (array_key_exists("ClassifyName",$param) and $param["ClassifyName"] !== null) {
            $this->ClassifyName = $param["ClassifyName"];
        }

        if (array_key_exists("TrendList",$param) and $param["TrendList"] !== null) {
            $this->TrendList = [];
            foreach ($param["TrendList"] as $key => $value){
                $obj = new CFGRiskTrendPoint();
                $obj->deserialize($value);
                array_push($this->TrendList, $obj);
            }
        }
    }
}
