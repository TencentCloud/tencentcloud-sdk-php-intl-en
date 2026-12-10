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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Input parameters for modifying tags.
 *
 * @method integer getTagId() Obtain Tag ID (required). Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags.
 * @method void setTagId(integer $TagId) Set Tag ID (required). Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags.
 * @method string getName() Obtain Tag name (optional; Cannot be modified for system tags with SourceType=1).
 * @method void setName(string $Name) Set Tag name (optional; Cannot be modified for system tags with SourceType=1).
 * @method string getDescription() Obtain Tag description (optional).
 * @method void setDescription(string $Description) Set Tag description (optional).
 * @method integer getControl() Obtain Management status (optional; If not passed, the original value remains unchanged). Valid values: 1-UNCONTROLLED, 2-SYSTEM_CONTROLLED, 3-CUSTOMER_CONTROLLED.
 * @method void setControl(integer $Control) Set Management status (optional; If not passed, the original value remains unchanged). Valid values: 1-UNCONTROLLED, 2-SYSTEM_CONTROLLED, 3-CUSTOMER_CONTROLLED.
 * @method array getTagValues() Obtain List of tag values (optional; Cannot be modified for system tags with SourceType=1). Source of TagValues[].TagValueId: Items[].TagValues[].TagValueId returned by ListTags (0 indicates a new addition).
 * @method void setTagValues(array $TagValues) Set List of tag values (optional; Cannot be modified for system tags with SourceType=1). Source of TagValues[].TagValueId: Items[].TagValues[].TagValueId returned by ListTags (0 indicates a new addition).
 * @method UpdateSecurityTypes getSecurityTypes() Obtain Security specification change (only valid for Type=4 desensitization tags). If not passed, the original value remains unchanged. If SecurityTypes.Values=[] (empty array) is passed, it is explicitly cleared. If a non-empty value is passed, it is overwritten. Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
 * @method void setSecurityTypes(UpdateSecurityTypes $SecurityTypes) Set Security specification change (only valid for Type=4 desensitization tags). If not passed, the original value remains unchanged. If SecurityTypes.Values=[] (empty array) is passed, it is explicitly cleared. If a non-empty value is passed, it is overwritten. Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
 * @method UpdatePolicyAttaching getPolicy() Obtain Desensitization policy association change (only valid for Type=4 desensitization tags). If not passed, the original association remains unchanged. If PolicyId is non-empty, it is associated or replaced. If PolicyId is an empty string, it is unbound. ⚠️ A desensitization tag can be associated with only 1 desensitization policy at a time.
 * @method void setPolicy(UpdatePolicyAttaching $Policy) Set Desensitization policy association change (only valid for Type=4 desensitization tags). If not passed, the original association remains unchanged. If PolicyId is non-empty, it is associated or replaced. If PolicyId is an empty string, it is unbound. ⚠️ A desensitization tag can be associated with only 1 desensitization policy at a time.
 */
class UpdateTagInfo extends AbstractModel
{
    /**
     * @var integer Tag ID (required). Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags.
     */
    public $TagId;

    /**
     * @var string Tag name (optional; Cannot be modified for system tags with SourceType=1).
     */
    public $Name;

    /**
     * @var string Tag description (optional).
     */
    public $Description;

    /**
     * @var integer Management status (optional; If not passed, the original value remains unchanged). Valid values: 1-UNCONTROLLED, 2-SYSTEM_CONTROLLED, 3-CUSTOMER_CONTROLLED.
     */
    public $Control;

    /**
     * @var array List of tag values (optional; Cannot be modified for system tags with SourceType=1). Source of TagValues[].TagValueId: Items[].TagValues[].TagValueId returned by ListTags (0 indicates a new addition).
     */
    public $TagValues;

    /**
     * @var UpdateSecurityTypes Security specification change (only valid for Type=4 desensitization tags). If not passed, the original value remains unchanged. If SecurityTypes.Values=[] (empty array) is passed, it is explicitly cleared. If a non-empty value is passed, it is overwritten. Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
     */
    public $SecurityTypes;

    /**
     * @var UpdatePolicyAttaching Desensitization policy association change (only valid for Type=4 desensitization tags). If not passed, the original association remains unchanged. If PolicyId is non-empty, it is associated or replaced. If PolicyId is an empty string, it is unbound. ⚠️ A desensitization tag can be associated with only 1 desensitization policy at a time.
     */
    public $Policy;

    /**
     * @param integer $TagId Tag ID (required). Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags.
     * @param string $Name Tag name (optional; Cannot be modified for system tags with SourceType=1).
     * @param string $Description Tag description (optional).
     * @param integer $Control Management status (optional; If not passed, the original value remains unchanged). Valid values: 1-UNCONTROLLED, 2-SYSTEM_CONTROLLED, 3-CUSTOMER_CONTROLLED.
     * @param array $TagValues List of tag values (optional; Cannot be modified for system tags with SourceType=1). Source of TagValues[].TagValueId: Items[].TagValues[].TagValueId returned by ListTags (0 indicates a new addition).
     * @param UpdateSecurityTypes $SecurityTypes Security specification change (only valid for Type=4 desensitization tags). If not passed, the original value remains unchanged. If SecurityTypes.Values=[] (empty array) is passed, it is explicitly cleared. If a non-empty value is passed, it is overwritten. Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
     * @param UpdatePolicyAttaching $Policy Desensitization policy association change (only valid for Type=4 desensitization tags). If not passed, the original association remains unchanged. If PolicyId is non-empty, it is associated or replaced. If PolicyId is an empty string, it is unbound. ⚠️ A desensitization tag can be associated with only 1 desensitization policy at a time.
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
        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Control",$param) and $param["Control"] !== null) {
            $this->Control = $param["Control"];
        }

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new UpdateTagValueInfo();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }

        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = new UpdateSecurityTypes();
            $this->SecurityTypes->deserialize($param["SecurityTypes"]);
        }

        if (array_key_exists("Policy",$param) and $param["Policy"] !== null) {
            $this->Policy = new UpdatePolicyAttaching();
            $this->Policy->deserialize($param["Policy"]);
        }
    }
}
