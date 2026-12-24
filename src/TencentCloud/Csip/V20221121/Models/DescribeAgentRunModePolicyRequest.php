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
 * DescribeAgentRunModePolicy request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account.</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account.</p>
 * @method integer getAdvanceOffset() Obtain <p>Security-first offset. Default value: 0.</p>
 * @method void setAdvanceOffset(integer $AdvanceOffset) Set <p>Security-first offset. Default value: 0.</p>
 * @method integer getAdvanceLimit() Obtain <p>Security-first page size. Default value: 20. Maximum value: 100.</p>
 * @method void setAdvanceLimit(integer $AdvanceLimit) Set <p>Security-first page size. Default value: 20. Maximum value: 100.</p>
 * @method string getAdvanceKeyword() Obtain <p>Fuzzy search by instance ID, instance name, private IP, or public IP of security-first machines.</p>
 * @method void setAdvanceKeyword(string $AdvanceKeyword) Set <p>Fuzzy search by instance ID, instance name, private IP, or public IP of security-first machines.</p>
 * @method integer getCustomOffset() Obtain <p>Custom offset. Default value: 0.</p>
 * @method void setCustomOffset(integer $CustomOffset) Set <p>Custom offset. Default value: 0.</p>
 * @method integer getCustomLimit() Obtain <p>Custom page size. Default value: 20. Maximum value: 100.</p>
 * @method void setCustomLimit(integer $CustomLimit) Set <p>Custom page size. Default value: 20. Maximum value: 100.</p>
 * @method string getCustomKeyword() Obtain <p>Fuzzy search by instance ID, instance name, private IP, or public IP of custom machines.</p>
 * @method void setCustomKeyword(string $CustomKeyword) Set <p>Fuzzy search by instance ID, instance name, private IP, or public IP of custom machines.</p>
 * @method integer getBasicOffset() Obtain <p>Business-first offset. Default value: 0.</p>
 * @method void setBasicOffset(integer $BasicOffset) Set <p>Business-first offset. Default value: 0.</p>
 * @method integer getBasicLimit() Obtain <p>Business-first page size. Default value: 20. Maximum value: 100.</p>
 * @method void setBasicLimit(integer $BasicLimit) Set <p>Business-first page size. Default value: 20. Maximum value: 100.</p>
 * @method array getBasicFilters() Obtain <p>Array of Filter conditions (Multiple filters are combined with AND; multiple Values within a Filter are combined with OR).</p>
 * @method void setBasicFilters(array $BasicFilters) Set <p>Array of Filter conditions (Multiple filters are combined with AND; multiple Values within a Filter are combined with OR).</p>
 */
class DescribeAgentRunModePolicyRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account.</p>
     */
    public $MemberId;

    /**
     * @var integer <p>Security-first offset. Default value: 0.</p>
     */
    public $AdvanceOffset;

    /**
     * @var integer <p>Security-first page size. Default value: 20. Maximum value: 100.</p>
     */
    public $AdvanceLimit;

    /**
     * @var string <p>Fuzzy search by instance ID, instance name, private IP, or public IP of security-first machines.</p>
     */
    public $AdvanceKeyword;

    /**
     * @var integer <p>Custom offset. Default value: 0.</p>
     */
    public $CustomOffset;

    /**
     * @var integer <p>Custom page size. Default value: 20. Maximum value: 100.</p>
     */
    public $CustomLimit;

    /**
     * @var string <p>Fuzzy search by instance ID, instance name, private IP, or public IP of custom machines.</p>
     */
    public $CustomKeyword;

    /**
     * @var integer <p>Business-first offset. Default value: 0.</p>
     */
    public $BasicOffset;

    /**
     * @var integer <p>Business-first page size. Default value: 20. Maximum value: 100.</p>
     */
    public $BasicLimit;

    /**
     * @var array <p>Array of Filter conditions (Multiple filters are combined with AND; multiple Values within a Filter are combined with OR).</p>
     */
    public $BasicFilters;

    /**
     * @param array $MemberId <p>Member id of the organization account.</p>
     * @param integer $AdvanceOffset <p>Security-first offset. Default value: 0.</p>
     * @param integer $AdvanceLimit <p>Security-first page size. Default value: 20. Maximum value: 100.</p>
     * @param string $AdvanceKeyword <p>Fuzzy search by instance ID, instance name, private IP, or public IP of security-first machines.</p>
     * @param integer $CustomOffset <p>Custom offset. Default value: 0.</p>
     * @param integer $CustomLimit <p>Custom page size. Default value: 20. Maximum value: 100.</p>
     * @param string $CustomKeyword <p>Fuzzy search by instance ID, instance name, private IP, or public IP of custom machines.</p>
     * @param integer $BasicOffset <p>Business-first offset. Default value: 0.</p>
     * @param integer $BasicLimit <p>Business-first page size. Default value: 20. Maximum value: 100.</p>
     * @param array $BasicFilters <p>Array of Filter conditions (Multiple filters are combined with AND; multiple Values within a Filter are combined with OR).</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("AdvanceOffset",$param) and $param["AdvanceOffset"] !== null) {
            $this->AdvanceOffset = $param["AdvanceOffset"];
        }

        if (array_key_exists("AdvanceLimit",$param) and $param["AdvanceLimit"] !== null) {
            $this->AdvanceLimit = $param["AdvanceLimit"];
        }

        if (array_key_exists("AdvanceKeyword",$param) and $param["AdvanceKeyword"] !== null) {
            $this->AdvanceKeyword = $param["AdvanceKeyword"];
        }

        if (array_key_exists("CustomOffset",$param) and $param["CustomOffset"] !== null) {
            $this->CustomOffset = $param["CustomOffset"];
        }

        if (array_key_exists("CustomLimit",$param) and $param["CustomLimit"] !== null) {
            $this->CustomLimit = $param["CustomLimit"];
        }

        if (array_key_exists("CustomKeyword",$param) and $param["CustomKeyword"] !== null) {
            $this->CustomKeyword = $param["CustomKeyword"];
        }

        if (array_key_exists("BasicOffset",$param) and $param["BasicOffset"] !== null) {
            $this->BasicOffset = $param["BasicOffset"];
        }

        if (array_key_exists("BasicLimit",$param) and $param["BasicLimit"] !== null) {
            $this->BasicLimit = $param["BasicLimit"];
        }

        if (array_key_exists("BasicFilters",$param) and $param["BasicFilters"] !== null) {
            $this->BasicFilters = [];
            foreach ($param["BasicFilters"] as $key => $value){
                $obj = new Filters();
                $obj->deserialize($value);
                array_push($this->BasicFilters, $obj);
            }
        }
    }
}
