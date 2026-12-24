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
 * Response result of querying the AI gateway model unit price list.
 *
 * @method array getDataList() Obtain <p>List of model unit price configurations.</p>
 * @method void setDataList(array $DataList) Set <p>List of model unit price configurations.</p>
 * @method array getProviderList() Obtain <p>List of suppliers before pagination under the current filter conditions, in ascending order by supplier type.</p>
 * @method void setProviderList(array $ProviderList) Set <p>List of suppliers before pagination under the current filter conditions, in ascending order by supplier type.</p>
 * @method integer getTotalCount() Obtain <p>Total number of records.</p>
 * @method void setTotalCount(integer $TotalCount) Set <p>Total number of records.</p>
 */
class AIGWLLMModelPriceListResult extends AbstractModel
{
    /**
     * @var array <p>List of model unit price configurations.</p>
     */
    public $DataList;

    /**
     * @var array <p>List of suppliers before pagination under the current filter conditions, in ascending order by supplier type.</p>
     */
    public $ProviderList;

    /**
     * @var integer <p>Total number of records.</p>
     */
    public $TotalCount;

    /**
     * @param array $DataList <p>List of model unit price configurations.</p>
     * @param array $ProviderList <p>List of suppliers before pagination under the current filter conditions, in ascending order by supplier type.</p>
     * @param integer $TotalCount <p>Total number of records.</p>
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
                $obj = new AIGWLLMModelPrice();
                $obj->deserialize($value);
                array_push($this->DataList, $obj);
            }
        }

        if (array_key_exists("ProviderList",$param) and $param["ProviderList"] !== null) {
            $this->ProviderList = [];
            foreach ($param["ProviderList"] as $key => $value){
                $obj = new AIGWLLMModelPriceProvider();
                $obj->deserialize($value);
                array_push($this->ProviderList, $obj);
            }
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
