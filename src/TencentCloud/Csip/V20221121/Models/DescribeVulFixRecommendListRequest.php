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
 * DescribeVulFixRecommendList request structure.
 *
 * @method array getVulIds() Obtain <p>List of vulnerability IDs to be fixed. Recommendations are provided only when one vulnerability ID is passed in.</p>
 * @method void setVulIds(array $VulIds) Set <p>List of vulnerability IDs to be fixed. Recommendations are provided only when one vulnerability ID is passed in.</p>
 * @method array getInstanceIds() Obtain <p>List of host instance IDs selected by the user in the fix dialog box.<br>Recommendations are strictly limited to these assets.<br>Value range: [1, 500]. Exceeding this range returns a parameter error.</p>
 * @method void setInstanceIds(array $InstanceIds) Set <p>List of host instance IDs selected by the user in the fix dialog box.<br>Recommendations are strictly limited to these assets.<br>Value range: [1, 500]. Exceeding this range returns a parameter error.</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method integer getOffset() Obtain <p>Pagination offset.<br>Value range: [0, +∞).<br>Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset.<br>Value range: [0, +∞).<br>Default value: 0.</p>
 * @method integer getLimit() Obtain <p>Number of returned items per page.<br>Value range: [1, 100].<br>Default value: 10.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of returned items per page.<br>Value range: [1, 100].<br>Default value: 10.</p>
 */
class DescribeVulFixRecommendListRequest extends AbstractModel
{
    /**
     * @var array <p>List of vulnerability IDs to be fixed. Recommendations are provided only when one vulnerability ID is passed in.</p>
     */
    public $VulIds;

    /**
     * @var array <p>List of host instance IDs selected by the user in the fix dialog box.<br>Recommendations are strictly limited to these assets.<br>Value range: [1, 500]. Exceeding this range returns a parameter error.</p>
     */
    public $InstanceIds;

    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Pagination offset.<br>Value range: [0, +∞).<br>Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Number of returned items per page.<br>Value range: [1, 100].<br>Default value: 10.</p>
     */
    public $Limit;

    /**
     * @param array $VulIds <p>List of vulnerability IDs to be fixed. Recommendations are provided only when one vulnerability ID is passed in.</p>
     * @param array $InstanceIds <p>List of host instance IDs selected by the user in the fix dialog box.<br>Recommendations are strictly limited to these assets.<br>Value range: [1, 500]. Exceeding this range returns a parameter error.</p>
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param integer $Offset <p>Pagination offset.<br>Value range: [0, +∞).<br>Default value: 0.</p>
     * @param integer $Limit <p>Number of returned items per page.<br>Value range: [1, 100].<br>Default value: 10.</p>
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
        if (array_key_exists("VulIds",$param) and $param["VulIds"] !== null) {
            $this->VulIds = $param["VulIds"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
