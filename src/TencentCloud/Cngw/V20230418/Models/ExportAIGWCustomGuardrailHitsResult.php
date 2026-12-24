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
 * Result of exporting custom guardrail hit records.
 *
 * @method string getFormat() Obtain <p>Actual export format.</p>
 * @method void setFormat(string $Format) Set <p>Actual export format.</p>
 * @method integer getRowCount() Obtain <p>Number of moderation records actually encoded into the exported content, up to 1000.</p>
 * @method void setRowCount(integer $RowCount) Set <p>Number of moderation records actually encoded into the exported content, up to 1000.</p>
 * @method boolean getTruncated() Obtain <p>Whether the export truncation condition of up to 1000 records per export is reached. If true, more records may exist. Narrow the time range and export them separately.</p>
 * @method void setTruncated(boolean $Truncated) Set <p>Whether the export truncation condition of up to 1000 records per export is reached. If true, more records may exist. Narrow the time range and export them separately.</p>
 * @method string getContent() Obtain <p>Base64-encoded string of the CSV/JSON file content. Decode it with Base64 before saving. It is not a download URL.</p>
 * @method void setContent(string $Content) Set <p>Base64-encoded string of the CSV/JSON file content. Decode it with Base64 before saving. It is not a download URL.</p>
 */
class ExportAIGWCustomGuardrailHitsResult extends AbstractModel
{
    /**
     * @var string <p>Actual export format.</p>
     */
    public $Format;

    /**
     * @var integer <p>Number of moderation records actually encoded into the exported content, up to 1000.</p>
     */
    public $RowCount;

    /**
     * @var boolean <p>Whether the export truncation condition of up to 1000 records per export is reached. If true, more records may exist. Narrow the time range and export them separately.</p>
     */
    public $Truncated;

    /**
     * @var string <p>Base64-encoded string of the CSV/JSON file content. Decode it with Base64 before saving. It is not a download URL.</p>
     */
    public $Content;

    /**
     * @param string $Format <p>Actual export format.</p>
     * @param integer $RowCount <p>Number of moderation records actually encoded into the exported content, up to 1000.</p>
     * @param boolean $Truncated <p>Whether the export truncation condition of up to 1000 records per export is reached. If true, more records may exist. Narrow the time range and export them separately.</p>
     * @param string $Content <p>Base64-encoded string of the CSV/JSON file content. Decode it with Base64 before saving. It is not a download URL.</p>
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
        if (array_key_exists("Format",$param) and $param["Format"] !== null) {
            $this->Format = $param["Format"];
        }

        if (array_key_exists("RowCount",$param) and $param["RowCount"] !== null) {
            $this->RowCount = $param["RowCount"];
        }

        if (array_key_exists("Truncated",$param) and $param["Truncated"] !== null) {
            $this->Truncated = $param["Truncated"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }
    }
}
