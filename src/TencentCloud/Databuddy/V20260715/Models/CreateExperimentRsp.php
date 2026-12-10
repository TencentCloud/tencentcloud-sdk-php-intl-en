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
 * Create experiment response
 *
 * @method string getExperimentId() Obtain ID of the created experiment
 * @method void setExperimentId(string $ExperimentId) Set ID of the created experiment
 */
class CreateExperimentRsp extends AbstractModel
{
    /**
     * @var string ID of the created experiment
     */
    public $ExperimentId;

    /**
     * @param string $ExperimentId ID of the created experiment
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
        if (array_key_exists("ExperimentId",$param) and $param["ExperimentId"] !== null) {
            $this->ExperimentId = $param["ExperimentId"];
        }
    }
}
