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
 * Database probe information
 *
 * @method string getVersion() Obtain <p>Detected database server version.</p>
 * @method void setVersion(string $Version) Set <p>Detected database server version.</p>
 * @method integer getLatencyMs() Obtain <p>Connection time consumed by this probe, in milliseconds.</p>
 * @method void setLatencyMs(integer $LatencyMs) Set <p>Connection time consumed by this probe, in milliseconds.</p>
 */
class AIGWAISourceProbeInfo extends AbstractModel
{
    /**
     * @var string <p>Detected database server version.</p>
     */
    public $Version;

    /**
     * @var integer <p>Connection time consumed by this probe, in milliseconds.</p>
     */
    public $LatencyMs;

    /**
     * @param string $Version <p>Detected database server version.</p>
     * @param integer $LatencyMs <p>Connection time consumed by this probe, in milliseconds.</p>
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
        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("LatencyMs",$param) and $param["LatencyMs"] !== null) {
            $this->LatencyMs = $param["LatencyMs"];
        }
    }
}
