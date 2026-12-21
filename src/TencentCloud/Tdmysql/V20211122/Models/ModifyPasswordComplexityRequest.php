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
namespace TencentCloud\Tdmysql\V20211122\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyPasswordComplexity request structure.
 *
 * @method string getInstanceId() Obtain <p>Instance name.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance name.</p>
 * @method boolean getEnable() Obtain <p>Indicates whether to enable password complexity.</p>
 * @method void setEnable(boolean $Enable) Set <p>Indicates whether to enable password complexity.</p>
 * @method integer getMixedCaseCount() Obtain <p>Minimum number of uppercase and lowercase characters.</p><p>Valid range: [1, 16].</p>
 * @method void setMixedCaseCount(integer $MixedCaseCount) Set <p>Minimum number of uppercase and lowercase characters.</p><p>Valid range: [1, 16].</p>
 * @method integer getNumberCount() Obtain <p>Minimum number of numeric characters.</p><p>Valid range: [1, 16].</p>
 * @method void setNumberCount(integer $NumberCount) Set <p>Minimum number of numeric characters.</p><p>Valid range: [1, 16].</p>
 * @method integer getSpecialCharCount() Obtain <p>Minimum number of special characters.</p><p>Valid range: [1, 16].</p>
 * @method void setSpecialCharCount(integer $SpecialCharCount) Set <p>Minimum number of special characters.</p><p>Valid range: [1, 16].</p>
 * @method integer getLength() Obtain <p>Minimum password length.</p><p>Valid range: [8, 64].</p>
 * @method void setLength(integer $Length) Set <p>Minimum password length.</p><p>Valid range: [8, 64].</p>
 */
class ModifyPasswordComplexityRequest extends AbstractModel
{
    /**
     * @var string <p>Instance name.</p>
     */
    public $InstanceId;

    /**
     * @var boolean <p>Indicates whether to enable password complexity.</p>
     */
    public $Enable;

    /**
     * @var integer <p>Minimum number of uppercase and lowercase characters.</p><p>Valid range: [1, 16].</p>
     */
    public $MixedCaseCount;

    /**
     * @var integer <p>Minimum number of numeric characters.</p><p>Valid range: [1, 16].</p>
     */
    public $NumberCount;

    /**
     * @var integer <p>Minimum number of special characters.</p><p>Valid range: [1, 16].</p>
     */
    public $SpecialCharCount;

    /**
     * @var integer <p>Minimum password length.</p><p>Valid range: [8, 64].</p>
     */
    public $Length;

    /**
     * @param string $InstanceId <p>Instance name.</p>
     * @param boolean $Enable <p>Indicates whether to enable password complexity.</p>
     * @param integer $MixedCaseCount <p>Minimum number of uppercase and lowercase characters.</p><p>Valid range: [1, 16].</p>
     * @param integer $NumberCount <p>Minimum number of numeric characters.</p><p>Valid range: [1, 16].</p>
     * @param integer $SpecialCharCount <p>Minimum number of special characters.</p><p>Valid range: [1, 16].</p>
     * @param integer $Length <p>Minimum password length.</p><p>Valid range: [8, 64].</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("MixedCaseCount",$param) and $param["MixedCaseCount"] !== null) {
            $this->MixedCaseCount = $param["MixedCaseCount"];
        }

        if (array_key_exists("NumberCount",$param) and $param["NumberCount"] !== null) {
            $this->NumberCount = $param["NumberCount"];
        }

        if (array_key_exists("SpecialCharCount",$param) and $param["SpecialCharCount"] !== null) {
            $this->SpecialCharCount = $param["SpecialCharCount"];
        }

        if (array_key_exists("Length",$param) and $param["Length"] !== null) {
            $this->Length = $param["Length"];
        }
    }
}
