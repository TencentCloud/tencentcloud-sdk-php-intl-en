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
 * Tag creation input parameter (an element of the Tags list in the CreateTags API).
 *
 * @method string getName() Obtain <p>Tag name (required, up to 255 characters).</p>
 * @method void setName(string $Name) Set <p>Tag name (required, up to 255 characters).</p>
 * @method string getDescription() Obtain <p>Tag description (optional, up to 1,000 characters).</p>
 * @method void setDescription(string $Description) Set <p>Tag description (optional, up to 1,000 characters).</p>
 * @method integer getControl() Obtain <p>Management status (optional, default: 1, unmanaged).</p><p>Valid values:</p><ul><li>1: UNCONTROLLED: unmanaged</li><li>2: SYSTEM_CONTROLLED: system-defined and managed</li><li>3: CUSTOMER_CONTROLLED: user-defined and managed</li></ul>
 * @method void setControl(integer $Control) Set <p>Management status (optional, default: 1, unmanaged).</p><p>Valid values:</p><ul><li>1: UNCONTROLLED: unmanaged</li><li>2: SYSTEM_CONTROLLED: system-defined and managed</li><li>3: CUSTOMER_CONTROLLED: user-defined and managed</li></ul>
 * @method array getTagValues() Obtain <p>List of tag values (optional). This parameter is optional when Type=4 (desensitization tag).</p>
 * @method void setTagValues(array $TagValues) Set <p>List of tag values (optional). This parameter is optional when Type=4 (desensitization tag).</p>
 * @method integer getType() Obtain <p>Tag type.</p><p>Valid values:</p><ul><li>1: Governance tag</li><li>2: Custom tag</li><li>3: Attribute tag</li><li>4: Desensitization tag</li></ul>
 * @method void setType(integer $Type) Set <p>Tag type.</p><p>Valid values:</p><ul><li>1: Governance tag</li><li>2: Custom tag</li><li>3: Attribute tag</li><li>4: Desensitization tag</li></ul>
 * @method integer getSourceType() Obtain <p>Tag source type.</p><p>Valid values:</p><ul><li>1: System tag</li><li>2: Custom tag</li></ul>
 * @method void setSourceType(integer $SourceType) Set <p>Tag source type.</p><p>Valid values:</p><ul><li>1: System tag</li><li>2: Custom tag</li></ul>
 * @method array getSecurityTypes() Obtain <p>List of security compliance types. This parameter is valid only for desensitization tags (Type=4).</p><p>Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.</p>
 * @method void setSecurityTypes(array $SecurityTypes) Set <p>List of security compliance types. This parameter is valid only for desensitization tags (Type=4).</p><p>Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.</p>
 * @method string getPolicyId() Obtain <p>ID of the associated desensitization policy. This parameter is valid only when Type=4 (desensitization tag), and can be empty. An empty string indicates that no policy is associated and only the tag is created.</p>
 * @method void setPolicyId(string $PolicyId) Set <p>ID of the associated desensitization policy. This parameter is valid only when Type=4 (desensitization tag), and can be empty. An empty string indicates that no policy is associated and only the tag is created.</p>
 * @method string getPolicyBindingWorkspaceId() Obtain <p>Workspace ID of the associated caller. This parameter is valid only when PolicyId is not empty.</p>
 * @method void setPolicyBindingWorkspaceId(string $PolicyBindingWorkspaceId) Set <p>Workspace ID of the associated caller. This parameter is valid only when PolicyId is not empty.</p>
 */
class CreateTagInfo extends AbstractModel
{
    /**
     * @var string <p>Tag name (required, up to 255 characters).</p>
     */
    public $Name;

    /**
     * @var string <p>Tag description (optional, up to 1,000 characters).</p>
     */
    public $Description;

    /**
     * @var integer <p>Management status (optional, default: 1, unmanaged).</p><p>Valid values:</p><ul><li>1: UNCONTROLLED: unmanaged</li><li>2: SYSTEM_CONTROLLED: system-defined and managed</li><li>3: CUSTOMER_CONTROLLED: user-defined and managed</li></ul>
     */
    public $Control;

    /**
     * @var array <p>List of tag values (optional). This parameter is optional when Type=4 (desensitization tag).</p>
     */
    public $TagValues;

    /**
     * @var integer <p>Tag type.</p><p>Valid values:</p><ul><li>1: Governance tag</li><li>2: Custom tag</li><li>3: Attribute tag</li><li>4: Desensitization tag</li></ul>
     */
    public $Type;

    /**
     * @var integer <p>Tag source type.</p><p>Valid values:</p><ul><li>1: System tag</li><li>2: Custom tag</li></ul>
     */
    public $SourceType;

    /**
     * @var array <p>List of security compliance types. This parameter is valid only for desensitization tags (Type=4).</p><p>Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.</p>
     */
    public $SecurityTypes;

    /**
     * @var string <p>ID of the associated desensitization policy. This parameter is valid only when Type=4 (desensitization tag), and can be empty. An empty string indicates that no policy is associated and only the tag is created.</p>
     */
    public $PolicyId;

    /**
     * @var string <p>Workspace ID of the associated caller. This parameter is valid only when PolicyId is not empty.</p>
     */
    public $PolicyBindingWorkspaceId;

    /**
     * @param string $Name <p>Tag name (required, up to 255 characters).</p>
     * @param string $Description <p>Tag description (optional, up to 1,000 characters).</p>
     * @param integer $Control <p>Management status (optional, default: 1, unmanaged).</p><p>Valid values:</p><ul><li>1: UNCONTROLLED: unmanaged</li><li>2: SYSTEM_CONTROLLED: system-defined and managed</li><li>3: CUSTOMER_CONTROLLED: user-defined and managed</li></ul>
     * @param array $TagValues <p>List of tag values (optional). This parameter is optional when Type=4 (desensitization tag).</p>
     * @param integer $Type <p>Tag type.</p><p>Valid values:</p><ul><li>1: Governance tag</li><li>2: Custom tag</li><li>3: Attribute tag</li><li>4: Desensitization tag</li></ul>
     * @param integer $SourceType <p>Tag source type.</p><p>Valid values:</p><ul><li>1: System tag</li><li>2: Custom tag</li></ul>
     * @param array $SecurityTypes <p>List of security compliance types. This parameter is valid only for desensitization tags (Type=4).</p><p>Valid values: PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA.</p>
     * @param string $PolicyId <p>ID of the associated desensitization policy. This parameter is valid only when Type=4 (desensitization tag), and can be empty. An empty string indicates that no policy is associated and only the tag is created.</p>
     * @param string $PolicyBindingWorkspaceId <p>Workspace ID of the associated caller. This parameter is valid only when PolicyId is not empty.</p>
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
                $obj = new CreateTagValueInfo();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = $param["SecurityTypes"];
        }

        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("PolicyBindingWorkspaceId",$param) and $param["PolicyBindingWorkspaceId"] !== null) {
            $this->PolicyBindingWorkspaceId = $param["PolicyBindingWorkspaceId"];
        }
    }
}
