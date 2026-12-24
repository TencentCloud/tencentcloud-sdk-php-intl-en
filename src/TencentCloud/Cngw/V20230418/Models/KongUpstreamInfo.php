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
 * Backend configuration of the service.
 *
 * @method string getAlgorithm() Obtain Load balancing algorithm. Default value: round-robin. Other supported values: least-connections and consisten_hashing.
 * @method void setAlgorithm(string $Algorithm) Set Load balancing algorithm. Default value: round-robin. Other supported values: least-connections and consisten_hashing.
 * @method integer getAutoScalingCvmPort() Obtain Port of the CVM AS group.
 * @method void setAutoScalingCvmPort(integer $AutoScalingCvmPort) Set Port of the CVM AS group.
 * @method string getAutoScalingGroupID() Obtain ID of the CVM AS group.
 * @method void setAutoScalingGroupID(string $AutoScalingGroupID) Set ID of the CVM AS group.
 * @method string getAutoScalingHookStatus() Obtain Lifecycle hook status of the CVM AS group.
 * @method void setAutoScalingHookStatus(string $AutoScalingHookStatus) Set Lifecycle hook status of the CVM AS group.
 * @method string getAutoScalingTatCmdStatus() Obtain Status of the CVM TAT command used by the CVM AS group.
 * @method void setAutoScalingTatCmdStatus(string $AutoScalingTatCmdStatus) Set Status of the CVM TAT command used by the CVM AS group.
 * @method string getHealthStatus() Obtain upstream health status. Valid values: HEALTHY, UNHEALTHY, HEALTHCHECKS_OFF, and NONE.
 * @method void setHealthStatus(string $HealthStatus) Set upstream health status. Valid values: HEALTHY, UNHEALTHY, HEALTHCHECKS_OFF, and NONE.
 * @method string getHost() Obtain IP or domain name.
 * @method void setHost(string $Host) Set IP or domain name.
 * @method string getNamespace() Obtain Namespace.
 * @method void setNamespace(string $Namespace) Set Namespace.
 * @method integer getPort() Obtain Port.
 * @method void setPort(integer $Port) Set Port.
 * @method string getRealSourceType() Obtain Exact type of the service source. Pass in the type when creating a service source.
 * @method void setRealSourceType(string $RealSourceType) Set Exact type of the service source. Pass in the type when creating a service source.
 * @method boolean getScfCamAuthEnable() Obtain Indicates whether CAM authentication is enabled for SCF. If this parameter is not specified, CAM authentication is enabled by default (true).
 * @method void setScfCamAuthEnable(boolean $ScfCamAuthEnable) Set Indicates whether CAM authentication is enabled for SCF. If this parameter is not specified, CAM authentication is enabled by default (true).
 * @method boolean getScfIsBase64Encoded() Obtain Indicates whether Base64 encoding is enabled for SCF. The default value is false.
 * @method void setScfIsBase64Encoded(boolean $ScfIsBase64Encoded) Set Indicates whether Base64 encoding is enabled for SCF. The default value is false.
 * @method boolean getScfIsIntegratedResponse() Obtain Indicates whether response integration is enabled for SCF. The default value is false.
 * @method void setScfIsIntegratedResponse(boolean $ScfIsIntegratedResponse) Set Indicates whether response integration is enabled for SCF. The default value is false.
 * @method string getScfLambdaName() Obtain SCF function name.
 * @method void setScfLambdaName(string $ScfLambdaName) Set SCF function name.
 * @method string getScfLambdaQualifier() Obtain SCF function version.
 * @method void setScfLambdaQualifier(string $ScfLambdaQualifier) Set SCF function version.
 * @method string getScfNamespace() Obtain SCF function namespace.
 * @method void setScfNamespace(string $ScfNamespace) Set SCF function namespace.
 * @method string getScfType() Obtain SCF function type.
 * @method void setScfType(string $ScfType) Set SCF function type.
 * @method string getServiceName() Obtain Name of the service in the registry or Kubernetes.
 * @method void setServiceName(string $ServiceName) Set Name of the service in the registry or Kubernetes.
 * @method integer getSlowStart() Obtain Cold start time, in seconds.
 * @method void setSlowStart(integer $SlowStart) Set Cold start time, in seconds.
 * @method string getSourceID() Obtain Service source ID.
 * @method void setSourceID(string $SourceID) Set Service source ID.
 * @method string getSourceName() Obtain Name of the service source.
 * @method void setSourceName(string $SourceName) Set Name of the service source.
 * @method string getSourceType() Obtain Service source type.
 * @method void setSourceType(string $SourceType) Set Service source type.
 * @method array getTargets() Obtain Provided when the service backend type is IPList.
 * @method void setTargets(array $Targets) Set Provided when the service backend type is IPList.
 */
class KongUpstreamInfo extends AbstractModel
{
    /**
     * @var string Load balancing algorithm. Default value: round-robin. Other supported values: least-connections and consisten_hashing.
     */
    public $Algorithm;

    /**
     * @var integer Port of the CVM AS group.
     */
    public $AutoScalingCvmPort;

    /**
     * @var string ID of the CVM AS group.
     */
    public $AutoScalingGroupID;

    /**
     * @var string Lifecycle hook status of the CVM AS group.
     */
    public $AutoScalingHookStatus;

    /**
     * @var string Status of the CVM TAT command used by the CVM AS group.
     */
    public $AutoScalingTatCmdStatus;

    /**
     * @var string upstream health status. Valid values: HEALTHY, UNHEALTHY, HEALTHCHECKS_OFF, and NONE.
     */
    public $HealthStatus;

    /**
     * @var string IP or domain name.
     */
    public $Host;

    /**
     * @var string Namespace.
     */
    public $Namespace;

    /**
     * @var integer Port.
     */
    public $Port;

    /**
     * @var string Exact type of the service source. Pass in the type when creating a service source.
     */
    public $RealSourceType;

    /**
     * @var boolean Indicates whether CAM authentication is enabled for SCF. If this parameter is not specified, CAM authentication is enabled by default (true).
     */
    public $ScfCamAuthEnable;

    /**
     * @var boolean Indicates whether Base64 encoding is enabled for SCF. The default value is false.
     */
    public $ScfIsBase64Encoded;

    /**
     * @var boolean Indicates whether response integration is enabled for SCF. The default value is false.
     */
    public $ScfIsIntegratedResponse;

    /**
     * @var string SCF function name.
     */
    public $ScfLambdaName;

    /**
     * @var string SCF function version.
     */
    public $ScfLambdaQualifier;

    /**
     * @var string SCF function namespace.
     */
    public $ScfNamespace;

    /**
     * @var string SCF function type.
     */
    public $ScfType;

    /**
     * @var string Name of the service in the registry or Kubernetes.
     */
    public $ServiceName;

    /**
     * @var integer Cold start time, in seconds.
     */
    public $SlowStart;

    /**
     * @var string Service source ID.
     */
    public $SourceID;

    /**
     * @var string Name of the service source.
     */
    public $SourceName;

    /**
     * @var string Service source type.
     */
    public $SourceType;

    /**
     * @var array Provided when the service backend type is IPList.
     */
    public $Targets;

    /**
     * @param string $Algorithm Load balancing algorithm. Default value: round-robin. Other supported values: least-connections and consisten_hashing.
     * @param integer $AutoScalingCvmPort Port of the CVM AS group.
     * @param string $AutoScalingGroupID ID of the CVM AS group.
     * @param string $AutoScalingHookStatus Lifecycle hook status of the CVM AS group.
     * @param string $AutoScalingTatCmdStatus Status of the CVM TAT command used by the CVM AS group.
     * @param string $HealthStatus upstream health status. Valid values: HEALTHY, UNHEALTHY, HEALTHCHECKS_OFF, and NONE.
     * @param string $Host IP or domain name.
     * @param string $Namespace Namespace.
     * @param integer $Port Port.
     * @param string $RealSourceType Exact type of the service source. Pass in the type when creating a service source.
     * @param boolean $ScfCamAuthEnable Indicates whether CAM authentication is enabled for SCF. If this parameter is not specified, CAM authentication is enabled by default (true).
     * @param boolean $ScfIsBase64Encoded Indicates whether Base64 encoding is enabled for SCF. The default value is false.
     * @param boolean $ScfIsIntegratedResponse Indicates whether response integration is enabled for SCF. The default value is false.
     * @param string $ScfLambdaName SCF function name.
     * @param string $ScfLambdaQualifier SCF function version.
     * @param string $ScfNamespace SCF function namespace.
     * @param string $ScfType SCF function type.
     * @param string $ServiceName Name of the service in the registry or Kubernetes.
     * @param integer $SlowStart Cold start time, in seconds.
     * @param string $SourceID Service source ID.
     * @param string $SourceName Name of the service source.
     * @param string $SourceType Service source type.
     * @param array $Targets Provided when the service backend type is IPList.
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
        if (array_key_exists("Algorithm",$param) and $param["Algorithm"] !== null) {
            $this->Algorithm = $param["Algorithm"];
        }

        if (array_key_exists("AutoScalingCvmPort",$param) and $param["AutoScalingCvmPort"] !== null) {
            $this->AutoScalingCvmPort = $param["AutoScalingCvmPort"];
        }

        if (array_key_exists("AutoScalingGroupID",$param) and $param["AutoScalingGroupID"] !== null) {
            $this->AutoScalingGroupID = $param["AutoScalingGroupID"];
        }

        if (array_key_exists("AutoScalingHookStatus",$param) and $param["AutoScalingHookStatus"] !== null) {
            $this->AutoScalingHookStatus = $param["AutoScalingHookStatus"];
        }

        if (array_key_exists("AutoScalingTatCmdStatus",$param) and $param["AutoScalingTatCmdStatus"] !== null) {
            $this->AutoScalingTatCmdStatus = $param["AutoScalingTatCmdStatus"];
        }

        if (array_key_exists("HealthStatus",$param) and $param["HealthStatus"] !== null) {
            $this->HealthStatus = $param["HealthStatus"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("RealSourceType",$param) and $param["RealSourceType"] !== null) {
            $this->RealSourceType = $param["RealSourceType"];
        }

        if (array_key_exists("ScfCamAuthEnable",$param) and $param["ScfCamAuthEnable"] !== null) {
            $this->ScfCamAuthEnable = $param["ScfCamAuthEnable"];
        }

        if (array_key_exists("ScfIsBase64Encoded",$param) and $param["ScfIsBase64Encoded"] !== null) {
            $this->ScfIsBase64Encoded = $param["ScfIsBase64Encoded"];
        }

        if (array_key_exists("ScfIsIntegratedResponse",$param) and $param["ScfIsIntegratedResponse"] !== null) {
            $this->ScfIsIntegratedResponse = $param["ScfIsIntegratedResponse"];
        }

        if (array_key_exists("ScfLambdaName",$param) and $param["ScfLambdaName"] !== null) {
            $this->ScfLambdaName = $param["ScfLambdaName"];
        }

        if (array_key_exists("ScfLambdaQualifier",$param) and $param["ScfLambdaQualifier"] !== null) {
            $this->ScfLambdaQualifier = $param["ScfLambdaQualifier"];
        }

        if (array_key_exists("ScfNamespace",$param) and $param["ScfNamespace"] !== null) {
            $this->ScfNamespace = $param["ScfNamespace"];
        }

        if (array_key_exists("ScfType",$param) and $param["ScfType"] !== null) {
            $this->ScfType = $param["ScfType"];
        }

        if (array_key_exists("ServiceName",$param) and $param["ServiceName"] !== null) {
            $this->ServiceName = $param["ServiceName"];
        }

        if (array_key_exists("SlowStart",$param) and $param["SlowStart"] !== null) {
            $this->SlowStart = $param["SlowStart"];
        }

        if (array_key_exists("SourceID",$param) and $param["SourceID"] !== null) {
            $this->SourceID = $param["SourceID"];
        }

        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("Targets",$param) and $param["Targets"] !== null) {
            $this->Targets = [];
            foreach ($param["Targets"] as $key => $value){
                $obj = new KongTarget();
                $obj->deserialize($value);
                array_push($this->Targets, $obj);
            }
        }
    }
}
