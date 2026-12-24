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
 * DeleteCloudNativeAPIGatewayAIServiceSource request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance ID.</p>
 * @method string getSourceId() Obtain <p>Service source id.</p>
 * @method void setSourceId(string $SourceId) Set <p>Service source id.</p>
 * @method string getSourceType() Obtain <p>Service source type.</p><p>Enumeration values:</p><ul><li>Registry: Common registry</li><li>MCPRegistry: MCP registry</li><li>DNS: Domain name service</li></ul>
 * @method void setSourceType(string $SourceType) Set <p>Service source type.</p><p>Enumeration values:</p><ul><li>Registry: Common registry</li><li>MCPRegistry: MCP registry</li><li>DNS: Domain name service</li></ul>
 */
class DeleteCloudNativeAPIGatewayAIServiceSourceRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Service source id.</p>
     */
    public $SourceId;

    /**
     * @var string <p>Service source type.</p><p>Enumeration values:</p><ul><li>Registry: Common registry</li><li>MCPRegistry: MCP registry</li><li>DNS: Domain name service</li></ul>
     */
    public $SourceType;

    /**
     * @param string $GatewayId <p>Instance ID.</p>
     * @param string $SourceId <p>Service source id.</p>
     * @param string $SourceType <p>Service source type.</p><p>Enumeration values:</p><ul><li>Registry: Common registry</li><li>MCPRegistry: MCP registry</li><li>DNS: Domain name service</li></ul>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }
    }
}
