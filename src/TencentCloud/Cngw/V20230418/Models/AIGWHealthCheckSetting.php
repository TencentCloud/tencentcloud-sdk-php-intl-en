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
 * Configuration for defining custom health checks for kong plugins.
 *
 * @method string getHealthCheckType() Obtain <p>Health check type.</p><p>Valid values:</p><ul><li>MCP: Standard MCP.</li><li>HTTP: HTTP.</li></ul>
 * @method void setHealthCheckType(string $HealthCheckType) Set <p>Health check type.</p><p>Valid values:</p><ul><li>MCP: Standard MCP.</li><li>HTTP: HTTP.</li></ul>
 * @method integer getHealthCheckIntervalSecond() Obtain <p>Health check interval.</p>
 * @method void setHealthCheckIntervalSecond(integer $HealthCheckIntervalSecond) Set <p>Health check interval.</p>
 * @method integer getHealthCheckTimeout() Obtain <p>Health check timeout period.</p>
 * @method void setHealthCheckTimeout(integer $HealthCheckTimeout) Set <p>Health check timeout period.</p>
 * @method integer getHealthCheckFailThreshold() Obtain <p>Failure threshold for health checks.</p>
 * @method void setHealthCheckFailThreshold(integer $HealthCheckFailThreshold) Set <p>Failure threshold for health checks.</p>
 * @method integer getHealthCheckRecoverThreshold() Obtain <p>Recovery threshold for health checks.</p>
 * @method void setHealthCheckRecoverThreshold(integer $HealthCheckRecoverThreshold) Set <p>Recovery threshold for health checks.</p>
 * @method string getHealthCheckPath() Obtain <p>Health check path.</p>
 * @method void setHealthCheckPath(string $HealthCheckPath) Set <p>Health check path.</p>
 * @method string getHealthCheckMethod() Obtain <p>Health check method.</p>
 * @method void setHealthCheckMethod(string $HealthCheckMethod) Set <p>Health check method.</p>
 * @method array getHealthyHttpStatusRanges() Obtain <p>Custom status code range for health checks. Format of each item: ^\d{3}-\d{3}$. 200 ≤ start ≤ end ≤ 599. Up to 10 items.</p>
 * @method void setHealthyHttpStatusRanges(array $HealthyHttpStatusRanges) Set <p>Custom status code range for health checks. Format of each item: ^\d{3}-\d{3}$. 200 ≤ start ≤ end ≤ 599. Up to 10 items.</p>
 * @method array getHealthyHttpStatuses() Obtain <p>Custom status code array for health checks. 200 ≤ code ≤ 599. Up to 20 items.</p>
 * @method void setHealthyHttpStatuses(array $HealthyHttpStatuses) Set <p>Custom status code array for health checks. 200 ≤ code ≤ 599. Up to 20 items.</p>
 * @method string getHealthyStatusMode() Obtain <p>Status code mode.</p><p>Enumeration values:</p><ul><li>default: Built-in default determination (2xx). Non-empty sets are not accepted.</li><li>custom: Custom set. An empty set means no match. If not passed, the existing value is retained.</li></ul>
 * @method void setHealthyStatusMode(string $HealthyStatusMode) Set <p>Status code mode.</p><p>Enumeration values:</p><ul><li>default: Built-in default determination (2xx). Non-empty sets are not accepted.</li><li>custom: Custom set. An empty set means no match. If not passed, the existing value is retained.</li></ul>
 */
class AIGWHealthCheckSetting extends AbstractModel
{
    /**
     * @var string <p>Health check type.</p><p>Valid values:</p><ul><li>MCP: Standard MCP.</li><li>HTTP: HTTP.</li></ul>
     */
    public $HealthCheckType;

    /**
     * @var integer <p>Health check interval.</p>
     */
    public $HealthCheckIntervalSecond;

    /**
     * @var integer <p>Health check timeout period.</p>
     */
    public $HealthCheckTimeout;

    /**
     * @var integer <p>Failure threshold for health checks.</p>
     */
    public $HealthCheckFailThreshold;

    /**
     * @var integer <p>Recovery threshold for health checks.</p>
     */
    public $HealthCheckRecoverThreshold;

    /**
     * @var string <p>Health check path.</p>
     */
    public $HealthCheckPath;

    /**
     * @var string <p>Health check method.</p>
     */
    public $HealthCheckMethod;

    /**
     * @var array <p>Custom status code range for health checks. Format of each item: ^\d{3}-\d{3}$. 200 ≤ start ≤ end ≤ 599. Up to 10 items.</p>
     */
    public $HealthyHttpStatusRanges;

    /**
     * @var array <p>Custom status code array for health checks. 200 ≤ code ≤ 599. Up to 20 items.</p>
     */
    public $HealthyHttpStatuses;

    /**
     * @var string <p>Status code mode.</p><p>Enumeration values:</p><ul><li>default: Built-in default determination (2xx). Non-empty sets are not accepted.</li><li>custom: Custom set. An empty set means no match. If not passed, the existing value is retained.</li></ul>
     */
    public $HealthyStatusMode;

    /**
     * @param string $HealthCheckType <p>Health check type.</p><p>Valid values:</p><ul><li>MCP: Standard MCP.</li><li>HTTP: HTTP.</li></ul>
     * @param integer $HealthCheckIntervalSecond <p>Health check interval.</p>
     * @param integer $HealthCheckTimeout <p>Health check timeout period.</p>
     * @param integer $HealthCheckFailThreshold <p>Failure threshold for health checks.</p>
     * @param integer $HealthCheckRecoverThreshold <p>Recovery threshold for health checks.</p>
     * @param string $HealthCheckPath <p>Health check path.</p>
     * @param string $HealthCheckMethod <p>Health check method.</p>
     * @param array $HealthyHttpStatusRanges <p>Custom status code range for health checks. Format of each item: ^\d{3}-\d{3}$. 200 ≤ start ≤ end ≤ 599. Up to 10 items.</p>
     * @param array $HealthyHttpStatuses <p>Custom status code array for health checks. 200 ≤ code ≤ 599. Up to 20 items.</p>
     * @param string $HealthyStatusMode <p>Status code mode.</p><p>Enumeration values:</p><ul><li>default: Built-in default determination (2xx). Non-empty sets are not accepted.</li><li>custom: Custom set. An empty set means no match. If not passed, the existing value is retained.</li></ul>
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
        if (array_key_exists("HealthCheckType",$param) and $param["HealthCheckType"] !== null) {
            $this->HealthCheckType = $param["HealthCheckType"];
        }

        if (array_key_exists("HealthCheckIntervalSecond",$param) and $param["HealthCheckIntervalSecond"] !== null) {
            $this->HealthCheckIntervalSecond = $param["HealthCheckIntervalSecond"];
        }

        if (array_key_exists("HealthCheckTimeout",$param) and $param["HealthCheckTimeout"] !== null) {
            $this->HealthCheckTimeout = $param["HealthCheckTimeout"];
        }

        if (array_key_exists("HealthCheckFailThreshold",$param) and $param["HealthCheckFailThreshold"] !== null) {
            $this->HealthCheckFailThreshold = $param["HealthCheckFailThreshold"];
        }

        if (array_key_exists("HealthCheckRecoverThreshold",$param) and $param["HealthCheckRecoverThreshold"] !== null) {
            $this->HealthCheckRecoverThreshold = $param["HealthCheckRecoverThreshold"];
        }

        if (array_key_exists("HealthCheckPath",$param) and $param["HealthCheckPath"] !== null) {
            $this->HealthCheckPath = $param["HealthCheckPath"];
        }

        if (array_key_exists("HealthCheckMethod",$param) and $param["HealthCheckMethod"] !== null) {
            $this->HealthCheckMethod = $param["HealthCheckMethod"];
        }

        if (array_key_exists("HealthyHttpStatusRanges",$param) and $param["HealthyHttpStatusRanges"] !== null) {
            $this->HealthyHttpStatusRanges = $param["HealthyHttpStatusRanges"];
        }

        if (array_key_exists("HealthyHttpStatuses",$param) and $param["HealthyHttpStatuses"] !== null) {
            $this->HealthyHttpStatuses = $param["HealthyHttpStatuses"];
        }

        if (array_key_exists("HealthyStatusMode",$param) and $param["HealthyStatusMode"] !== null) {
            $this->HealthyStatusMode = $param["HealthyStatusMode"];
        }
    }
}
