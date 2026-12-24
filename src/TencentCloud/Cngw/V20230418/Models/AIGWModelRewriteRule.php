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
 * Model name rewrite rule.
 *
 * @method string getSourceModel() Obtain <p>Original model.</p>
 * @method void setSourceModel(string $SourceModel) Set <p>Original model.</p>
 * @method string getTargetModel() Obtain <p>Target model.</p>
 * @method void setTargetModel(string $TargetModel) Set <p>Target model.</p>
 */
class AIGWModelRewriteRule extends AbstractModel
{
    /**
     * @var string <p>Original model.</p>
     */
    public $SourceModel;

    /**
     * @var string <p>Target model.</p>
     */
    public $TargetModel;

    /**
     * @param string $SourceModel <p>Original model.</p>
     * @param string $TargetModel <p>Target model.</p>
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
        if (array_key_exists("SourceModel",$param) and $param["SourceModel"] !== null) {
            $this->SourceModel = $param["SourceModel"];
        }

        if (array_key_exists("TargetModel",$param) and $param["TargetModel"] !== null) {
            $this->TargetModel = $param["TargetModel"];
        }
    }
}
