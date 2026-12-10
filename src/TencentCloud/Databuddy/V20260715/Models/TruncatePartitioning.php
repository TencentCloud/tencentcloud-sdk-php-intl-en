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
 * Truncate partition strategy.
 *
 * @method string getFiledName() Obtain Field name.
 * @method void setFiledName(string $FiledName) Set Field name.
 * @method string getWidth() Obtain Truncation length.
 * @method void setWidth(string $Width) Set Truncation length.
 */
class TruncatePartitioning extends AbstractModel
{
    /**
     * @var string Field name.
     */
    public $FiledName;

    /**
     * @var string Truncation length.
     */
    public $Width;

    /**
     * @param string $FiledName Field name.
     * @param string $Width Truncation length.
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
        if (array_key_exists("FiledName",$param) and $param["FiledName"] !== null) {
            $this->FiledName = $param["FiledName"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }
    }
}
