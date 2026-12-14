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
 * Tag entry in the ListTags response parameters.
 *
 * @method string getTagId() Obtain Primary key ID of the tag.
 * @method void setTagId(string $TagId) Set Primary key ID of the tag.
 * @method string getTagName() Obtain Tag name.
 * @method void setTagName(string $TagName) Set Tag name.
 * @method string getDescription() Obtain Tag description.
 * @method void setDescription(string $Description) Set Tag description.
 * @method string getWorkspaceId() Obtain Workspace: all - across workspaces; other values - workspace isolation.
 * @method void setWorkspaceId(string $WorkspaceId) Set Workspace: all - across workspaces; other values - workspace isolation.
 * @method integer getControl() Obtain Management status. Valid values: 1 - UNCONTROLLED: unmanaged; 2 - SYSTEM_CONTROLLED: system-defined and managed; 3 - CUSTOMER_CONTROLLED: user-defined and managed.
 * @method void setControl(integer $Control) Set Management status. Valid values: 1 - UNCONTROLLED: unmanaged; 2 - SYSTEM_CONTROLLED: system-defined and managed; 3 - CUSTOMER_CONTROLLED: user-defined and managed.
 * @method string getCreateUserUin() Obtain UIN of the Tencent Cloud sub-account that created the tag.
 * @method void setCreateUserUin(string $CreateUserUin) Set UIN of the Tencent Cloud sub-account that created the tag.
 * @method string getUpdateUserUin() Obtain UIN of the Tencent Cloud sub-account that last modified the tag.
 * @method void setUpdateUserUin(string $UpdateUserUin) Set UIN of the Tencent Cloud sub-account that last modified the tag.
 * @method string getCreateTime() Obtain Creation time (a millisecond timestamp).
 * @method void setCreateTime(string $CreateTime) Set Creation time (a millisecond timestamp).
 * @method string getModifyTime() Obtain Update time (a millisecond timestamp).
 * @method void setModifyTime(string $ModifyTime) Set Update time (a millisecond timestamp).
 * @method array getTagValues() Obtain List of tag values. This parameter can be empty when TagType=4 (desensitized tag).
 * @method void setTagValues(array $TagValues) Set List of tag values. This parameter can be empty when TagType=4 (desensitized tag).
 * @method integer getType() Obtain Tag type. Valid values: 1 - GOVERNANCE_LABEL: Governance tag; 2 - CUSTOM_LABEL: Custom tag; 3 - PROPERTY_LABEL: Property tag; 4 - DESENSITIZATION_LABEL: Desensitized tag.
 * @method void setType(integer $Type) Set Tag type. Valid values: 1 - GOVERNANCE_LABEL: Governance tag; 2 - CUSTOM_LABEL: Custom tag; 3 - PROPERTY_LABEL: Property tag; 4 - DESENSITIZATION_LABEL: Desensitized tag.
 * @method integer getSourceType() Obtain Tag source type. Valid values: 1 - system; 2 - custom.
 * @method void setSourceType(integer $SourceType) Set Tag source type. Valid values: 1 - system; 2 - custom.
 * @method array getSecurityTypes() Obtain Security compliance type (valid only when Type=4). Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
 * @method void setSecurityTypes(array $SecurityTypes) Set Security compliance type (valid only when Type=4). Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
 * @method TagMaskPolicyBrief getMaskPolicy() Obtain Brief information of the associated desensitization policy (returned only when Type=4).
 * @method void setMaskPolicy(TagMaskPolicyBrief $MaskPolicy) Set Brief information of the associated desensitization policy (returned only when Type=4).
 */
class TagItem extends AbstractModel
{
    /**
     * @var string Primary key ID of the tag.
     */
    public $TagId;

    /**
     * @var string Tag name.
     */
    public $TagName;

    /**
     * @var string Tag description.
     */
    public $Description;

    /**
     * @var string Workspace: all - across workspaces; other values - workspace isolation.
     */
    public $WorkspaceId;

    /**
     * @var integer Management status. Valid values: 1 - UNCONTROLLED: unmanaged; 2 - SYSTEM_CONTROLLED: system-defined and managed; 3 - CUSTOMER_CONTROLLED: user-defined and managed.
     */
    public $Control;

    /**
     * @var string UIN of the Tencent Cloud sub-account that created the tag.
     */
    public $CreateUserUin;

    /**
     * @var string UIN of the Tencent Cloud sub-account that last modified the tag.
     */
    public $UpdateUserUin;

    /**
     * @var string Creation time (a millisecond timestamp).
     */
    public $CreateTime;

    /**
     * @var string Update time (a millisecond timestamp).
     */
    public $ModifyTime;

    /**
     * @var array List of tag values. This parameter can be empty when TagType=4 (desensitized tag).
     */
    public $TagValues;

    /**
     * @var integer Tag type. Valid values: 1 - GOVERNANCE_LABEL: Governance tag; 2 - CUSTOM_LABEL: Custom tag; 3 - PROPERTY_LABEL: Property tag; 4 - DESENSITIZATION_LABEL: Desensitized tag.
     */
    public $Type;

    /**
     * @var integer Tag source type. Valid values: 1 - system; 2 - custom.
     */
    public $SourceType;

    /**
     * @var array Security compliance type (valid only when Type=4). Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
     */
    public $SecurityTypes;

    /**
     * @var TagMaskPolicyBrief Brief information of the associated desensitization policy (returned only when Type=4).
     */
    public $MaskPolicy;

    /**
     * @param string $TagId Primary key ID of the tag.
     * @param string $TagName Tag name.
     * @param string $Description Tag description.
     * @param string $WorkspaceId Workspace: all - across workspaces; other values - workspace isolation.
     * @param integer $Control Management status. Valid values: 1 - UNCONTROLLED: unmanaged; 2 - SYSTEM_CONTROLLED: system-defined and managed; 3 - CUSTOMER_CONTROLLED: user-defined and managed.
     * @param string $CreateUserUin UIN of the Tencent Cloud sub-account that created the tag.
     * @param string $UpdateUserUin UIN of the Tencent Cloud sub-account that last modified the tag.
     * @param string $CreateTime Creation time (a millisecond timestamp).
     * @param string $ModifyTime Update time (a millisecond timestamp).
     * @param array $TagValues List of tag values. This parameter can be empty when TagType=4 (desensitized tag).
     * @param integer $Type Tag type. Valid values: 1 - GOVERNANCE_LABEL: Governance tag; 2 - CUSTOM_LABEL: Custom tag; 3 - PROPERTY_LABEL: Property tag; 4 - DESENSITIZATION_LABEL: Desensitized tag.
     * @param integer $SourceType Tag source type. Valid values: 1 - system; 2 - custom.
     * @param array $SecurityTypes Security compliance type (valid only when Type=4). Valid values: PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA.
     * @param TagMaskPolicyBrief $MaskPolicy Brief information of the associated desensitization policy (returned only when Type=4).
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

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Control",$param) and $param["Control"] !== null) {
            $this->Control = $param["Control"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new TagValueItem();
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

        if (array_key_exists("MaskPolicy",$param) and $param["MaskPolicy"] !== null) {
            $this->MaskPolicy = new TagMaskPolicyBrief();
            $this->MaskPolicy->deserialize($param["MaskPolicy"]);
        }
    }
}
