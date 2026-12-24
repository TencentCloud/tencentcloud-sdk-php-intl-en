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
 * Number of compatible and breaking changes in version changes.
 *
 * @method integer getBreaking() Obtain <p>Number of breaking changes.</p>
 * @method void setBreaking(integer $Breaking) Set <p>Number of breaking changes.</p>
 * @method integer getCompatible() Obtain <p>Number of compatible changes.</p>
 * @method void setCompatible(integer $Compatible) Set <p>Number of compatible changes.</p>
 */
class AIGWChangeSummary extends AbstractModel
{
    /**
     * @var integer <p>Number of breaking changes.</p>
     */
    public $Breaking;

    /**
     * @var integer <p>Number of compatible changes.</p>
     */
    public $Compatible;

    /**
     * @param integer $Breaking <p>Number of breaking changes.</p>
     * @param integer $Compatible <p>Number of compatible changes.</p>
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
        if (array_key_exists("Breaking",$param) and $param["Breaking"] !== null) {
            $this->Breaking = $param["Breaking"];
        }

        if (array_key_exists("Compatible",$param) and $param["Compatible"] !== null) {
            $this->Compatible = $param["Compatible"];
        }
    }
}
