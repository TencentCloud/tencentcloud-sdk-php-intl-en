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
 * DescribeKVKeys request structure.
 *
 * @method string getZoneId() Obtain <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method string getNamespaceId() Obtain <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
 * @method string getPrefix() Obtain <p>Filter by key prefix. Omit this parameter to disable filtering. If provided, it must be 1–512 bytes of UTF-8 text, with spaces preserved. C0/C1 control characters (including DEL) and unpaired UTF-16 surrogates are not allowed.</p>
 * @method void setPrefix(string $Prefix) Set <p>Filter by key prefix. Omit this parameter to disable filtering. If provided, it must be 1–512 bytes of UTF-8 text, with spaces preserved. C0/C1 control characters (including DEL) and unpaired UTF-16 surrogates are not allowed.</p>
 * @method string getCursor() Obtain <p>Opaque pagination cursor. It must be 1–4096 bytes of UTF-8 text, and unpaired UTF-16 surrogates are not allowed. Omit this parameter for the first page. For subsequent pages, pass the non-empty NextCursor from the previous page as-is. Do not pass an empty string.</p>
 * @method void setCursor(string $Cursor) Set <p>Opaque pagination cursor. It must be 1–4096 bytes of UTF-8 text, and unpaired UTF-16 surrogates are not allowed. Omit this parameter for the first page. For subsequent pages, pass the non-empty NextCursor from the previous page as-is. Do not pass an empty string.</p>
 * @method integer getLimit() Obtain <p>Maximum number of keys to return per page. If omitted, the default value is 20. Valid range: 1–1000.</p>
 * @method void setLimit(integer $Limit) Set <p>Maximum number of keys to return per page. If omitted, the default value is 20. Valid range: 1–1000.</p>
 */
class DescribeKVKeysRequest extends AbstractModel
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
     * @var string <p>Filter by key prefix. Omit this parameter to disable filtering. If provided, it must be 1–512 bytes of UTF-8 text, with spaces preserved. C0/C1 control characters (including DEL) and unpaired UTF-16 surrogates are not allowed.</p>
     */
    public $Prefix;

    /**
     * @var string <p>Opaque pagination cursor. It must be 1–4096 bytes of UTF-8 text, and unpaired UTF-16 surrogates are not allowed. Omit this parameter for the first page. For subsequent pages, pass the non-empty NextCursor from the previous page as-is. Do not pass an empty string.</p>
     */
    public $Cursor;

    /**
     * @var integer <p>Maximum number of keys to return per page. If omitted, the default value is 20. Valid range: 1–1000.</p>
     */
    public $Limit;

    /**
     * @param string $ZoneId <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     * @param string $NamespaceId <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
     * @param string $Prefix <p>Filter by key prefix. Omit this parameter to disable filtering. If provided, it must be 1–512 bytes of UTF-8 text, with spaces preserved. C0/C1 control characters (including DEL) and unpaired UTF-16 surrogates are not allowed.</p>
     * @param string $Cursor <p>Opaque pagination cursor. It must be 1–4096 bytes of UTF-8 text, and unpaired UTF-16 surrogates are not allowed. Omit this parameter for the first page. For subsequent pages, pass the non-empty NextCursor from the previous page as-is. Do not pass an empty string.</p>
     * @param integer $Limit <p>Maximum number of keys to return per page. If omitted, the default value is 20. Valid range: 1–1000.</p>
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

        if (array_key_exists("Prefix",$param) and $param["Prefix"] !== null) {
            $this->Prefix = $param["Prefix"];
        }

        if (array_key_exists("Cursor",$param) and $param["Cursor"] !== null) {
            $this->Cursor = $param["Cursor"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}
