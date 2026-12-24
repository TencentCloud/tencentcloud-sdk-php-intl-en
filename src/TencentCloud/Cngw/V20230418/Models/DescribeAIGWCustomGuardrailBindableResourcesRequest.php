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
 * DescribeAIGWCustomGuardrailBindableResources request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getResourceType() Obtain <p>Resource type: model_api, mcp_server, or agent_api.</p>
 * @method void setResourceType(string $ResourceType) Set <p>Resource type: model_api, mcp_server, or agent_api.</p>
 * @method string getPolicyId() Obtain <p>Current policy ID, used to exclude its own occupation.</p>
 * @method void setPolicyId(string $PolicyId) Set <p>Current policy ID, used to exclude its own occupation.</p>
 * @method string getKeyword() Obtain <p>Fuzzy search by resource name or path.</p>
 * @method void setKeyword(string $Keyword) Set <p>Fuzzy search by resource name or path.</p>
 * @method integer getOffset() Obtain <p>Pagination offset. Minimum value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset. Minimum value: 0.</p>
 * @method integer getLimit() Obtain <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
 */
class DescribeAIGWCustomGuardrailBindableResourcesRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>Resource type: model_api, mcp_server, or agent_api.</p>
     */
    public $ResourceType;

    /**
     * @var string <p>Current policy ID, used to exclude its own occupation.</p>
     */
    public $PolicyId;

    /**
     * @var string <p>Fuzzy search by resource name or path.</p>
     */
    public $Keyword;

    /**
     * @var integer <p>Pagination offset. Minimum value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
     */
    public $Limit;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ResourceType <p>Resource type: model_api, mcp_server, or agent_api.</p>
     * @param string $PolicyId <p>Current policy ID, used to exclude its own occupation.</p>
     * @param string $Keyword <p>Fuzzy search by resource name or path.</p>
     * @param integer $Offset <p>Pagination offset. Minimum value: 0.</p>
     * @param integer $Limit <p>Number of items per page. Value range: 1–100. Default value: 20.</p>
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
