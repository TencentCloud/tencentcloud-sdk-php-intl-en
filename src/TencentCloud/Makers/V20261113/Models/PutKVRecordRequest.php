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
 * PutKVRecord request structure.
 *
 * @method string getZoneId() Obtain <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
 * @method string getNamespaceId() Obtain <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
 * @method void setNamespaceId(string $NamespaceId) Set <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
 * @method string getKey() Obtain <p>UTF-8 text, 1–512 bytes. Spaces are preserved. C0/C1 control characters (including DEL) or unpaired UTF-16 surrogates are not allowed.</p>
 * @method void setKey(string $Key) Set <p>UTF-8 text, 1–512 bytes. Spaces are preserved. C0/C1 control characters (including DEL) or unpaired UTF-16 surrogates are not allowed.</p>
 * @method string getValue() Obtain <p>Non-empty UTF-8 text, 1–1048576 bytes (1 MiB). Unpaired UTF-16 surrogates are not allowed. Submit the text directly without Base64 encoding.</p>
 * @method void setValue(string $Value) Set <p>Non-empty UTF-8 text, 1–1048576 bytes (1 MiB). Unpaired UTF-16 surrogates are not allowed. Submit the text directly without Base64 encoding.</p>
 */
class PutKVRecordRequest extends AbstractModel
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
     * @var string <p>UTF-8 text, 1–512 bytes. Spaces are preserved. C0/C1 control characters (including DEL) or unpaired UTF-16 surrogates are not allowed.</p>
     */
    public $Key;

    /**
     * @var string <p>Non-empty UTF-8 text, 1–1048576 bytes (1 MiB). Unpaired UTF-16 surrogates are not allowed. Submit the text directly without Base64 encoding.</p>
     */
    public $Value;

    /**
     * @param string $ZoneId <p>Site ID. It must be explicitly specified and contain at least one non-whitespace character.</p>
     * @param string $NamespaceId <p>ID of the KV namespace under the site. It must contain at least one non-whitespace character.</p>
     * @param string $Key <p>UTF-8 text, 1–512 bytes. Spaces are preserved. C0/C1 control characters (including DEL) or unpaired UTF-16 surrogates are not allowed.</p>
     * @param string $Value <p>Non-empty UTF-8 text, 1–1048576 bytes (1 MiB). Unpaired UTF-16 surrogates are not allowed. Submit the text directly without Base64 encoding.</p>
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

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
