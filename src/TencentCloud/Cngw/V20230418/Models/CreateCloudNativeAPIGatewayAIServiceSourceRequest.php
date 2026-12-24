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
 * CreateCloudNativeAPIGatewayAIServiceSource request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance ID.</p>
 * @method string getSourceType() Obtain <p>Source type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: mcp registry</li><li>Database: Database</li></ul>
 * @method void setSourceType(string $SourceType) Set <p>Source type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: mcp registry</li><li>Database: Database</li></ul>
 * @method string getSourceName() Obtain <p>Service source name.</p>
 * @method void setSourceName(string $SourceName) Set <p>Service source name.</p>
 * @method string getSourceProduct() Obtain <p>Source product: - TSFNacos: TSF Nacos</p>
 * @method void setSourceProduct(string $SourceProduct) Set <p>Source product: - TSFNacos: TSF Nacos</p>
 * @method CNAPIGwAIServiceSourceInfo getSourceInfo() Obtain <p>Source details.</p>
 * @method void setSourceInfo(CNAPIGwAIServiceSourceInfo $SourceInfo) Set <p>Source details.</p>
 * @method string getDescription() Obtain <p>Description.</p>
 * @method void setDescription(string $Description) Set <p>Description.</p>
 */
class CreateCloudNativeAPIGatewayAIServiceSourceRequest extends AbstractModel
{
    /**
     * @var string <p>Instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Source type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: mcp registry</li><li>Database: Database</li></ul>
     */
    public $SourceType;

    /**
     * @var string <p>Service source name.</p>
     */
    public $SourceName;

    /**
     * @var string <p>Source product: - TSFNacos: TSF Nacos</p>
     */
    public $SourceProduct;

    /**
     * @var CNAPIGwAIServiceSourceInfo <p>Source details.</p>
     */
    public $SourceInfo;

    /**
     * @var string <p>Description.</p>
     */
    public $Description;

    /**
     * @param string $GatewayId <p>Instance ID.</p>
     * @param string $SourceType <p>Source type.</p><p>Enumeration values:</p><ul><li>MCPRegistry: mcp registry</li><li>Database: Database</li></ul>
     * @param string $SourceName <p>Service source name.</p>
     * @param string $SourceProduct <p>Source product: - TSFNacos: TSF Nacos</p>
     * @param CNAPIGwAIServiceSourceInfo $SourceInfo <p>Source details.</p>
     * @param string $Description <p>Description.</p>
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

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }

        if (array_key_exists("SourceProduct",$param) and $param["SourceProduct"] !== null) {
            $this->SourceProduct = $param["SourceProduct"];
        }

        if (array_key_exists("SourceInfo",$param) and $param["SourceInfo"] !== null) {
            $this->SourceInfo = new CNAPIGwAIServiceSourceInfo();
            $this->SourceInfo->deserialize($param["SourceInfo"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
