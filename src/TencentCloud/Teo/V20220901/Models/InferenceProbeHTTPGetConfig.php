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
 * Configuration of the HTTP GET request for the inference probe.
 *
 * @method string getPath() Obtain <p>HTTP probe path.</p><p>Format: must start with <code>/</code> and can contain up to 256 characters.</p><p>Default value: <code>/health</code></p>
 * @method void setPath(string $Path) Set <p>HTTP probe path.</p><p>Format: must start with <code>/</code> and can contain up to 256 characters.</p><p>Default value: <code>/health</code></p>
 * @method integer getPort() Obtain <p>HTTP probe port.</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
 * @method void setPort(integer $Port) Set <p>HTTP probe port.</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
 */
class InferenceProbeHTTPGetConfig extends AbstractModel
{
    /**
     * @var string <p>HTTP probe path.</p><p>Format: must start with <code>/</code> and can contain up to 256 characters.</p><p>Default value: <code>/health</code></p>
     */
    public $Path;

    /**
     * @var integer <p>HTTP probe port.</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
     */
    public $Port;

    /**
     * @param string $Path <p>HTTP probe path.</p><p>Format: must start with <code>/</code> and can contain up to 256 characters.</p><p>Default value: <code>/health</code></p>
     * @param integer $Port <p>HTTP probe port.</p><p>If this parameter is left empty or set to <code>0</code>, the service <code>ListenPort</code> is used. If specified, the valid port range is <code>[1024, 9999]</code>.</p>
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
        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }
    }
}
