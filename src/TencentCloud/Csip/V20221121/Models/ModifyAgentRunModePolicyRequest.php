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
 * ModifyAgentRunModePolicy request structure.
 *
 * @method array getMemberId() Obtain <p>Member id of the organization account</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account</p>
 * @method CsipRunModeCustomPolicyInput getCustomPolicy() Obtain <p>Custom runtime parameters. If omitted, no update is performed.</p>
 * @method void setCustomPolicy(CsipRunModeCustomPolicyInput $CustomPolicy) Set <p>Custom runtime parameters. If omitted, no update is performed.</p>
 * @method array getAddAdvanceModeInstanceIDs() Obtain <p>ID of the instance to add to security-first machines</p>
 * @method void setAddAdvanceModeInstanceIDs(array $AddAdvanceModeInstanceIDs) Set <p>ID of the instance to add to security-first machines</p>
 * @method array getDelAdvanceModeInstanceIDs() Obtain <p>ID of the instance to remove from security-first machines</p>
 * @method void setDelAdvanceModeInstanceIDs(array $DelAdvanceModeInstanceIDs) Set <p>ID of the instance to remove from security-first machines</p>
 * @method array getAddCustomModeInstanceIDs() Obtain <p>ID of the instance to add to custom machines</p>
 * @method void setAddCustomModeInstanceIDs(array $AddCustomModeInstanceIDs) Set <p>ID of the instance to add to custom machines</p>
 * @method array getDelCustomModeInstanceIDs() Obtain <p>ID of the instance to remove from custom machines</p>
 * @method void setDelCustomModeInstanceIDs(array $DelCustomModeInstanceIDs) Set <p>ID of the instance to remove from custom machines</p>
 */
class ModifyAgentRunModePolicyRequest extends AbstractModel
{
    /**
     * @var array <p>Member id of the organization account</p>
     */
    public $MemberId;

    /**
     * @var CsipRunModeCustomPolicyInput <p>Custom runtime parameters. If omitted, no update is performed.</p>
     */
    public $CustomPolicy;

    /**
     * @var array <p>ID of the instance to add to security-first machines</p>
     */
    public $AddAdvanceModeInstanceIDs;

    /**
     * @var array <p>ID of the instance to remove from security-first machines</p>
     */
    public $DelAdvanceModeInstanceIDs;

    /**
     * @var array <p>ID of the instance to add to custom machines</p>
     */
    public $AddCustomModeInstanceIDs;

    /**
     * @var array <p>ID of the instance to remove from custom machines</p>
     */
    public $DelCustomModeInstanceIDs;

    /**
     * @param array $MemberId <p>Member id of the organization account</p>
     * @param CsipRunModeCustomPolicyInput $CustomPolicy <p>Custom runtime parameters. If omitted, no update is performed.</p>
     * @param array $AddAdvanceModeInstanceIDs <p>ID of the instance to add to security-first machines</p>
     * @param array $DelAdvanceModeInstanceIDs <p>ID of the instance to remove from security-first machines</p>
     * @param array $AddCustomModeInstanceIDs <p>ID of the instance to add to custom machines</p>
     * @param array $DelCustomModeInstanceIDs <p>ID of the instance to remove from custom machines</p>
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

        if (array_key_exists("CustomPolicy",$param) and $param["CustomPolicy"] !== null) {
            $this->CustomPolicy = new CsipRunModeCustomPolicyInput();
            $this->CustomPolicy->deserialize($param["CustomPolicy"]);
        }

        if (array_key_exists("AddAdvanceModeInstanceIDs",$param) and $param["AddAdvanceModeInstanceIDs"] !== null) {
            $this->AddAdvanceModeInstanceIDs = $param["AddAdvanceModeInstanceIDs"];
        }

        if (array_key_exists("DelAdvanceModeInstanceIDs",$param) and $param["DelAdvanceModeInstanceIDs"] !== null) {
            $this->DelAdvanceModeInstanceIDs = $param["DelAdvanceModeInstanceIDs"];
        }

        if (array_key_exists("AddCustomModeInstanceIDs",$param) and $param["AddCustomModeInstanceIDs"] !== null) {
            $this->AddCustomModeInstanceIDs = $param["AddCustomModeInstanceIDs"];
        }

        if (array_key_exists("DelCustomModeInstanceIDs",$param) and $param["DelCustomModeInstanceIDs"] !== null) {
            $this->DelCustomModeInstanceIDs = $param["DelCustomModeInstanceIDs"];
        }
    }
}
