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
 * Tag reference.
 *
 * @method string getLabelId() Obtain Tag ID.
 * @method void setLabelId(string $LabelId) Set Tag ID.
 * @method string getLabelValueId() Obtain Tag value ID.
 * @method void setLabelValueId(string $LabelValueId) Set Tag value ID.
 * @method string getLabelName() Obtain Tag name.
 * @method void setLabelName(string $LabelName) Set Tag name.
 * @method string getLabelValue() Obtain Tag value.
 * @method void setLabelValue(string $LabelValue) Set Tag value.
 * @method boolean getStale() Obtain Indicates whether it has expired.
 * @method void setStale(boolean $Stale) Set Indicates whether it has expired.
 */
class TagRefVO extends AbstractModel
{
    /**
     * @var string Tag ID.
     */
    public $LabelId;

    /**
     * @var string Tag value ID.
     */
    public $LabelValueId;

    /**
     * @var string Tag name.
     */
    public $LabelName;

    /**
     * @var string Tag value.
     */
    public $LabelValue;

    /**
     * @var boolean Indicates whether it has expired.
     */
    public $Stale;

    /**
     * @param string $LabelId Tag ID.
     * @param string $LabelValueId Tag value ID.
     * @param string $LabelName Tag name.
     * @param string $LabelValue Tag value.
     * @param boolean $Stale Indicates whether it has expired.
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

        if (array_key_exists("LabelValueId",$param) and $param["LabelValueId"] !== null) {
            $this->LabelValueId = $param["LabelValueId"];
        }

        if (array_key_exists("LabelName",$param) and $param["LabelName"] !== null) {
            $this->LabelName = $param["LabelName"];
        }

        if (array_key_exists("LabelValue",$param) and $param["LabelValue"] !== null) {
            $this->LabelValue = $param["LabelValue"];
        }

        if (array_key_exists("Stale",$param) and $param["Stale"] !== null) {
            $this->Stale = $param["Stale"];
        }
    }
}
