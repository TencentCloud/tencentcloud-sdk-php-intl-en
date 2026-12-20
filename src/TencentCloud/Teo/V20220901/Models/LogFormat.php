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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Output format of real-time log shipping. You can use the FormatType parameter to directly specify a preset log output format (JSON Lines / csv), or customize a variant output format based on the preset format by using other parameters. For details, see [Custom Log Output Format](https://www.tencentcloud.com/document/product/1552/110448?from_cn_redirect=1).
 *
 * @method string getFormatType() Obtain <p>Log output format. Valid values:</p><ul><li>json: Use the preset log output format JSON Lines, where fields in a single log are presented as key-value pairs.</li><li>csv: Use the preset log output format csv, where only field values are presented in a single log, without field names.</li><li>template: Use a custom output template, which supports custom layout and concatenation in a single log according to the custom template. This must be used together with the RecordTemplate field.</li></ul>
 * @method void setFormatType(string $FormatType) Set <p>Log output format. Valid values:</p><ul><li>json: Use the preset log output format JSON Lines, where fields in a single log are presented as key-value pairs.</li><li>csv: Use the preset log output format csv, where only field values are presented in a single log, without field names.</li><li>template: Use a custom output template, which supports custom layout and concatenation in a single log according to the custom template. This must be used together with the RecordTemplate field.</li></ul>
 * @method string getBatchPrefix() Obtain <p>String added before each log shipping batch. Each log shipping batch may contain multiple log records.</p>
 * @method void setBatchPrefix(string $BatchPrefix) Set <p>String added before each log shipping batch. Each log shipping batch may contain multiple log records.</p>
 * @method string getBatchSuffix() Obtain <p>String appended after each log shipping batch.</p>
 * @method void setBatchSuffix(string $BatchSuffix) Set <p>String appended after each log shipping batch.</p>
 * @method string getRecordPrefix() Obtain <p>Log prefix, a string added before each log record.</p>
 * @method void setRecordPrefix(string $RecordPrefix) Set <p>Log prefix, a string added before each log record.</p>
 * @method string getRecordSuffix() Obtain <p>Log suffix, a string appended after each log record.</p>
 * @method void setRecordSuffix(string $RecordSuffix) Set <p>Log suffix, a string appended after each log record.</p>
 * @method string getRecordDelimiter() Obtain <p>Log delimiter, a string inserted between log records as a separator. Valid values:</p><ul><li>\n: Line break</li><li>\t: Tab</li><li>,: Halfwidth comma</li></ul>
 * @method void setRecordDelimiter(string $RecordDelimiter) Set <p>Log delimiter, a string inserted between log records as a separator. Valid values:</p><ul><li>\n: Line break</li><li>\t: Tab</li><li>,: Halfwidth comma</li></ul>
 * @method string getRecordTemplate() Obtain <p>Log template, the output template for a single log, with a length limit of 4 KB. It takes effect only when FormatType = template. It supports custom layout and concatenation of configured push fields according to the template.</p>
 * @method void setRecordTemplate(string $RecordTemplate) Set <p>Log template, the output template for a single log, with a length limit of 4 KB. It takes effect only when FormatType = template. It supports custom layout and concatenation of configured push fields according to the template.</p>
 * @method string getFieldDelimiter() Obtain <p>Field delimiter, a string inserted between fields within a single log record as a separator. It takes effect only when FormatType = csv. Valid values:<ul><li>\t: Tab</li><li>,: Halfwidth comma</li><li>;: Halfwidth semicolon</li></ul></p>
 * @method void setFieldDelimiter(string $FieldDelimiter) Set <p>Field delimiter, a string inserted between fields within a single log record as a separator. It takes effect only when FormatType = csv. Valid values:<ul><li>\t: Tab</li><li>,: Halfwidth comma</li><li>;: Halfwidth semicolon</li></ul></p>
 */
class LogFormat extends AbstractModel
{
    /**
     * @var string <p>Log output format. Valid values:</p><ul><li>json: Use the preset log output format JSON Lines, where fields in a single log are presented as key-value pairs.</li><li>csv: Use the preset log output format csv, where only field values are presented in a single log, without field names.</li><li>template: Use a custom output template, which supports custom layout and concatenation in a single log according to the custom template. This must be used together with the RecordTemplate field.</li></ul>
     */
    public $FormatType;

    /**
     * @var string <p>String added before each log shipping batch. Each log shipping batch may contain multiple log records.</p>
     */
    public $BatchPrefix;

    /**
     * @var string <p>String appended after each log shipping batch.</p>
     */
    public $BatchSuffix;

    /**
     * @var string <p>Log prefix, a string added before each log record.</p>
     */
    public $RecordPrefix;

    /**
     * @var string <p>Log suffix, a string appended after each log record.</p>
     */
    public $RecordSuffix;

    /**
     * @var string <p>Log delimiter, a string inserted between log records as a separator. Valid values:</p><ul><li>\n: Line break</li><li>\t: Tab</li><li>,: Halfwidth comma</li></ul>
     */
    public $RecordDelimiter;

    /**
     * @var string <p>Log template, the output template for a single log, with a length limit of 4 KB. It takes effect only when FormatType = template. It supports custom layout and concatenation of configured push fields according to the template.</p>
     */
    public $RecordTemplate;

    /**
     * @var string <p>Field delimiter, a string inserted between fields within a single log record as a separator. It takes effect only when FormatType = csv. Valid values:<ul><li>\t: Tab</li><li>,: Halfwidth comma</li><li>;: Halfwidth semicolon</li></ul></p>
     */
    public $FieldDelimiter;

    /**
     * @param string $FormatType <p>Log output format. Valid values:</p><ul><li>json: Use the preset log output format JSON Lines, where fields in a single log are presented as key-value pairs.</li><li>csv: Use the preset log output format csv, where only field values are presented in a single log, without field names.</li><li>template: Use a custom output template, which supports custom layout and concatenation in a single log according to the custom template. This must be used together with the RecordTemplate field.</li></ul>
     * @param string $BatchPrefix <p>String added before each log shipping batch. Each log shipping batch may contain multiple log records.</p>
     * @param string $BatchSuffix <p>String appended after each log shipping batch.</p>
     * @param string $RecordPrefix <p>Log prefix, a string added before each log record.</p>
     * @param string $RecordSuffix <p>Log suffix, a string appended after each log record.</p>
     * @param string $RecordDelimiter <p>Log delimiter, a string inserted between log records as a separator. Valid values:</p><ul><li>\n: Line break</li><li>\t: Tab</li><li>,: Halfwidth comma</li></ul>
     * @param string $RecordTemplate <p>Log template, the output template for a single log, with a length limit of 4 KB. It takes effect only when FormatType = template. It supports custom layout and concatenation of configured push fields according to the template.</p>
     * @param string $FieldDelimiter <p>Field delimiter, a string inserted between fields within a single log record as a separator. It takes effect only when FormatType = csv. Valid values:<ul><li>\t: Tab</li><li>,: Halfwidth comma</li><li>;: Halfwidth semicolon</li></ul></p>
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
        if (array_key_exists("FormatType",$param) and $param["FormatType"] !== null) {
            $this->FormatType = $param["FormatType"];
        }

        if (array_key_exists("BatchPrefix",$param) and $param["BatchPrefix"] !== null) {
            $this->BatchPrefix = $param["BatchPrefix"];
        }

        if (array_key_exists("BatchSuffix",$param) and $param["BatchSuffix"] !== null) {
            $this->BatchSuffix = $param["BatchSuffix"];
        }

        if (array_key_exists("RecordPrefix",$param) and $param["RecordPrefix"] !== null) {
            $this->RecordPrefix = $param["RecordPrefix"];
        }

        if (array_key_exists("RecordSuffix",$param) and $param["RecordSuffix"] !== null) {
            $this->RecordSuffix = $param["RecordSuffix"];
        }

        if (array_key_exists("RecordDelimiter",$param) and $param["RecordDelimiter"] !== null) {
            $this->RecordDelimiter = $param["RecordDelimiter"];
        }

        if (array_key_exists("RecordTemplate",$param) and $param["RecordTemplate"] !== null) {
            $this->RecordTemplate = $param["RecordTemplate"];
        }

        if (array_key_exists("FieldDelimiter",$param) and $param["FieldDelimiter"] !== null) {
            $this->FieldDelimiter = $param["FieldDelimiter"];
        }
    }
}
