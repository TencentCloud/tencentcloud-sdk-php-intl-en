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
 * Custom guardrail filtering and sampling partial update configuration. Only explicitly passed fields are updated; omitted fields retain their original values. Default values in the text refer to creation-time defaults, not reset values during modification.
 *
 * @method string getRequestStreamMode() Obtain <p>Streaming filter for the request direction: all (default at creation), streaming, or non_streaming. It is identified based on the streaming intent/protocol of the request. When it cannot be reliably determined, the request conservatively remains eligible for review. This field should not be relied upon for strong isolation.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setRequestStreamMode(string $RequestStreamMode) Set <p>Streaming filter for the request direction: all (default at creation), streaming, or non_streaming. It is identified based on the streaming intent/protocol of the request. When it cannot be reliably determined, the request conservatively remains eligible for review. This field should not be relied upon for strong isolation.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method string getResponseStreamMode() Obtain <p>Streaming filter for the response direction: all (default at creation), streaming, or non_streaming. Enabling output review and selecting streaming can be used for SSE response review. This field does not set the window size or chunking step.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setResponseStreamMode(string $ResponseStreamMode) Set <p>Streaming filter for the response direction: all (default at creation), streaming, or non_streaming. Enabling output review and selecting streaming can be used for SSE response review. This field does not set the window size or chunking step.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method array getRequestKeywords() Obtain <p>Keywords that trigger request review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. When non-empty, review is triggered only when the conditions of KeywordMatchMode are met. This is not a local blocklist of prohibited words.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setRequestKeywords(array $RequestKeywords) Set <p>Keywords that trigger request review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. When non-empty, review is triggered only when the conditions of KeywordMatchMode are met. This is not a local blocklist of prohibited words.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method array getResponseKeywords() Obtain <p>Keywords that trigger response review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. Streaming review performs filtering by incremental review units, and does not mean waiting for the complete response before making a unified judgment.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setResponseKeywords(array $ResponseKeywords) Set <p>Keywords that trigger response review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. Streaming review performs filtering by incremental review units, and does not mean waiting for the complete response before making a unified judgment.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method string getKeywordMatchMode() Obtain <p>Keyword match mode: any means any keyword is matched (default at creation); all means all keywords are matched. Matching is performed by literal substring, not regular expressions.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setKeywordMatchMode(string $KeywordMatchMode) Set <p>Keyword match mode: any means any keyword is matched (default at creation); all means all keywords are matched. Matching is performed by literal substring, not regular expressions.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method boolean getKeywordCaseSensitive() Obtain <p>Whether keyword matching is case-sensitive. Default value at creation: false.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setKeywordCaseSensitive(boolean $KeywordCaseSensitive) Set <p>Whether keyword matching is case-sensitive. Default value at creation: false.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method boolean getSamplingEnabled() Obtain <p>Whether to enable review sampling. Default value at creation: false (no skipping based on the sampling rate). Sampling is applied together with direction, streaming, and keyword filtering. Enabling low-rate sampling means that content not selected by sampling will not be sent for review.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setSamplingEnabled(boolean $SamplingEnabled) Set <p>Whether to enable review sampling. Default value at creation: false (no skipping based on the sampling rate). Sampling is applied together with direction, streaming, and keyword filtering. Enabling low-rate sampling means that content not selected by sampling will not be sent for review.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method float getRequestSamplingRate() Obtain <p>Sampling ratio for request review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. 0 means no sampling, 1 means full sampling, and 0.1 means 10%. Do not enter the integer 10.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setRequestSamplingRate(float $RequestSamplingRate) Set <p>Sampling ratio for request review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. 0 means no sampling, 1 means full sampling, and 0.1 means 10%. Do not enter the integer 10.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method float getResponseSamplingRate() Obtain <p>Sampling ratio for response review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. The same sampling decision is maintained for the entire response stream of a request, rather than sampling each SSE network chunk independently.</p><p>If this field is omitted during modification, the original value is retained.</p>
 * @method void setResponseSamplingRate(float $ResponseSamplingRate) Set <p>Sampling ratio for response review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. The same sampling decision is maintained for the entire response stream of a request, rather than sampling each SSE network chunk independently.</p><p>If this field is omitted during modification, the original value is retained.</p>
 */
class CustomGuardrailFilterConfigPatch extends AbstractModel
{
    /**
     * @var string <p>Streaming filter for the request direction: all (default at creation), streaming, or non_streaming. It is identified based on the streaming intent/protocol of the request. When it cannot be reliably determined, the request conservatively remains eligible for review. This field should not be relied upon for strong isolation.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $RequestStreamMode;

    /**
     * @var string <p>Streaming filter for the response direction: all (default at creation), streaming, or non_streaming. Enabling output review and selecting streaming can be used for SSE response review. This field does not set the window size or chunking step.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $ResponseStreamMode;

    /**
     * @var array <p>Keywords that trigger request review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. When non-empty, review is triggered only when the conditions of KeywordMatchMode are met. This is not a local blocklist of prohibited words.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $RequestKeywords;

    /**
     * @var array <p>Keywords that trigger response review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. Streaming review performs filtering by incremental review units, and does not mean waiting for the complete response before making a unified judgment.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $ResponseKeywords;

    /**
     * @var string <p>Keyword match mode: any means any keyword is matched (default at creation); all means all keywords are matched. Matching is performed by literal substring, not regular expressions.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $KeywordMatchMode;

    /**
     * @var boolean <p>Whether keyword matching is case-sensitive. Default value at creation: false.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $KeywordCaseSensitive;

    /**
     * @var boolean <p>Whether to enable review sampling. Default value at creation: false (no skipping based on the sampling rate). Sampling is applied together with direction, streaming, and keyword filtering. Enabling low-rate sampling means that content not selected by sampling will not be sent for review.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $SamplingEnabled;

    /**
     * @var float <p>Sampling ratio for request review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. 0 means no sampling, 1 means full sampling, and 0.1 means 10%. Do not enter the integer 10.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $RequestSamplingRate;

    /**
     * @var float <p>Sampling ratio for response review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. The same sampling decision is maintained for the entire response stream of a request, rather than sampling each SSE network chunk independently.</p><p>If this field is omitted during modification, the original value is retained.</p>
     */
    public $ResponseSamplingRate;

    /**
     * @param string $RequestStreamMode <p>Streaming filter for the request direction: all (default at creation), streaming, or non_streaming. It is identified based on the streaming intent/protocol of the request. When it cannot be reliably determined, the request conservatively remains eligible for review. This field should not be relied upon for strong isolation.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param string $ResponseStreamMode <p>Streaming filter for the response direction: all (default at creation), streaming, or non_streaming. Enabling output review and selecting streaming can be used for SSE response review. This field does not set the window size or chunking step.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param array $RequestKeywords <p>Keywords that trigger request review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. When non-empty, review is triggered only when the conditions of KeywordMatchMode are met. This is not a local blocklist of prohibited words.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param array $ResponseKeywords <p>Keywords that trigger response review. A maximum of 64 items is allowed. Each item must be non-empty and can contain up to 128 characters. Default []. When empty, no keyword filtering is applied. Streaming review performs filtering by incremental review units, and does not mean waiting for the complete response before making a unified judgment.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param string $KeywordMatchMode <p>Keyword match mode: any means any keyword is matched (default at creation); all means all keywords are matched. Matching is performed by literal substring, not regular expressions.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param boolean $KeywordCaseSensitive <p>Whether keyword matching is case-sensitive. Default value at creation: false.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param boolean $SamplingEnabled <p>Whether to enable review sampling. Default value at creation: false (no skipping based on the sampling rate). Sampling is applied together with direction, streaming, and keyword filtering. Enabling low-rate sampling means that content not selected by sampling will not be sent for review.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param float $RequestSamplingRate <p>Sampling ratio for request review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. 0 means no sampling, 1 means full sampling, and 0.1 means 10%. Do not enter the integer 10.</p><p>If this field is omitted during modification, the original value is retained.</p>
     * @param float $ResponseSamplingRate <p>Sampling ratio for response review. Value range: 0–1. Default value at creation: 1. Used when SamplingEnabled=true. The same sampling decision is maintained for the entire response stream of a request, rather than sampling each SSE network chunk independently.</p><p>If this field is omitted during modification, the original value is retained.</p>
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
        if (array_key_exists("RequestStreamMode",$param) and $param["RequestStreamMode"] !== null) {
            $this->RequestStreamMode = $param["RequestStreamMode"];
        }

        if (array_key_exists("ResponseStreamMode",$param) and $param["ResponseStreamMode"] !== null) {
            $this->ResponseStreamMode = $param["ResponseStreamMode"];
        }

        if (array_key_exists("RequestKeywords",$param) and $param["RequestKeywords"] !== null) {
            $this->RequestKeywords = $param["RequestKeywords"];
        }

        if (array_key_exists("ResponseKeywords",$param) and $param["ResponseKeywords"] !== null) {
            $this->ResponseKeywords = $param["ResponseKeywords"];
        }

        if (array_key_exists("KeywordMatchMode",$param) and $param["KeywordMatchMode"] !== null) {
            $this->KeywordMatchMode = $param["KeywordMatchMode"];
        }

        if (array_key_exists("KeywordCaseSensitive",$param) and $param["KeywordCaseSensitive"] !== null) {
            $this->KeywordCaseSensitive = $param["KeywordCaseSensitive"];
        }

        if (array_key_exists("SamplingEnabled",$param) and $param["SamplingEnabled"] !== null) {
            $this->SamplingEnabled = $param["SamplingEnabled"];
        }

        if (array_key_exists("RequestSamplingRate",$param) and $param["RequestSamplingRate"] !== null) {
            $this->RequestSamplingRate = $param["RequestSamplingRate"];
        }

        if (array_key_exists("ResponseSamplingRate",$param) and $param["ResponseSamplingRate"] !== null) {
            $this->ResponseSamplingRate = $param["ResponseSamplingRate"];
        }
    }
}
