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
 * Configuration of the gRPC check for the inference probe.
 *
 * @method integer getPort() Obtain <p>Probe port</p><p>Default value: 0</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
 * @method void setPort(integer $Port) Set <p>Probe port</p><p>Default value: 0</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
 * @method string getService() Obtain <p>Probe service name.</p><p>Input limit: Up to 256 characters.</p><p>If not specified, the default behavior defined by gRPC is used.</p>
 * @method void setService(string $Service) Set <p>Probe service name.</p><p>Input limit: Up to 256 characters.</p><p>If not specified, the default behavior defined by gRPC is used.</p>
 */
class InferenceProbeGRPCConfig extends AbstractModel
{
    /**
     * @var integer <p>Probe port</p><p>Default value: 0</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
     */
    public $Port;

    /**
     * @var string <p>Probe service name.</p><p>Input limit: Up to 256 characters.</p><p>If not specified, the default behavior defined by gRPC is used.</p>
     */
    public $Service;

    /**
     * @param integer $Port <p>Probe port</p><p>Default value: 0</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
     * @param string $Service <p>Probe service name.</p><p>Input limit: Up to 256 characters.</p><p>If not specified, the default behavior defined by gRPC is used.</p>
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
        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Service",$param) and $param["Service"] !== null) {
            $this->Service = $param["Service"];
        }
    }
}
