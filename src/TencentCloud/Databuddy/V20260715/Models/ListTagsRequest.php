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
 * ListTags request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID (required)</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID (required)</p>
 * @method array getTagIds() Obtain <p>List of tag IDs (optional, exact filter, pass multiple IDs in an array)<br>Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags</p>
 * @method void setTagIds(array $TagIds) Set <p>List of tag IDs (optional, exact filter, pass multiple IDs in an array)<br>Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags</p>
 * @method array getTagNames() Obtain <p>List of tag names (optional, exact query, pass multiple names in an array; KeyWord takes precedence)</p>
 * @method void setTagNames(array $TagNames) Set <p>List of tag names (optional, exact query, pass multiple names in an array; KeyWord takes precedence)</p>
 * @method integer getControl() Obtain <p>Management status filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: UNCONTROLLED: Unmanaged</li><li>2: SYSTEM_CONTROLLED: System-defined and managed</li><li>3: CUSTOMER_CONTROLLED: User-defined and managed</li></ul>
 * @method void setControl(integer $Control) Set <p>Management status filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: UNCONTROLLED: Unmanaged</li><li>2: SYSTEM_CONTROLLED: System-defined and managed</li><li>3: CUSTOMER_CONTROLLED: User-defined and managed</li></ul>
 * @method array getTypes() Obtain <p>List of tag types (optional, multiple selection, types 1 and 2 are queried by default if not passed)</p><p>Enum values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul>
 * @method void setTypes(array $Types) Set <p>List of tag types (optional, multiple selection, types 1 and 2 are queried by default if not passed)</p><p>Enum values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul>
 * @method string getKeyWord() Obtain <p>Deprecated. Use Keyword instead. Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
 * @method void setKeyWord(string $KeyWord) Set <p>Deprecated. Use Keyword instead. Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
 * @method array getOrderBy() Obtain <p>List of sorting methods (optional). By default, sorted by ID in descending order. Each item is in the format of "FieldName Direction"</p><p>Supported fields:</p><ul><li>CreateTime: Creation time</li><li>Id: Tag ID</li></ul><p>Supported directions: asc (ascending) and desc (descending), case-insensitive</p><p>⚠️ A parameter error is returned if the field name or direction is invalid</p>
 * @method void setOrderBy(array $OrderBy) Set <p>List of sorting methods (optional). By default, sorted by ID in descending order. Each item is in the format of "FieldName Direction"</p><p>Supported fields:</p><ul><li>CreateTime: Creation time</li><li>Id: Tag ID</li></ul><p>Supported directions: asc (ascending) and desc (descending), case-insensitive</p><p>⚠️ A parameter error is returned if the field name or direction is invalid</p>
 * @method array getSourceTypes() Obtain <p>Source type filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: System tag (injected during system initialization)</li><li>2: Custom tag (created by users)</li></ul>
 * @method void setSourceTypes(array $SourceTypes) Set <p>Source type filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: System tag (injected during system initialization)</li><li>2: Custom tag (created by users)</li></ul>
 * @method array getSecurityTypes() Obtain <p>Security compliance filter (optional, only valid for Type=4 desensitization tags, no filtering if not passed, case-sensitive)</p><p>Enum values:</p><ul><li>PII: Personally identifiable information</li><li>GDPR: EU General Data Protection Regulation</li><li>HIPAA: U.S. Health Insurance Portability and Accountability Act</li><li>PCI-DSS: Payment Card Industry Data Security Standard</li><li>CCPA: California Consumer Privacy Act</li><li>PDPA: Personal Data Protection Act</li></ul>
 * @method void setSecurityTypes(array $SecurityTypes) Set <p>Security compliance filter (optional, only valid for Type=4 desensitization tags, no filtering if not passed, case-sensitive)</p><p>Enum values:</p><ul><li>PII: Personally identifiable information</li><li>GDPR: EU General Data Protection Regulation</li><li>HIPAA: U.S. Health Insurance Portability and Accountability Act</li><li>PCI-DSS: Payment Card Industry Data Security Standard</li><li>CCPA: California Consumer Privacy Act</li><li>PDPA: Personal Data Protection Act</li></ul>
 * @method integer getPolicyBindStatus() Obtain <p>Policy association status filter (optional, only valid for Type=4 desensitization tags)</p><p>Enum values:</p><ul><li>0: No filtering (default)</li><li>1: Associated with a desensitization policy</li><li>2: Not associated with a desensitization policy</li></ul>
 * @method void setPolicyBindStatus(integer $PolicyBindStatus) Set <p>Policy association status filter (optional, only valid for Type=4 desensitization tags)</p><p>Enum values:</p><ul><li>0: No filtering (default)</li><li>1: Associated with a desensitization policy</li><li>2: Not associated with a desensitization policy</li></ul>
 * @method boolean getShared() Obtain <p>Whether to query tenant-shared tags (optional): true - tags shared across workspaces, false - tags in the current workspace</p>
 * @method void setShared(boolean $Shared) Set <p>Whether to query tenant-shared tags (optional): true - tags shared across workspaces, false - tags in the current workspace</p>
 * @method integer getPageNumber() Obtain <p>Page number (optional), starting from 1. Default value: 1</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number (optional), starting from 1. Default value: 1</p>
 * @method integer getPageSize() Obtain <p>Number of returned items per page (optional). Default value: 10. Minimum value: 10. Maximum value: 200</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of returned items per page (optional). Default value: 10. Minimum value: 10. Maximum value: 200</p>
 * @method string getKeyword() Obtain <p>Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
 * @method void setKeyword(string $Keyword) Set <p>Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
 */
class ListTagsRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID (required)</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>List of tag IDs (optional, exact filter, pass multiple IDs in an array)<br>Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags</p>
     */
    public $TagIds;

    /**
     * @var array <p>List of tag names (optional, exact query, pass multiple names in an array; KeyWord takes precedence)</p>
     */
    public $TagNames;

    /**
     * @var integer <p>Management status filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: UNCONTROLLED: Unmanaged</li><li>2: SYSTEM_CONTROLLED: System-defined and managed</li><li>3: CUSTOMER_CONTROLLED: User-defined and managed</li></ul>
     */
    public $Control;

    /**
     * @var array <p>List of tag types (optional, multiple selection, types 1 and 2 are queried by default if not passed)</p><p>Enum values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul>
     */
    public $Types;

    /**
     * @var string <p>Deprecated. Use Keyword instead. Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
     */
    public $KeyWord;

    /**
     * @var array <p>List of sorting methods (optional). By default, sorted by ID in descending order. Each item is in the format of "FieldName Direction"</p><p>Supported fields:</p><ul><li>CreateTime: Creation time</li><li>Id: Tag ID</li></ul><p>Supported directions: asc (ascending) and desc (descending), case-insensitive</p><p>⚠️ A parameter error is returned if the field name or direction is invalid</p>
     */
    public $OrderBy;

    /**
     * @var array <p>Source type filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: System tag (injected during system initialization)</li><li>2: Custom tag (created by users)</li></ul>
     */
    public $SourceTypes;

    /**
     * @var array <p>Security compliance filter (optional, only valid for Type=4 desensitization tags, no filtering if not passed, case-sensitive)</p><p>Enum values:</p><ul><li>PII: Personally identifiable information</li><li>GDPR: EU General Data Protection Regulation</li><li>HIPAA: U.S. Health Insurance Portability and Accountability Act</li><li>PCI-DSS: Payment Card Industry Data Security Standard</li><li>CCPA: California Consumer Privacy Act</li><li>PDPA: Personal Data Protection Act</li></ul>
     */
    public $SecurityTypes;

    /**
     * @var integer <p>Policy association status filter (optional, only valid for Type=4 desensitization tags)</p><p>Enum values:</p><ul><li>0: No filtering (default)</li><li>1: Associated with a desensitization policy</li><li>2: Not associated with a desensitization policy</li></ul>
     */
    public $PolicyBindStatus;

    /**
     * @var boolean <p>Whether to query tenant-shared tags (optional): true - tags shared across workspaces, false - tags in the current workspace</p>
     */
    public $Shared;

    /**
     * @var integer <p>Page number (optional), starting from 1. Default value: 1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of returned items per page (optional). Default value: 10. Minimum value: 10. Maximum value: 200</p>
     */
    public $PageSize;

    /**
     * @var string <p>Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
     */
    public $Keyword;

    /**
     * @param string $WorkspaceId <p>Workspace ID (required)</p>
     * @param array $TagIds <p>List of tag IDs (optional, exact filter, pass multiple IDs in an array)<br>Source: Items[].TagId returned by ListTags or TagIds[] returned by CreateTags</p>
     * @param array $TagNames <p>List of tag names (optional, exact query, pass multiple names in an array; KeyWord takes precedence)</p>
     * @param integer $Control <p>Management status filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: UNCONTROLLED: Unmanaged</li><li>2: SYSTEM_CONTROLLED: System-defined and managed</li><li>3: CUSTOMER_CONTROLLED: User-defined and managed</li></ul>
     * @param array $Types <p>List of tag types (optional, multiple selection, types 1 and 2 are queried by default if not passed)</p><p>Enum values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul>
     * @param string $KeyWord <p>Deprecated. Use Keyword instead. Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
     * @param array $OrderBy <p>List of sorting methods (optional). By default, sorted by ID in descending order. Each item is in the format of "FieldName Direction"</p><p>Supported fields:</p><ul><li>CreateTime: Creation time</li><li>Id: Tag ID</li></ul><p>Supported directions: asc (ascending) and desc (descending), case-insensitive</p><p>⚠️ A parameter error is returned if the field name or direction is invalid</p>
     * @param array $SourceTypes <p>Source type filter (optional, no filtering if not passed)</p><p>Enum values:</p><ul><li>1: System tag (injected during system initialization)</li><li>2: Custom tag (created by users)</li></ul>
     * @param array $SecurityTypes <p>Security compliance filter (optional, only valid for Type=4 desensitization tags, no filtering if not passed, case-sensitive)</p><p>Enum values:</p><ul><li>PII: Personally identifiable information</li><li>GDPR: EU General Data Protection Regulation</li><li>HIPAA: U.S. Health Insurance Portability and Accountability Act</li><li>PCI-DSS: Payment Card Industry Data Security Standard</li><li>CCPA: California Consumer Privacy Act</li><li>PDPA: Personal Data Protection Act</li></ul>
     * @param integer $PolicyBindStatus <p>Policy association status filter (optional, only valid for Type=4 desensitization tags)</p><p>Enum values:</p><ul><li>0: No filtering (default)</li><li>1: Associated with a desensitization policy</li><li>2: Not associated with a desensitization policy</li></ul>
     * @param boolean $Shared <p>Whether to query tenant-shared tags (optional): true - tags shared across workspaces, false - tags in the current workspace</p>
     * @param integer $PageNumber <p>Page number (optional), starting from 1. Default value: 1</p>
     * @param integer $PageSize <p>Number of returned items per page (optional). Default value: 10. Minimum value: 10. Maximum value: 200</p>
     * @param string $Keyword <p>Keyword (optional, fuzzy query by tag name, takes precedence over TagNames)</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("TagNames",$param) and $param["TagNames"] !== null) {
            $this->TagNames = $param["TagNames"];
        }

        if (array_key_exists("Control",$param) and $param["Control"] !== null) {
            $this->Control = $param["Control"];
        }

        if (array_key_exists("Types",$param) and $param["Types"] !== null) {
            $this->Types = $param["Types"];
        }

        if (array_key_exists("KeyWord",$param) and $param["KeyWord"] !== null) {
            $this->KeyWord = $param["KeyWord"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("SourceTypes",$param) and $param["SourceTypes"] !== null) {
            $this->SourceTypes = $param["SourceTypes"];
        }

        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = $param["SecurityTypes"];
        }

        if (array_key_exists("PolicyBindStatus",$param) and $param["PolicyBindStatus"] !== null) {
            $this->PolicyBindStatus = $param["PolicyBindStatus"];
        }

        if (array_key_exists("Shared",$param) and $param["Shared"] !== null) {
            $this->Shared = $param["Shared"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }
    }
}
