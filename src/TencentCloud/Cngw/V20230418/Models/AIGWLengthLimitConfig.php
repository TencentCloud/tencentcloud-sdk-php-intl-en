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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Input character length limit for a single request to the AI gateway model service. Only inputs exceeding the limit are rejected. No truncation is performed. The measurement is the number of Unicode characters in the entire request JSON.
 *
 * @method boolean getEnableInputLimit() Obtain <p>Whether to enable the input length limit.</p>
 * @method void setEnableInputLimit(boolean $EnableInputLimit) Set <p>Whether to enable the input length limit.</p>
 * @method integer getMaxInputChars() Obtain <p>Maximum input length in characters</p>
 * @method void setMaxInputChars(integer $MaxInputChars) Set <p>Maximum input length in characters</p>
 */
class AIGWLengthLimitConfig extends AbstractModel
{
    /**
     * @var boolean <p>Whether to enable the input length limit.</p>
     */
    public $EnableInputLimit;

    /**
     * @var integer <p>Maximum input length in characters</p>
     */
    public $MaxInputChars;

    /**
     * @param boolean $EnableInputLimit <p>Whether to enable the input length limit.</p>
     * @param integer $MaxInputChars <p>Maximum input length in characters</p>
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
        if (array_key_exists("EnableInputLimit",$param) and $param["EnableInputLimit"] !== null) {
            $this->EnableInputLimit = $param["EnableInputLimit"];
        }

        if (array_key_exists("MaxInputChars",$param) and $param["MaxInputChars"] !== null) {
            $this->MaxInputChars = $param["MaxInputChars"];
        }
    }
}
