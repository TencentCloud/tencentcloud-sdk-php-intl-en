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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Value range.
 *
 * @method integer getMin() Obtain <p>Minimum value.</p><p>When it is equal to <code>Max</code>, it indicates a single value.</p>
 * @method void setMin(integer $Min) Set <p>Minimum value.</p><p>When it is equal to <code>Max</code>, it indicates a single value.</p>
 * @method integer getMax() Obtain <p>Maximum value.</p>
 * @method void setMax(integer $Max) Set <p>Maximum value.</p>
 */
class SizeRange extends AbstractModel
{
    /**
     * @var integer <p>Minimum value.</p><p>When it is equal to <code>Max</code>, it indicates a single value.</p>
     */
    public $Min;

    /**
     * @var integer <p>Maximum value.</p>
     */
    public $Max;

    /**
     * @param integer $Min <p>Minimum value.</p><p>When it is equal to <code>Max</code>, it indicates a single value.</p>
     * @param integer $Max <p>Maximum value.</p>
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
        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }
    }
}
