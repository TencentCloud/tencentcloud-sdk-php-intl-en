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
 * DescribeCloudNativeAPIGatewayMCPToolList request structure.
 *
 * @method string getGatewayId() Obtain <p>Instance id.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Instance id.</p>
 * @method string getServerId() Obtain <p>MCP service id.</p>
 * @method void setServerId(string $ServerId) Set <p>MCP service id.</p>
 * @method integer getLimit() Obtain <p>Number of items.</p><p>Value range: [1, 100].</p>
 * @method void setLimit(integer $Limit) Set <p>Number of items.</p><p>Value range: [1, 100].</p>
 * @method integer getOffset() Obtain <p>Start position.</p><p>Value range: [1, 100000].</p>
 * @method void setOffset(integer $Offset) Set <p>Start position.</p><p>Value range: [1, 100000].</p>
 * @method string getType() Obtain <p>Filters Tool types. If not specified, no filtering is performed.</p><p>Enumeration values:</p><ul><li>DB: Database table mapping</li><li>HTTP: Others</li></ul>
 * @method void setType(string $Type) Set <p>Filters Tool types. If not specified, no filtering is performed.</p><p>Enumeration values:</p><ul><li>DB: Database table mapping</li><li>HTTP: Others</li></ul>
 */
class DescribeCloudNativeAPIGatewayMCPToolListRequest extends AbstractModel
{
    /**
     * @var string <p>Instance id.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP service id.</p>
     */
    public $ServerId;

    /**
     * @var integer <p>Number of items.</p><p>Value range: [1, 100].</p>
     */
    public $Limit;

    /**
     * @var integer <p>Start position.</p><p>Value range: [1, 100000].</p>
     */
    public $Offset;

    /**
     * @var string <p>Filters Tool types. If not specified, no filtering is performed.</p><p>Enumeration values:</p><ul><li>DB: Database table mapping</li><li>HTTP: Others</li></ul>
     */
    public $Type;

    /**
     * @param string $GatewayId <p>Instance id.</p>
     * @param string $ServerId <p>MCP service id.</p>
     * @param integer $Limit <p>Number of items.</p><p>Value range: [1, 100].</p>
     * @param integer $Offset <p>Start position.</p><p>Value range: [1, 100000].</p>
     * @param string $Type <p>Filters Tool types. If not specified, no filtering is performed.</p><p>Enumeration values:</p><ul><li>DB: Database table mapping</li><li>HTTP: Others</li></ul>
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

        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
