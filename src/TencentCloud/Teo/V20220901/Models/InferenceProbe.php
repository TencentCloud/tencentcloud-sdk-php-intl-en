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
 * Inference probe.
 *
 * @method string getProbeType() Obtain <p>Probe check type.</p><p>Valid values:</p><ul><li>HTTPGet: HTTP GET check</li><li>TCPSocket: TCP socket check</li><li>GRPC: GRPC check</li></ul><p>Default value: HTTPGet</p>
 * @method void setProbeType(string $ProbeType) Set <p>Probe check type.</p><p>Valid values:</p><ul><li>HTTPGet: HTTP GET check</li><li>TCPSocket: TCP socket check</li><li>GRPC: GRPC check</li></ul><p>Default value: HTTPGet</p>
 * @method InferenceProbeHTTPGetConfig getHTTPGet() Obtain <p>HTTP GET request check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>HTTPGet</code>.</p><p> The probe is considered healthy when the HTTP response status code is greater than or equal to 200 and less than 400.</p>
 * @method void setHTTPGet(InferenceProbeHTTPGetConfig $HTTPGet) Set <p>HTTP GET request check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>HTTPGet</code>.</p><p> The probe is considered healthy when the HTTP response status code is greater than or equal to 200 and less than 400.</p>
 * @method InferenceProbeTCPSocketConfig getTCPSocket() Obtain <p>TCP socket check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>TCPSocket</code>.</p><p>The probe is considered healthy when a TCP connection is successfully established.</p>
 * @method void setTCPSocket(InferenceProbeTCPSocketConfig $TCPSocket) Set <p>TCP socket check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>TCPSocket</code>.</p><p>The probe is considered healthy when a TCP connection is successfully established.</p>
 * @method InferenceProbeGRPCConfig getGRPC() Obtain <p>GRPC check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>GRPC</code>.</p><p>Calls the gRPC health check API. The probe is considered healthy when the response <code>status</code> is <code>SERVING</code>.</p>
 * @method void setGRPC(InferenceProbeGRPCConfig $GRPC) Set <p>GRPC check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>GRPC</code>.</p><p>Calls the gRPC health check API. The probe is considered healthy when the response <code>status</code> is <code>SERVING</code>.</p>
 * @method integer getInitialDelaySeconds() Obtain <p>Initial delay time.</p><p>Valid range: [0, 600]</p><p>Unit: Seconds</p><p>Default value: 0</p>
 * @method void setInitialDelaySeconds(integer $InitialDelaySeconds) Set <p>Initial delay time.</p><p>Valid range: [0, 600]</p><p>Unit: Seconds</p><p>Default value: 0</p>
 * @method integer getPeriodSeconds() Obtain <p>Probe interval.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 10</p>
 * @method void setPeriodSeconds(integer $PeriodSeconds) Set <p>Probe interval.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 10</p>
 * @method integer getTimeoutSeconds() Obtain <p>Probe timeout.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 1</p>
 * @method void setTimeoutSeconds(integer $TimeoutSeconds) Set <p>Probe timeout.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 1</p>
 * @method integer getSuccessThreshold() Obtain <p>Probe success threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 1</p><p>The value is fixed at 1 for startup probes and liveness probes.</p>
 * @method void setSuccessThreshold(integer $SuccessThreshold) Set <p>Probe success threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 1</p><p>The value is fixed at 1 for startup probes and liveness probes.</p>
 * @method integer getFailureThreshold() Obtain <p>Probe failure threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 3</p>
 * @method void setFailureThreshold(integer $FailureThreshold) Set <p>Probe failure threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 3</p>
 */
class InferenceProbe extends AbstractModel
{
    /**
     * @var string <p>Probe check type.</p><p>Valid values:</p><ul><li>HTTPGet: HTTP GET check</li><li>TCPSocket: TCP socket check</li><li>GRPC: GRPC check</li></ul><p>Default value: HTTPGet</p>
     */
    public $ProbeType;

    /**
     * @var InferenceProbeHTTPGetConfig <p>HTTP GET request check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>HTTPGet</code>.</p><p> The probe is considered healthy when the HTTP response status code is greater than or equal to 200 and less than 400.</p>
     */
    public $HTTPGet;

    /**
     * @var InferenceProbeTCPSocketConfig <p>TCP socket check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>TCPSocket</code>.</p><p>The probe is considered healthy when a TCP connection is successfully established.</p>
     */
    public $TCPSocket;

    /**
     * @var InferenceProbeGRPCConfig <p>GRPC check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>GRPC</code>.</p><p>Calls the gRPC health check API. The probe is considered healthy when the response <code>status</code> is <code>SERVING</code>.</p>
     */
    public $GRPC;

    /**
     * @var integer <p>Initial delay time.</p><p>Valid range: [0, 600]</p><p>Unit: Seconds</p><p>Default value: 0</p>
     */
    public $InitialDelaySeconds;

    /**
     * @var integer <p>Probe interval.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 10</p>
     */
    public $PeriodSeconds;

    /**
     * @var integer <p>Probe timeout.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 1</p>
     */
    public $TimeoutSeconds;

    /**
     * @var integer <p>Probe success threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 1</p><p>The value is fixed at 1 for startup probes and liveness probes.</p>
     */
    public $SuccessThreshold;

    /**
     * @var integer <p>Probe failure threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 3</p>
     */
    public $FailureThreshold;

    /**
     * @param string $ProbeType <p>Probe check type.</p><p>Valid values:</p><ul><li>HTTPGet: HTTP GET check</li><li>TCPSocket: TCP socket check</li><li>GRPC: GRPC check</li></ul><p>Default value: HTTPGet</p>
     * @param InferenceProbeHTTPGetConfig $HTTPGet <p>HTTP GET request check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>HTTPGet</code>.</p><p> The probe is considered healthy when the HTTP response status code is greater than or equal to 200 and less than 400.</p>
     * @param InferenceProbeTCPSocketConfig $TCPSocket <p>TCP socket check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>TCPSocket</code>.</p><p>The probe is considered healthy when a TCP connection is successfully established.</p>
     * @param InferenceProbeGRPCConfig $GRPC <p>GRPC check configuration.</p><p>Input parameter restriction: required when <code>ProbeType</code> is set to <code>GRPC</code>.</p><p>Calls the gRPC health check API. The probe is considered healthy when the response <code>status</code> is <code>SERVING</code>.</p>
     * @param integer $InitialDelaySeconds <p>Initial delay time.</p><p>Valid range: [0, 600]</p><p>Unit: Seconds</p><p>Default value: 0</p>
     * @param integer $PeriodSeconds <p>Probe interval.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 10</p>
     * @param integer $TimeoutSeconds <p>Probe timeout.</p><p>Valid range: [1, 120]</p><p>Unit: Seconds</p><p>Default value: 1</p>
     * @param integer $SuccessThreshold <p>Probe success threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 1</p><p>The value is fixed at 1 for startup probes and liveness probes.</p>
     * @param integer $FailureThreshold <p>Probe failure threshold.</p><p>Valid range: [1, 120]</p><p>Unit: Times</p><p>Default value: 3</p>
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
        if (array_key_exists("ProbeType",$param) and $param["ProbeType"] !== null) {
            $this->ProbeType = $param["ProbeType"];
        }

        if (array_key_exists("HTTPGet",$param) and $param["HTTPGet"] !== null) {
            $this->HTTPGet = new InferenceProbeHTTPGetConfig();
            $this->HTTPGet->deserialize($param["HTTPGet"]);
        }

        if (array_key_exists("TCPSocket",$param) and $param["TCPSocket"] !== null) {
            $this->TCPSocket = new InferenceProbeTCPSocketConfig();
            $this->TCPSocket->deserialize($param["TCPSocket"]);
        }

        if (array_key_exists("GRPC",$param) and $param["GRPC"] !== null) {
            $this->GRPC = new InferenceProbeGRPCConfig();
            $this->GRPC->deserialize($param["GRPC"]);
        }

        if (array_key_exists("InitialDelaySeconds",$param) and $param["InitialDelaySeconds"] !== null) {
            $this->InitialDelaySeconds = $param["InitialDelaySeconds"];
        }

        if (array_key_exists("PeriodSeconds",$param) and $param["PeriodSeconds"] !== null) {
            $this->PeriodSeconds = $param["PeriodSeconds"];
        }

        if (array_key_exists("TimeoutSeconds",$param) and $param["TimeoutSeconds"] !== null) {
            $this->TimeoutSeconds = $param["TimeoutSeconds"];
        }

        if (array_key_exists("SuccessThreshold",$param) and $param["SuccessThreshold"] !== null) {
            $this->SuccessThreshold = $param["SuccessThreshold"];
        }

        if (array_key_exists("FailureThreshold",$param) and $param["FailureThreshold"] !== null) {
            $this->FailureThreshold = $param["FailureThreshold"];
        }
    }
}
