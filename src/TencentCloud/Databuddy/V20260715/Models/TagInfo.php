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
 * Tag information. When used as an input parameter, it specifies the tags to be added. When used as an output parameter, it returns the tags already added to the asset (shared by input and output parameters).
 *
 * @method string getLabelId() Obtain Tag ID (required as an input parameter).
 * @method void setLabelId(string $LabelId) Set Tag ID (required as an input parameter).
 * @method string getLabelName() Obtain Tag name (required as an input parameter).
 * @method void setLabelName(string $LabelName) Set Tag name (required as an input parameter).
 * @method integer getType() Obtain <p>Tag type (required as an input parameter).</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance label (manually created on the tag management page)</li><li>2: CUSTOM_LABEL: Custom label (automatically created during tagging)</li><li>3: PROPERTY_LABEL: Property label (Key-Value pair)</li><li>4: DESENSITIZATION_LABEL: Desensitization label (bound to a desensitization policy)</li></ul>
 * @method void setType(integer $Type) Set <p>Tag type (required as an input parameter).</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance label (manually created on the tag management page)</li><li>2: CUSTOM_LABEL: Custom label (automatically created during tagging)</li><li>3: PROPERTY_LABEL: Property label (Key-Value pair)</li><li>4: DESENSITIZATION_LABEL: Desensitization label (bound to a desensitization policy)</li></ul>
 * @method string getLabelValueId() Obtain Tag value ID (optional). It can be 0 for property labels. It is optional when LabelType=4 (desensitization label).
 * @method void setLabelValueId(string $LabelValueId) Set Tag value ID (optional). It can be 0 for property labels. It is optional when LabelType=4 (desensitization label).
 * @method string getLabelValue() Obtain Tag value (optional). It is optional when LabelType=4 (desensitization label).
 * @method void setLabelValue(string $LabelValue) Set Tag value (optional). It is optional when LabelType=4 (desensitization label).
 * @method boolean getIsDeleted() Obtain [Output parameter only. Do not specify it as an input parameter.] Indicates whether the tag has been physically deleted (true = deleted).
 * @method void setIsDeleted(boolean $IsDeleted) Set [Output parameter only. Do not specify it as an input parameter.] Indicates whether the tag has been physically deleted (true = deleted).
 * @method boolean getCreateCustomLabel() Obtain [Input parameter only. Not returned as an output parameter.] Indicates whether to automatically create a custom label (optional, default: false). true: If LabelName is not empty and the label does not exist, a custom label with LabelType=2 (CUSTOM_LABEL) is automatically created. false: Only existing labels are used for tagging, and an error is reported if the label does not exist.
 * @method void setCreateCustomLabel(boolean $CreateCustomLabel) Set [Input parameter only. Not returned as an output parameter.] Indicates whether to automatically create a custom label (optional, default: false). true: If LabelName is not empty and the label does not exist, a custom label with LabelType=2 (CUSTOM_LABEL) is automatically created. false: Only existing labels are used for tagging, and an error is reported if the label does not exist.
 */
class TagInfo extends AbstractModel
{
    /**
     * @var string Tag ID (required as an input parameter).
     */
    public $LabelId;

    /**
     * @var string Tag name (required as an input parameter).
     */
    public $LabelName;

    /**
     * @var integer <p>Tag type (required as an input parameter).</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance label (manually created on the tag management page)</li><li>2: CUSTOM_LABEL: Custom label (automatically created during tagging)</li><li>3: PROPERTY_LABEL: Property label (Key-Value pair)</li><li>4: DESENSITIZATION_LABEL: Desensitization label (bound to a desensitization policy)</li></ul>
     */
    public $Type;

    /**
     * @var string Tag value ID (optional). It can be 0 for property labels. It is optional when LabelType=4 (desensitization label).
     */
    public $LabelValueId;

    /**
     * @var string Tag value (optional). It is optional when LabelType=4 (desensitization label).
     */
    public $LabelValue;

    /**
     * @var boolean [Output parameter only. Do not specify it as an input parameter.] Indicates whether the tag has been physically deleted (true = deleted).
     */
    public $IsDeleted;

    /**
     * @var boolean [Input parameter only. Not returned as an output parameter.] Indicates whether to automatically create a custom label (optional, default: false). true: If LabelName is not empty and the label does not exist, a custom label with LabelType=2 (CUSTOM_LABEL) is automatically created. false: Only existing labels are used for tagging, and an error is reported if the label does not exist.
     */
    public $CreateCustomLabel;

    /**
     * @param string $LabelId Tag ID (required as an input parameter).
     * @param string $LabelName Tag name (required as an input parameter).
     * @param integer $Type <p>Tag type (required as an input parameter).</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance label (manually created on the tag management page)</li><li>2: CUSTOM_LABEL: Custom label (automatically created during tagging)</li><li>3: PROPERTY_LABEL: Property label (Key-Value pair)</li><li>4: DESENSITIZATION_LABEL: Desensitization label (bound to a desensitization policy)</li></ul>
     * @param string $LabelValueId Tag value ID (optional). It can be 0 for property labels. It is optional when LabelType=4 (desensitization label).
     * @param string $LabelValue Tag value (optional). It is optional when LabelType=4 (desensitization label).
     * @param boolean $IsDeleted [Output parameter only. Do not specify it as an input parameter.] Indicates whether the tag has been physically deleted (true = deleted).
     * @param boolean $CreateCustomLabel [Input parameter only. Not returned as an output parameter.] Indicates whether to automatically create a custom label (optional, default: false). true: If LabelName is not empty and the label does not exist, a custom label with LabelType=2 (CUSTOM_LABEL) is automatically created. false: Only existing labels are used for tagging, and an error is reported if the label does not exist.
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
        if (array_key_exists("LabelId",$param) and $param["LabelId"] !== null) {
            $this->LabelId = $param["LabelId"];
        }

        if (array_key_exists("LabelName",$param) and $param["LabelName"] !== null) {
            $this->LabelName = $param["LabelName"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("LabelValueId",$param) and $param["LabelValueId"] !== null) {
            $this->LabelValueId = $param["LabelValueId"];
        }

        if (array_key_exists("LabelValue",$param) and $param["LabelValue"] !== null) {
            $this->LabelValue = $param["LabelValue"];
        }

        if (array_key_exists("IsDeleted",$param) and $param["IsDeleted"] !== null) {
            $this->IsDeleted = $param["IsDeleted"];
        }

        if (array_key_exists("CreateCustomLabel",$param) and $param["CreateCustomLabel"] !== null) {
            $this->CreateCustomLabel = $param["CreateCustomLabel"];
        }
    }
}
