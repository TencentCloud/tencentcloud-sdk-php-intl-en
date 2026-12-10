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
 * Input parameter for creating a tag value (an element of the TagValues list in the CreateTagValues API).
 *
 * @method string getTagValue() Obtain Tag value content (required).
 * @method void setTagValue(string $TagValue) Set Tag value content (required).
 * @method integer getWeight() Obtain Tag value weight (optional, positive integer, default: 1). A smaller value indicates a higher ranking. If this parameter is not specified or a value less than or equal to 0 is specified, the default value 1 is used.
 * @method void setWeight(integer $Weight) Set Tag value weight (optional, positive integer, default: 1). A smaller value indicates a higher ranking. If this parameter is not specified or a value less than or equal to 0 is specified, the default value 1 is used.
 */
class CreateTagValueInfo extends AbstractModel
{
    /**
     * @var string Tag value content (required).
     */
    public $TagValue;

    /**
     * @var integer Tag value weight (optional, positive integer, default: 1). A smaller value indicates a higher ranking. If this parameter is not specified or a value less than or equal to 0 is specified, the default value 1 is used.
     */
    public $Weight;

    /**
     * @param string $TagValue Tag value content (required).
     * @param integer $Weight Tag value weight (optional, positive integer, default: 1). A smaller value indicates a higher ranking. If this parameter is not specified or a value less than or equal to 0 is specified, the default value 1 is used.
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
        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }
    }
}
