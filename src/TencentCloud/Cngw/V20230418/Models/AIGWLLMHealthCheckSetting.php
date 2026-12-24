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
 * AI gateway LLM health check configuration
 *
 * @method integer getHealthCheckFailThreshold() Obtain <p>Failure threshold for health checks.</p>
 * @method void setHealthCheckFailThreshold(integer $HealthCheckFailThreshold) Set <p>Failure threshold for health checks.</p>
 * @method integer getHealthCheckIntervalSecond() Obtain <p>Health check interval.</p>
 * @method void setHealthCheckIntervalSecond(integer $HealthCheckIntervalSecond) Set <p>Health check interval.</p>
 * @method integer getHealthCheckRecoverThreshold() Obtain <p>Recovery threshold for health checks.</p>
 * @method void setHealthCheckRecoverThreshold(integer $HealthCheckRecoverThreshold) Set <p>Recovery threshold for health checks.</p>
 * @method integer getHealthCheckTimeout() Obtain <p>Health check timeout period.</p>
 * @method void setHealthCheckTimeout(integer $HealthCheckTimeout) Set <p>Health check timeout period.</p>
 * @method string getHealthCheckPath() Obtain <p>Health check path.</p>
 * @method void setHealthCheckPath(string $HealthCheckPath) Set <p>Health check path.</p>
 */
class AIGWLLMHealthCheckSetting extends AbstractModel
{
    /**
     * @var integer <p>Failure threshold for health checks.</p>
     */
    public $HealthCheckFailThreshold;

    /**
     * @var integer <p>Health check interval.</p>
     */
    public $HealthCheckIntervalSecond;

    /**
     * @var integer <p>Recovery threshold for health checks.</p>
     */
    public $HealthCheckRecoverThreshold;

    /**
     * @var integer <p>Health check timeout period.</p>
     */
    public $HealthCheckTimeout;

    /**
     * @var string <p>Health check path.</p>
     */
    public $HealthCheckPath;

    /**
     * @param integer $HealthCheckFailThreshold <p>Failure threshold for health checks.</p>
     * @param integer $HealthCheckIntervalSecond <p>Health check interval.</p>
     * @param integer $HealthCheckRecoverThreshold <p>Recovery threshold for health checks.</p>
     * @param integer $HealthCheckTimeout <p>Health check timeout period.</p>
     * @param string $HealthCheckPath <p>Health check path.</p>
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
        if (array_key_exists("HealthCheckFailThreshold",$param) and $param["HealthCheckFailThreshold"] !== null) {
            $this->HealthCheckFailThreshold = $param["HealthCheckFailThreshold"];
        }

        if (array_key_exists("HealthCheckIntervalSecond",$param) and $param["HealthCheckIntervalSecond"] !== null) {
            $this->HealthCheckIntervalSecond = $param["HealthCheckIntervalSecond"];
        }

        if (array_key_exists("HealthCheckRecoverThreshold",$param) and $param["HealthCheckRecoverThreshold"] !== null) {
            $this->HealthCheckRecoverThreshold = $param["HealthCheckRecoverThreshold"];
        }

        if (array_key_exists("HealthCheckTimeout",$param) and $param["HealthCheckTimeout"] !== null) {
            $this->HealthCheckTimeout = $param["HealthCheckTimeout"];
        }

        if (array_key_exists("HealthCheckPath",$param) and $param["HealthCheckPath"] !== null) {
            $this->HealthCheckPath = $param["HealthCheckPath"];
        }
    }
}
