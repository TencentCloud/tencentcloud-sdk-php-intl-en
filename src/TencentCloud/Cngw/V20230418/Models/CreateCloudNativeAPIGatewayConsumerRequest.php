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
 * CreateCloudNativeAPIGatewayConsumer request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance id.</p>
 * @method string getName() Obtain <p>Consumer name, up to 60 characters. It must be unique within the same gateway.</p>
 * @method void setName(string $Name) Set <p>Consumer name, up to 60 characters. It must be unique within the same gateway.</p>
 * @method string getPriority() Obtain <p>Priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
 * @method void setPriority(string $Priority) Set <p>Priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
 * @method string getDescription() Obtain <p>Consumer description, up to 200 characters.</p>
 * @method void setDescription(string $Description) Set <p>Consumer description, up to 200 characters.</p>
 * @method string getOperationSource() Obtain <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
 * @method void setOperationSource(string $OperationSource) Set <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
 * @method string getStatus() Obtain <p>Only CustomOrganization uses Active or Disabled. The default value is Active. Legacy does not add status behavior.</p>
 * @method void setStatus(string $Status) Set <p>Only CustomOrganization uses Active or Disabled. The default value is Active. Legacy does not add status behavior.</p>
 * @method string getSecretBindType() Obtain <p>Key association method. Select one of the three enumeration values. If not specified, the legacy logic is used (equivalent to None or Existing, depending on whether SecretKeyId is specified).</p><p>Valid values:</p><ul><li>Existing: Select an existing key</li><li>AutoGenerate: Automatically generate and associate a key</li><li>None: Do not associate a key for now</li></ul><p>Default value: None</p>
 * @method void setSecretBindType(string $SecretBindType) Set <p>Key association method. Select one of the three enumeration values. If not specified, the legacy logic is used (equivalent to None or Existing, depending on whether SecretKeyId is specified).</p><p>Valid values:</p><ul><li>Existing: Select an existing key</li><li>AutoGenerate: Automatically generate and associate a key</li><li>None: Do not associate a key for now</li></ul><p>Default value: None</p>
 * @method AutoSecretKey getAutoSecretKey() Obtain <p>Parameter body for automatically generating a key. Required only when SecretBindType=&quot;AutoGenerate&quot;. Do not include it in other branches, otherwise InvalidParameterValue.CreateError is returned.</p>
 * @method void setAutoSecretKey(AutoSecretKey $AutoSecretKey) Set <p>Parameter body for automatically generating a key. Required only when SecretBindType=&quot;AutoGenerate&quot;. Do not include it in other branches, otherwise InvalidParameterValue.CreateError is returned.</p>
 */
class CreateCloudNativeAPIGatewayConsumerRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Consumer name, up to 60 characters. It must be unique within the same gateway.</p>
     */
    public $Name;

    /**
     * @var string <p>Priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
     */
    public $Priority;

    /**
     * @var string <p>Consumer description, up to 200 characters.</p>
     */
    public $Description;

    /**
     * @var string <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
     */
    public $OperationSource;

    /**
     * @var string <p>Only CustomOrganization uses Active or Disabled. The default value is Active. Legacy does not add status behavior.</p>
     */
    public $Status;

    /**
     * @var string <p>Key association method. Select one of the three enumeration values. If not specified, the legacy logic is used (equivalent to None or Existing, depending on whether SecretKeyId is specified).</p><p>Valid values:</p><ul><li>Existing: Select an existing key</li><li>AutoGenerate: Automatically generate and associate a key</li><li>None: Do not associate a key for now</li></ul><p>Default value: None</p>
     */
    public $SecretBindType;

    /**
     * @var AutoSecretKey <p>Parameter body for automatically generating a key. Required only when SecretBindType=&quot;AutoGenerate&quot;. Do not include it in other branches, otherwise InvalidParameterValue.CreateError is returned.</p>
     */
    public $AutoSecretKey;

    /**
     * @param string $GatewayId <p>Gateway instance id.</p>
     * @param string $Name <p>Consumer name, up to 60 characters. It must be unique within the same gateway.</p>
     * @param string $Priority <p>Priority.</p><p>Enumeration values:</p><ul><li>High: High priority</li><li>Medium: Medium priority</li><li>Low: Low priority</li></ul>
     * @param string $Description <p>Consumer description, up to 200 characters.</p>
     * @param string $OperationSource <p>Call business source. Valid values: Legacy and CustomOrganization. If omitted or an empty string, Legacy is used. Legacy retains the original behavior. CustomOrganization is used for custom organization structures. This field does not replace authentication, does not change resource ownership, and does not override RequestSource. The source is stored in the request content of the operation record.</p>
     * @param string $Status <p>Only CustomOrganization uses Active or Disabled. The default value is Active. Legacy does not add status behavior.</p>
     * @param string $SecretBindType <p>Key association method. Select one of the three enumeration values. If not specified, the legacy logic is used (equivalent to None or Existing, depending on whether SecretKeyId is specified).</p><p>Valid values:</p><ul><li>Existing: Select an existing key</li><li>AutoGenerate: Automatically generate and associate a key</li><li>None: Do not associate a key for now</li></ul><p>Default value: None</p>
     * @param AutoSecretKey $AutoSecretKey <p>Parameter body for automatically generating a key. Required only when SecretBindType=&quot;AutoGenerate&quot;. Do not include it in other branches, otherwise InvalidParameterValue.CreateError is returned.</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("OperationSource",$param) and $param["OperationSource"] !== null) {
            $this->OperationSource = $param["OperationSource"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("SecretBindType",$param) and $param["SecretBindType"] !== null) {
            $this->SecretBindType = $param["SecretBindType"];
        }

        if (array_key_exists("AutoSecretKey",$param) and $param["AutoSecretKey"] !== null) {
            $this->AutoSecretKey = new AutoSecretKey();
            $this->AutoSecretKey->deserialize($param["AutoSecretKey"]);
        }
    }
}
