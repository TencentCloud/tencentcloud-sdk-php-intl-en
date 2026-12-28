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
 * BindKVNamespaceToProject request structure.
 *
 * @method string getZoneId() Obtain <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method string getNamespaceId() Obtain <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
 * @method string getProjectId() Obtain <p>ID of the project under the same site. It must contain at least one non-whitespace character.</p>
 * @method void setProjectId(string $ProjectId) Set <p>ID of the project under the same site. It must contain at least one non-whitespace character.</p>
 * @method string getVarName() Obtain <p>Binding variable name. It contains 1 to 63 letters, digits, or underscores, and cannot start with a digit. The exact name MAKERS_KV_CACHE is reserved for cache (case-sensitive).</p>
 * @method void setVarName(string $VarName) Set <p>Binding variable name. It contains 1 to 63 letters, digits, or underscores, and cannot start with a digit. The exact name MAKERS_KV_CACHE is reserved for cache (case-sensitive).</p>
 */
class BindKVNamespaceToProjectRequest extends AbstractModel
{
    /**
     * @var string <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
     */
    public $NamespaceId;

    /**
     * @var string <p>ID of the project under the same site. It must contain at least one non-whitespace character.</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Binding variable name. It contains 1 to 63 letters, digits, or underscores, and cannot start with a digit. The exact name MAKERS_KV_CACHE is reserved for cache (case-sensitive).</p>
     */
    public $VarName;

    /**
     * @param string $ZoneId <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     * @param string $NamespaceId <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
     * @param string $ProjectId <p>ID of the project under the same site. It must contain at least one non-whitespace character.</p>
     * @param string $VarName <p>Binding variable name. It contains 1 to 63 letters, digits, or underscores, and cannot start with a digit. The exact name MAKERS_KV_CACHE is reserved for cache (case-sensitive).</p>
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

        if (array_key_exists("VarName",$param) and $param["VarName"] !== null) {
            $this->VarName = $param["VarName"];
        }
    }
}
