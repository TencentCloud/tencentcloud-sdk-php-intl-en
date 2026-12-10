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
 * Field-level tag information, used to specify field-dimension tags when tagging assets (shared by input+output parameters).
 *
 * @method string getFieldName() Obtain Field name (required); In the label clearing scenario (LabelId=-1), it is the name of the field to be cleared.
 * @method void setFieldName(string $FieldName) Set Field name (required); In the label clearing scenario (LabelId=-1), it is the name of the field to be cleared.
 * @method string getLabelId() Obtain <p>Tag ID</p><p>Special value: -1 indicates "clear tag", which only takes effect in the BatchAttachAssetTag API: The server will clear all existing field tags under this FieldName. When -1 is used, FieldName is required, and other fields can be left empty.</p>
 * @method void setLabelId(string $LabelId) Set <p>Tag ID</p><p>Special value: -1 indicates "clear tag", which only takes effect in the BatchAttachAssetTag API: The server will clear all existing field tags under this FieldName. When -1 is used, FieldName is required, and other fields can be left empty.</p>
 * @method string getLabelName() Obtain Tag name (optional)
 * @method void setLabelName(string $LabelName) Set Tag name (optional)
 * @method integer getLabelType() Obtain <p>Tag type</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul><p>Field tagging rule: LabelValue is required for non-desensitization tags (1/2/3); LabelValue can be empty for desensitization tags (4).</p>
 * @method void setLabelType(integer $LabelType) Set <p>Tag type</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul><p>Field tagging rule: LabelValue is required for non-desensitization tags (1/2/3); LabelValue can be empty for desensitization tags (4).</p>
 * @method string getFieldType() Obtain Field type (optional), such as string, int, bigint, etc.
 * @method void setFieldType(string $FieldType) Set Field type (optional), such as string, int, bigint, etc.
 * @method string getLabelValueId() Obtain Tag value ID (optional); Recommended for non-desensitization tags (LabelType!=4); Can be 0 for property tags (LabelType=3); Can be left empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
 * @method void setLabelValueId(string $LabelValueId) Set Tag value ID (optional); Recommended for non-desensitization tags (LabelType!=4); Can be 0 for property tags (LabelType=3); Can be left empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
 * @method string getLabelValue() Obtain Tag value; Required for non-desensitization tags (LabelType!=4), for example, governance/custom/property tags all need to carry business semantic values; Can be empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
 * @method void setLabelValue(string $LabelValue) Set Tag value; Required for non-desensitization tags (LabelType!=4), for example, governance/custom/property tags all need to carry business semantic values; Can be empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
 */
class FieldTagInfo extends AbstractModel
{
    /**
     * @var string Field name (required); In the label clearing scenario (LabelId=-1), it is the name of the field to be cleared.
     */
    public $FieldName;

    /**
     * @var string <p>Tag ID</p><p>Special value: -1 indicates "clear tag", which only takes effect in the BatchAttachAssetTag API: The server will clear all existing field tags under this FieldName. When -1 is used, FieldName is required, and other fields can be left empty.</p>
     */
    public $LabelId;

    /**
     * @var string Tag name (optional)
     */
    public $LabelName;

    /**
     * @var integer <p>Tag type</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul><p>Field tagging rule: LabelValue is required for non-desensitization tags (1/2/3); LabelValue can be empty for desensitization tags (4).</p>
     */
    public $LabelType;

    /**
     * @var string Field type (optional), such as string, int, bigint, etc.
     */
    public $FieldType;

    /**
     * @var string Tag value ID (optional); Recommended for non-desensitization tags (LabelType!=4); Can be 0 for property tags (LabelType=3); Can be left empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
     */
    public $LabelValueId;

    /**
     * @var string Tag value; Required for non-desensitization tags (LabelType!=4), for example, governance/custom/property tags all need to carry business semantic values; Can be empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
     */
    public $LabelValue;

    /**
     * @param string $FieldName Field name (required); In the label clearing scenario (LabelId=-1), it is the name of the field to be cleared.
     * @param string $LabelId <p>Tag ID</p><p>Special value: -1 indicates "clear tag", which only takes effect in the BatchAttachAssetTag API: The server will clear all existing field tags under this FieldName. When -1 is used, FieldName is required, and other fields can be left empty.</p>
     * @param string $LabelName Tag name (optional)
     * @param integer $LabelType <p>Tag type</p><p>Valid values:</p><ul><li>1: GOVERNANCE_LABEL: Governance tag</li><li>2: CUSTOM_LABEL: Custom tag</li><li>3: PROPERTY_LABEL: Property tag</li><li>4: DESENSITIZATION_LABEL: Desensitization tag</li></ul><p>Field tagging rule: LabelValue is required for non-desensitization tags (1/2/3); LabelValue can be empty for desensitization tags (4).</p>
     * @param string $FieldType Field type (optional), such as string, int, bigint, etc.
     * @param string $LabelValueId Tag value ID (optional); Recommended for non-desensitization tags (LabelType!=4); Can be 0 for property tags (LabelType=3); Can be left empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
     * @param string $LabelValue Tag value; Required for non-desensitization tags (LabelType!=4), for example, governance/custom/property tags all need to carry business semantic values; Can be empty for desensitization tags (LabelType=4) and the clear tag scenario (LabelId=-1).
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
        if (array_key_exists("FieldName",$param) and $param["FieldName"] !== null) {
            $this->FieldName = $param["FieldName"];
        }

        if (array_key_exists("LabelId",$param) and $param["LabelId"] !== null) {
            $this->LabelId = $param["LabelId"];
        }

        if (array_key_exists("LabelName",$param) and $param["LabelName"] !== null) {
            $this->LabelName = $param["LabelName"];
        }

        if (array_key_exists("LabelType",$param) and $param["LabelType"] !== null) {
            $this->LabelType = $param["LabelType"];
        }

        if (array_key_exists("FieldType",$param) and $param["FieldType"] !== null) {
            $this->FieldType = $param["FieldType"];
        }

        if (array_key_exists("LabelValueId",$param) and $param["LabelValueId"] !== null) {
            $this->LabelValueId = $param["LabelValueId"];
        }

        if (array_key_exists("LabelValue",$param) and $param["LabelValue"] !== null) {
            $this->LabelValue = $param["LabelValue"];
        }
    }
}
