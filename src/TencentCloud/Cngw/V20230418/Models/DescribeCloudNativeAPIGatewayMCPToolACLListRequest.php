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
 * DescribeCloudNativeAPIGatewayMCPToolACLList request structure.
 *
 * @method string getGatewayId() Obtain <p>Gateway instance ID.</p>
 * @method void setGatewayId(string $GatewayId) Set <p>Gateway instance ID.</p>
 * @method string getServerId() Obtain <p>MCP service ID.</p>
 * @method void setServerId(string $ServerId) Set <p>MCP service ID.</p>
 * @method integer getLimit() Obtain <p>Page size.</p>
 * @method void setLimit(integer $Limit) Set <p>Page size.</p>
 * @method integer getOffset() Obtain <p>Pagination offset.</p>
 * @method void setOffset(integer $Offset) Set <p>Pagination offset.</p>
 * @method string getKeyword() Obtain <p>Search keyword.</p>
 * @method void setKeyword(string $Keyword) Set <p>Search keyword.</p>
 */
class DescribeCloudNativeAPIGatewayMCPToolACLListRequest extends AbstractModel
{
    /**
     * @var string <p>Gateway instance ID.</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP service ID.</p>
     */
    public $ServerId;

    /**
     * @var integer <p>Page size.</p>
     */
    public $Limit;

    /**
     * @var integer <p>Pagination offset.</p>
     */
    public $Offset;

    /**
     * @var string <p>Search keyword.</p>
     */
    public $Keyword;

    /**
     * @param string $GatewayId <p>Gateway instance ID.</p>
     * @param string $ServerId <p>MCP service ID.</p>
     * @param integer $Limit <p>Page size.</p>
     * @param integer $Offset <p>Pagination offset.</p>
     * @param string $Keyword <p>Search keyword.</p>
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

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }
    }
}
