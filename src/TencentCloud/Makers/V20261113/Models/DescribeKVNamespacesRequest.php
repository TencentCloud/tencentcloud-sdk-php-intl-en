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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeKVNamespaces request structure.
 *
 * @method string getZoneId() Obtain <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method string getNamespaceId() Obtain <p>Exact match filter for namespace ID. It must contain at least one non-whitespace character.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>Exact match filter for namespace ID. It must contain at least one non-whitespace character.</p>
 * @method string getName() Obtain <p>Exact match filter by name. Fuzzy match with LIKE is not supported. The value must be 1–63 ASCII letters, digits, underscores, or hyphens.</p>
 * @method void setName(string $Name) Set <p>Exact match filter by name. Fuzzy match with LIKE is not supported. The value must be 1–63 ASCII letters, digits, underscores, or hyphens.</p>
 * @method integer getOffset() Obtain <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
 * @method integer getLimit() Obtain <p>Maximum number of rows to return per page. The value must be an integer from 1 to 100. Default value: 20.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of rows to return per page. The value must be an integer from 1 to 100. Default value: 20.</p>
 */
class DescribeKVNamespacesRequest extends AbstractModel
{
    /**
     * @var string <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Exact match filter for namespace ID. It must contain at least one non-whitespace character.</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>Exact match filter by name. Fuzzy match with LIKE is not supported. The value must be 1–63 ASCII letters, digits, underscores, or hyphens.</p>
     */
    public $Name;

    /**
     * @var integer <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Maximum number of rows to return per page. The value must be an integer from 1 to 100. Default value: 20.</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     * @param string $NamespaceId <p>Exact match filter for namespace ID. It must contain at least one non-whitespace character.</p>
     * @param string $Name <p>Exact match filter by name. Fuzzy match with LIKE is not supported. The value must be 1–63 ASCII letters, digits, underscores, or hyphens.</p>
     * @param integer $Offset <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
     * @param integer $Limit <p>Maximum number of rows to return per page. The value must be an integer from 1 to 100. Default value: 20.</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("NamespaceId",$param) and $param["NamespaceId"] !== null) {
            $this->NamespaceId = $param["NamespaceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
