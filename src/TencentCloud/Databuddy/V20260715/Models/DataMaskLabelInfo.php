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
 * Sensitive tags bound to the desensitization policy (simplified view). Compared with the general CommonTagInfo, only three fields necessary from the policy perspective are retained to avoid serialization redundancy. Type is fixed to 4 (DESENSITIZATION_LABEL).</p>
 *
 * @method string getLabelId() Obtain Sensitive tag ID, corresponding to catalog-manager meta_biz_label.id.
 * @method void setLabelId(string $LabelId) Set Sensitive tag ID, corresponding to catalog-manager meta_biz_label.id.
 * @method string getLabelName() Obtain Sensitive tag name, corresponding to catalog-manager meta_biz_label.name.
 * @method void setLabelName(string $LabelName) Set Sensitive tag name, corresponding to catalog-manager meta_biz_label.name.
 * @method integer getType() Obtain Tag type. Fixed value: 4 (DESENSITIZATION_LABEL). See enum LabelType: 1=business tag, 2=technical tag, 3=classification tag, 4=desensitization tag.
 * @method void setType(integer $Type) Set Tag type. Fixed value: 4 (DESENSITIZATION_LABEL). See enum LabelType: 1=business tag, 2=technical tag, 3=classification tag, 4=desensitization tag.
 */
class DataMaskLabelInfo extends AbstractModel
{
    /**
     * @var string Sensitive tag ID, corresponding to catalog-manager meta_biz_label.id.
     */
    public $LabelId;

    /**
     * @var string Sensitive tag name, corresponding to catalog-manager meta_biz_label.name.
     */
    public $LabelName;

    /**
     * @var integer Tag type. Fixed value: 4 (DESENSITIZATION_LABEL). See enum LabelType: 1=business tag, 2=technical tag, 3=classification tag, 4=desensitization tag.
     */
    public $Type;

    /**
     * @param string $LabelId Sensitive tag ID, corresponding to catalog-manager meta_biz_label.id.
     * @param string $LabelName Sensitive tag name, corresponding to catalog-manager meta_biz_label.name.
     * @param integer $Type Tag type. Fixed value: 4 (DESENSITIZATION_LABEL). See enum LabelType: 1=business tag, 2=technical tag, 3=classification tag, 4=desensitization tag.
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
    }
}
