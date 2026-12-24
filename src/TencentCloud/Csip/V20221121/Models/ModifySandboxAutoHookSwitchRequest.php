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
 * ModifySandboxAutoHookSwitch request structure.
 *
 * @method boolean getEnable() Obtain <p>Whether to deliver the configuration for enabling the hook.<br>true: Enable<br>false: Disable</p>
 * @method void setEnable(boolean $Enable) Set <p>Whether to deliver the configuration for enabling the hook.<br>true: Enable<br>false: Disable</p>
 * @method array getMemberId() Obtain <p>Member id of the organization account</p>
 * @method void setMemberId(array $MemberId) Set <p>Member id of the organization account</p>
 * @method array getInstanceIDs() Obtain <p>List of target host instance IDs. If this parameter is left empty, all AI Agent hosts under the current account are selected.<br>Input limit: Up to 1,000 elements, and no element can be an empty string.</p>
 * @method void setInstanceIDs(array $InstanceIDs) Set <p>List of target host instance IDs. If this parameter is left empty, all AI Agent hosts under the current account are selected.<br>Input limit: Up to 1,000 elements, and no element can be an empty string.</p>
 */
class ModifySandboxAutoHookSwitchRequest extends AbstractModel
{
    /**
     * @var boolean <p>Whether to deliver the configuration for enabling the hook.<br>true: Enable<br>false: Disable</p>
     */
    public $Enable;

    /**
     * @var array <p>Member id of the organization account</p>
     */
    public $MemberId;

    /**
     * @var array <p>List of target host instance IDs. If this parameter is left empty, all AI Agent hosts under the current account are selected.<br>Input limit: Up to 1,000 elements, and no element can be an empty string.</p>
     */
    public $InstanceIDs;

    /**
     * @param boolean $Enable <p>Whether to deliver the configuration for enabling the hook.<br>true: Enable<br>false: Disable</p>
     * @param array $MemberId <p>Member id of the organization account</p>
     * @param array $InstanceIDs <p>List of target host instance IDs. If this parameter is left empty, all AI Agent hosts under the current account are selected.<br>Input limit: Up to 1,000 elements, and no element can be an empty string.</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("InstanceIDs",$param) and $param["InstanceIDs"] !== null) {
            $this->InstanceIDs = $param["InstanceIDs"];
        }
    }
}
