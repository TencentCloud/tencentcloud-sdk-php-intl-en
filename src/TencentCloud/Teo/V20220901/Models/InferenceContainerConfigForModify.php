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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Modification parameters for the inference service container configuration.
 *
 * @method string getImageType() Obtain <p>Image type. Valid values: <li>TCR: Image from Tencent Cloud Container Registry.</li></p>
 * @method void setImageType(string $ImageType) Set <p>Image type. Valid values: <li>TCR: Image from Tencent Cloud Container Registry.</li></p>
 * @method InferenceTCRRepositoryConfig getTcrRepositoryConfig() Obtain <p>TCR image repository information. Required when ImageType is TCR.</p>
 * @method void setTcrRepositoryConfig(InferenceTCRRepositoryConfig $TcrRepositoryConfig) Set <p>TCR image repository information. Required when ImageType is TCR.</p>
 * @method string getStartupCommand() Obtain <p>Command executed at container startup. If not specified, the Entrypoint/CMD of the image is used by default. A maximum of 1024 characters is supported.</p>
 * @method void setStartupCommand(string $StartupCommand) Set <p>Command executed at container startup. If not specified, the Entrypoint/CMD of the image is used by default. A maximum of 1024 characters is supported.</p>
 * @method array getEnvironmentVariables() Obtain <p>Environment variables for the container runtime. A maximum of 50 variables is supported.</p>
 * @method void setEnvironmentVariables(array $EnvironmentVariables) Set <p>Environment variables for the container runtime. A maximum of 50 variables is supported.</p>
 * @method InferenceHealthCheckConfig getHealthCheckConfig() Obtain <p>Container health check configuration.</p>
 * @method void setHealthCheckConfig(InferenceHealthCheckConfig $HealthCheckConfig) Set <p>Container health check configuration.</p>
 */
class InferenceContainerConfigForModify extends AbstractModel
{
    /**
     * @var string <p>Image type. Valid values: <li>TCR: Image from Tencent Cloud Container Registry.</li></p>
     */
    public $ImageType;

    /**
     * @var InferenceTCRRepositoryConfig <p>TCR image repository information. Required when ImageType is TCR.</p>
     */
    public $TcrRepositoryConfig;

    /**
     * @var string <p>Command executed at container startup. If not specified, the Entrypoint/CMD of the image is used by default. A maximum of 1024 characters is supported.</p>
     */
    public $StartupCommand;

    /**
     * @var array <p>Environment variables for the container runtime. A maximum of 50 variables is supported.</p>
     */
    public $EnvironmentVariables;

    /**
     * @var InferenceHealthCheckConfig <p>Container health check configuration.</p>
     */
    public $HealthCheckConfig;

    /**
     * @param string $ImageType <p>Image type. Valid values: <li>TCR: Image from Tencent Cloud Container Registry.</li></p>
     * @param InferenceTCRRepositoryConfig $TcrRepositoryConfig <p>TCR image repository information. Required when ImageType is TCR.</p>
     * @param string $StartupCommand <p>Command executed at container startup. If not specified, the Entrypoint/CMD of the image is used by default. A maximum of 1024 characters is supported.</p>
     * @param array $EnvironmentVariables <p>Environment variables for the container runtime. A maximum of 50 variables is supported.</p>
     * @param InferenceHealthCheckConfig $HealthCheckConfig <p>Container health check configuration.</p>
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
        if (array_key_exists("ImageType",$param) and $param["ImageType"] !== null) {
            $this->ImageType = $param["ImageType"];
        }

        if (array_key_exists("TcrRepositoryConfig",$param) and $param["TcrRepositoryConfig"] !== null) {
            $this->TcrRepositoryConfig = new InferenceTCRRepositoryConfig();
            $this->TcrRepositoryConfig->deserialize($param["TcrRepositoryConfig"]);
        }

        if (array_key_exists("StartupCommand",$param) and $param["StartupCommand"] !== null) {
            $this->StartupCommand = $param["StartupCommand"];
        }

        if (array_key_exists("EnvironmentVariables",$param) and $param["EnvironmentVariables"] !== null) {
            $this->EnvironmentVariables = [];
            foreach ($param["EnvironmentVariables"] as $key => $value){
                $obj = new InferenceEnvironmentVariable();
                $obj->deserialize($value);
                array_push($this->EnvironmentVariables, $obj);
            }
        }

        if (array_key_exists("HealthCheckConfig",$param) and $param["HealthCheckConfig"] !== null) {
            $this->HealthCheckConfig = new InferenceHealthCheckConfig();
            $this->HealthCheckConfig->deserialize($param["HealthCheckConfig"]);
        }
    }
}
