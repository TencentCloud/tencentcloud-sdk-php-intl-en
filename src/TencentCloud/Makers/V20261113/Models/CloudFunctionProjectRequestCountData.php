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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Response body of cloud function and Agent request counts aggregated by project
 *
 * @method string getSite() Obtain <p>Site region. Valid values: mainland and intl.</p>
 * @method void setSite(string $Site) Set <p>Site region. Valid values: mainland and intl.</p>
 * @method CloudFunctionProjectRequestCountScope getScope() Obtain <p>Query scope.</p>
 * @method void setScope(CloudFunctionProjectRequestCountScope $Scope) Set <p>Query scope.</p>
 * @method integer getStartTime() Obtain <p>Aligned query start UTC timestamp in milliseconds.</p>
 * @method void setStartTime(integer $StartTime) Set <p>Aligned query start UTC timestamp in milliseconds.</p>
 * @method integer getEndTime() Obtain <p>Aligned query end UTC timestamp in milliseconds.</p>
 * @method void setEndTime(integer $EndTime) Set <p>Aligned query end UTC timestamp in milliseconds.</p>
 * @method array getItems() Obtain <p>List of projects sorted by request count in descending order, with a maximum of 1,000 entries.</p>
 * @method void setItems(array $Items) Set <p>List of projects sorted by request count in descending order, with a maximum of 1,000 entries.</p>
 */
class CloudFunctionProjectRequestCountData extends AbstractModel
{
    /**
     * @var string <p>Site region. Valid values: mainland and intl.</p>
     */
    public $Site;

    /**
     * @var CloudFunctionProjectRequestCountScope <p>Query scope.</p>
     */
    public $Scope;

    /**
     * @var integer <p>Aligned query start UTC timestamp in milliseconds.</p>
     */
    public $StartTime;

    /**
     * @var integer <p>Aligned query end UTC timestamp in milliseconds.</p>
     */
    public $EndTime;

    /**
     * @var array <p>List of projects sorted by request count in descending order, with a maximum of 1,000 entries.</p>
     */
    public $Items;

    /**
     * @param string $Site <p>Site region. Valid values: mainland and intl.</p>
     * @param CloudFunctionProjectRequestCountScope $Scope <p>Query scope.</p>
     * @param integer $StartTime <p>Aligned query start UTC timestamp in milliseconds.</p>
     * @param integer $EndTime <p>Aligned query end UTC timestamp in milliseconds.</p>
     * @param array $Items <p>List of projects sorted by request count in descending order, with a maximum of 1,000 entries.</p>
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
        if (array_key_exists("Site",$param) and $param["Site"] !== null) {
            $this->Site = $param["Site"];
        }

        if (array_key_exists("Scope",$param) and $param["Scope"] !== null) {
            $this->Scope = new CloudFunctionProjectRequestCountScope();
            $this->Scope->deserialize($param["Scope"]);
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new CloudFunctionProjectRequestCountItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
