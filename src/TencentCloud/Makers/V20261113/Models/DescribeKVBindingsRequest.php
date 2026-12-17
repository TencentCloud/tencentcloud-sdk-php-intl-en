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
 * DescribeKVBindings request structure.
 *
 * @method string getZoneId() Obtain <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method string getNamespaceId() Obtain <p>Filters by exact namespace ID. It must contain at least one non-whitespace character.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>Filters by exact namespace ID. It must contain at least one non-whitespace character.</p>
 * @method string getProjectId() Obtain <p>Filters by exact project ID of the current site. It must contain at least one non-whitespace character.</p>
 * @method void setProjectId(string $ProjectId) Set <p>Filters by exact project ID of the current site. It must contain at least one non-whitespace character.</p>
 * @method integer getOffset() Obtain <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
 * @method void setOffset(integer $Offset) Set <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
 * @method integer getLimit() Obtain <p>Maximum number of rows to return per page. The value is an integer ranging from 1 to 100. Default value: 20.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of rows to return per page. The value is an integer ranging from 1 to 100. Default value: 20.</p>
 */
class DescribeKVBindingsRequest extends AbstractModel
{
    /**
     * @var string <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Filters by exact namespace ID. It must contain at least one non-whitespace character.</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>Filters by exact project ID of the current site. It must contain at least one non-whitespace character.</p>
     */
    public $ProjectId;

    /**
     * @var integer <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
     */
    public $Offset;

    /**
     * @var integer <p>Maximum number of rows to return per page. The value is an integer ranging from 1 to 100. Default value: 20.</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     * @param string $NamespaceId <p>Filters by exact namespace ID. It must contain at least one non-whitespace character.</p>
     * @param string $ProjectId <p>Filters by exact project ID of the current site. It must contain at least one non-whitespace character.</p>
     * @param integer $Offset <p>Offset from which to start returning rows (starting from 0, not a page number). Only non-negative safe integers are accepted. Default value: 0.</p>
     * @param integer $Limit <p>Maximum number of rows to return per page. The value is an integer ranging from 1 to 100. Default value: 20.</p>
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

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
