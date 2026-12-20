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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Model experience package information
 *
 * @method integer getRecommendWeight() Obtain Recommended sequence. A smaller value indicates a higher position. If empty, the default model weight is used.
 * @method void setRecommendWeight(integer $RecommendWeight) Set Recommended sequence. A smaller value indicates a higher position. If empty, the default model weight is used.
 * @method integer getCapacitySize() Obtain Experience package capacity.
 * @method void setCapacitySize(integer $CapacitySize) Set Experience package capacity.
 * @method string getUnit() Obtain Capacity unit. Value: token.
 * @method void setUnit(string $Unit) Set Capacity unit. Value: token.
 * @method integer getValidityDays() Obtain Validity period in days (for example, 90 days). Being empty indicates no deadline.
 * @method void setValidityDays(integer $ValidityDays) Set Validity period in days (for example, 90 days). Being empty indicates no deadline.
 */
class ModelFreeTrialInfo extends AbstractModel
{
    /**
     * @var integer Recommended sequence. A smaller value indicates a higher position. If empty, the default model weight is used.
     */
    public $RecommendWeight;

    /**
     * @var integer Experience package capacity.
     */
    public $CapacitySize;

    /**
     * @var string Capacity unit. Value: token.
     */
    public $Unit;

    /**
     * @var integer Validity period in days (for example, 90 days). Being empty indicates no deadline.
     */
    public $ValidityDays;

    /**
     * @param integer $RecommendWeight Recommended sequence. A smaller value indicates a higher position. If empty, the default model weight is used.
     * @param integer $CapacitySize Experience package capacity.
     * @param string $Unit Capacity unit. Value: token.
     * @param integer $ValidityDays Validity period in days (for example, 90 days). Being empty indicates no deadline.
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
        if (array_key_exists("RecommendWeight",$param) and $param["RecommendWeight"] !== null) {
            $this->RecommendWeight = $param["RecommendWeight"];
        }

        if (array_key_exists("CapacitySize",$param) and $param["CapacitySize"] !== null) {
            $this->CapacitySize = $param["CapacitySize"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("ValidityDays",$param) and $param["ValidityDays"] !== null) {
            $this->ValidityDays = $param["ValidityDays"];
        }
    }
}
