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
 * Information about the inference service.
 *
 * @method string getServiceId() Obtain <p>Inference service ID.</p>
 * @method void setServiceId(string $ServiceId) Set <p>Inference service ID.</p>
 * @method string getName() Obtain <p>Inference service name.</p>
 * @method void setName(string $Name) Set <p>Inference service name.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 * @method integer getListenPort() Obtain <p>Model service listening port.</p><p>Value range: [1024, 9999]</p>
 * @method void setListenPort(integer $ListenPort) Set <p>Model service listening port.</p><p>Value range: [1024, 9999]</p>
 * @method array getRequestPaths() Obtain <p>List of request paths for the inference service. A maximum of 20 paths is supported.</p>
 * @method void setRequestPaths(array $RequestPaths) Set <p>List of request paths for the inference service. A maximum of 20 paths is supported.</p>
 * @method array getContainers() Obtain <p>Container configuration of the inference service.</p>
 * @method void setContainers(array $Containers) Set <p>Container configuration of the inference service.</p>
 * @method InferenceResourceConfig getResourceConfig() Obtain <p>Resource configuration of the inference service.</p>
 * @method void setResourceConfig(InferenceResourceConfig $ResourceConfig) Set <p>Resource configuration of the inference service.</p>
 * @method InferenceAffinityConfig getAffinityConfig() Obtain <p>Affinity configuration of the inference service.</p>
 * @method void setAffinityConfig(InferenceAffinityConfig $AffinityConfig) Set <p>Affinity configuration of the inference service.</p>
 * @method string getStatus() Obtain <p>Inference service status, including the following: <li>Deploying: Deploying;</li><li>Running: Running;</li><li>Stopping: Stopping;</li><li>Stopped: Stopped;</li><li>Exception: Exception;</li><li>Banned: Banned.</li></p>
 * @method void setStatus(string $Status) Set <p>Inference service status, including the following: <li>Deploying: Deploying;</li><li>Running: Running;</li><li>Stopping: Stopping;</li><li>Stopped: Stopped;</li><li>Exception: Exception;</li><li>Banned: Banned.</li></p>
 * @method string getScalingStatus() Obtain <p>Scaling status. Valid values: <li>Normal: Running stably, with no ongoing scaling operations;</li><li>ScalingOut: Scaling out;</li><li>ScalingIn: Scaling in.</li></p>
 * @method void setScalingStatus(string $ScalingStatus) Set <p>Scaling status. Valid values: <li>Normal: Running stably, with no ongoing scaling operations;</li><li>ScalingOut: Scaling out;</li><li>ScalingIn: Scaling in.</li></p>
 * @method integer getCurrentInstanceCount() Obtain <p>Number of currently running instances.</p>
 * @method void setCurrentInstanceCount(integer $CurrentInstanceCount) Set <p>Number of currently running instances.</p>
 * @method string getInferenceURL() Obtain <p>Inference access address. You can access the underlying model for inference through this link.</p>
 * @method void setInferenceURL(string $InferenceURL) Set <p>Inference access address. You can access the underlying model for inference through this link.</p>
 * @method string getCreateTime() Obtain <p>Creation time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
 * @method void setCreateTime(string $CreateTime) Set <p>Creation time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
 * @method string getUpdateTime() Obtain <p>Last modified time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Last modified time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
 */
class InferenceService extends AbstractModel
{
    /**
     * @var string <p>Inference service ID.</p>
     */
    public $ServiceId;

    /**
     * @var string <p>Inference service name.</p>
     */
    public $Name;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @var integer <p>Model service listening port.</p><p>Value range: [1024, 9999]</p>
     */
    public $ListenPort;

    /**
     * @var array <p>List of request paths for the inference service. A maximum of 20 paths is supported.</p>
     */
    public $RequestPaths;

    /**
     * @var array <p>Container configuration of the inference service.</p>
     */
    public $Containers;

    /**
     * @var InferenceResourceConfig <p>Resource configuration of the inference service.</p>
     */
    public $ResourceConfig;

    /**
     * @var InferenceAffinityConfig <p>Affinity configuration of the inference service.</p>
     */
    public $AffinityConfig;

    /**
     * @var string <p>Inference service status, including the following: <li>Deploying: Deploying;</li><li>Running: Running;</li><li>Stopping: Stopping;</li><li>Stopped: Stopped;</li><li>Exception: Exception;</li><li>Banned: Banned.</li></p>
     */
    public $Status;

    /**
     * @var string <p>Scaling status. Valid values: <li>Normal: Running stably, with no ongoing scaling operations;</li><li>ScalingOut: Scaling out;</li><li>ScalingIn: Scaling in.</li></p>
     */
    public $ScalingStatus;

    /**
     * @var integer <p>Number of currently running instances.</p>
     */
    public $CurrentInstanceCount;

    /**
     * @var string <p>Inference access address. You can access the underlying model for inference through this link.</p>
     */
    public $InferenceURL;

    /**
     * @var string <p>Creation time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
     */
    public $CreateTime;

    /**
     * @var string <p>Last modified time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
     */
    public $UpdateTime;

    /**
     * @param string $ServiceId <p>Inference service ID.</p>
     * @param string $Name <p>Inference service name.</p>
     * @param string $Description <p>Description.</p>
     * @param integer $ListenPort <p>Model service listening port.</p><p>Value range: [1024, 9999]</p>
     * @param array $RequestPaths <p>List of request paths for the inference service. A maximum of 20 paths is supported.</p>
     * @param array $Containers <p>Container configuration of the inference service.</p>
     * @param InferenceResourceConfig $ResourceConfig <p>Resource configuration of the inference service.</p>
     * @param InferenceAffinityConfig $AffinityConfig <p>Affinity configuration of the inference service.</p>
     * @param string $Status <p>Inference service status, including the following: <li>Deploying: Deploying;</li><li>Running: Running;</li><li>Stopping: Stopping;</li><li>Stopped: Stopped;</li><li>Exception: Exception;</li><li>Banned: Banned.</li></p>
     * @param string $ScalingStatus <p>Scaling status. Valid values: <li>Normal: Running stably, with no ongoing scaling operations;</li><li>ScalingOut: Scaling out;</li><li>ScalingIn: Scaling in.</li></p>
     * @param integer $CurrentInstanceCount <p>Number of currently running instances.</p>
     * @param string $InferenceURL <p>Inference access address. You can access the underlying model for inference through this link.</p>
     * @param string $CreateTime <p>Creation time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
     * @param string $UpdateTime <p>Last modified time, in <a href="https://www.tencentcloud.com/document/product/266/11732?from_cn_redirect=1#I">ISO date format</a>.</p>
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
        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ListenPort",$param) and $param["ListenPort"] !== null) {
            $this->ListenPort = $param["ListenPort"];
        }

        if (array_key_exists("RequestPaths",$param) and $param["RequestPaths"] !== null) {
            $this->RequestPaths = $param["RequestPaths"];
        }

        if (array_key_exists("Containers",$param) and $param["Containers"] !== null) {
            $this->Containers = [];
            foreach ($param["Containers"] as $key => $value){
                $obj = new InferenceContainerConfig();
                $obj->deserialize($value);
                array_push($this->Containers, $obj);
            }
        }

        if (array_key_exists("ResourceConfig",$param) and $param["ResourceConfig"] !== null) {
            $this->ResourceConfig = new InferenceResourceConfig();
            $this->ResourceConfig->deserialize($param["ResourceConfig"]);
        }

        if (array_key_exists("AffinityConfig",$param) and $param["AffinityConfig"] !== null) {
            $this->AffinityConfig = new InferenceAffinityConfig();
            $this->AffinityConfig->deserialize($param["AffinityConfig"]);
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ScalingStatus",$param) and $param["ScalingStatus"] !== null) {
            $this->ScalingStatus = $param["ScalingStatus"];
        }

        if (array_key_exists("CurrentInstanceCount",$param) and $param["CurrentInstanceCount"] !== null) {
            $this->CurrentInstanceCount = $param["CurrentInstanceCount"];
        }

        if (array_key_exists("InferenceURL",$param) and $param["InferenceURL"] !== null) {
            $this->InferenceURL = $param["InferenceURL"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
