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
 * AI gateway log output configuration
 *
 * @method boolean getEnableRequestLogPayloads() Obtain <p>Whether to enable request payload logging.</p>
 * @method void setEnableRequestLogPayloads(boolean $EnableRequestLogPayloads) Set <p>Whether to enable request payload logging.</p>
 * @method boolean getEnableResponseLogPayloads() Obtain <p>Whether to enable response payload logging.</p>
 * @method void setEnableResponseLogPayloads(boolean $EnableResponseLogPayloads) Set <p>Whether to enable response payload logging.</p>
 * @method integer getRequestLogPayloadMaxSize() Obtain <p>Maximum bytes of the request body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableRequestLogPayloads is set to true.</p>
 * @method void setRequestLogPayloadMaxSize(integer $RequestLogPayloadMaxSize) Set <p>Maximum bytes of the request body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableRequestLogPayloads is set to true.</p>
 * @method integer getResponseLogPayloadMaxSize() Obtain <p>Maximum bytes of the response body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableResponseLogPayloads is set to true.</p>
 * @method void setResponseLogPayloadMaxSize(integer $ResponseLogPayloadMaxSize) Set <p>Maximum bytes of the response body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableResponseLogPayloads is set to true.</p>
 * @method string getRequestLogPayloadMode() Obtain <p>Request payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original client request.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
 * @method void setRequestLogPayloadMode(string $RequestLogPayloadMode) Set <p>Request payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original client request.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
 * @method string getResponseLogPayloadMode() Obtain <p>Upstream original payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original upstream response from the client.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
 * @method void setResponseLogPayloadMode(string $ResponseLogPayloadMode) Set <p>Upstream original payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original upstream response from the client.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
 * @method string getRequestLogPayloadTruncationPolicy() Obtain <p>Request Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
 * @method void setRequestLogPayloadTruncationPolicy(string $RequestLogPayloadTruncationPolicy) Set <p>Request Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
 * @method string getResponseLogPayloadTruncationPolicy() Obtain <p>Response Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
 * @method void setResponseLogPayloadTruncationPolicy(string $ResponseLogPayloadTruncationPolicy) Set <p>Response Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
 */
class AIGWLogConfig extends AbstractModel
{
    /**
     * @var boolean <p>Whether to enable request payload logging.</p>
     */
    public $EnableRequestLogPayloads;

    /**
     * @var boolean <p>Whether to enable response payload logging.</p>
     */
    public $EnableResponseLogPayloads;

    /**
     * @var integer <p>Maximum bytes of the request body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableRequestLogPayloads is set to true.</p>
     */
    public $RequestLogPayloadMaxSize;

    /**
     * @var integer <p>Maximum bytes of the response body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableResponseLogPayloads is set to true.</p>
     */
    public $ResponseLogPayloadMaxSize;

    /**
     * @var string <p>Request payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original client request.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
     */
    public $RequestLogPayloadMode;

    /**
     * @var string <p>Upstream original payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original upstream response from the client.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
     */
    public $ResponseLogPayloadMode;

    /**
     * @var string <p>Request Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
     */
    public $RequestLogPayloadTruncationPolicy;

    /**
     * @var string <p>Response Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
     */
    public $ResponseLogPayloadTruncationPolicy;

    /**
     * @param boolean $EnableRequestLogPayloads <p>Whether to enable request payload logging.</p>
     * @param boolean $EnableResponseLogPayloads <p>Whether to enable response payload logging.</p>
     * @param integer $RequestLogPayloadMaxSize <p>Maximum bytes of the request body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableRequestLogPayloads is set to true.</p>
     * @param integer $ResponseLogPayloadMaxSize <p>Maximum bytes of the response body to be logged.</p><p>Value range: [512, 1048576].</p><p>It is required when EnableResponseLogPayloads is set to true.</p>
     * @param string $RequestLogPayloadMode <p>Request payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original client request.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
     * @param string $ResponseLogPayloadMode <p>Upstream original payload access log output mode.</p><p>Valid values:</p><ul><li>raw: The body in the access log records the original upstream response from the client.</li><li>processed: The body in the access log records the OpenAI-compatible content after AI gateway protocol adaptation, rewriting, and normalization.</li></ul>
     * @param string $RequestLogPayloadTruncationPolicy <p>Request Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
     * @param string $ResponseLogPayloadTruncationPolicy <p>Response Body size truncation policy.</p><p>Valid values:</p><ul><li>Bounded: Truncate the size.</li><li>UnBounded: Do not truncate the size.</li></ul>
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
        if (array_key_exists("EnableRequestLogPayloads",$param) and $param["EnableRequestLogPayloads"] !== null) {
            $this->EnableRequestLogPayloads = $param["EnableRequestLogPayloads"];
        }

        if (array_key_exists("EnableResponseLogPayloads",$param) and $param["EnableResponseLogPayloads"] !== null) {
            $this->EnableResponseLogPayloads = $param["EnableResponseLogPayloads"];
        }

        if (array_key_exists("RequestLogPayloadMaxSize",$param) and $param["RequestLogPayloadMaxSize"] !== null) {
            $this->RequestLogPayloadMaxSize = $param["RequestLogPayloadMaxSize"];
        }

        if (array_key_exists("ResponseLogPayloadMaxSize",$param) and $param["ResponseLogPayloadMaxSize"] !== null) {
            $this->ResponseLogPayloadMaxSize = $param["ResponseLogPayloadMaxSize"];
        }

        if (array_key_exists("RequestLogPayloadMode",$param) and $param["RequestLogPayloadMode"] !== null) {
            $this->RequestLogPayloadMode = $param["RequestLogPayloadMode"];
        }

        if (array_key_exists("ResponseLogPayloadMode",$param) and $param["ResponseLogPayloadMode"] !== null) {
            $this->ResponseLogPayloadMode = $param["ResponseLogPayloadMode"];
        }

        if (array_key_exists("RequestLogPayloadTruncationPolicy",$param) and $param["RequestLogPayloadTruncationPolicy"] !== null) {
            $this->RequestLogPayloadTruncationPolicy = $param["RequestLogPayloadTruncationPolicy"];
        }

        if (array_key_exists("ResponseLogPayloadTruncationPolicy",$param) and $param["ResponseLogPayloadTruncationPolicy"] !== null) {
            $this->ResponseLogPayloadTruncationPolicy = $param["ResponseLogPayloadTruncationPolicy"];
        }
    }
}
