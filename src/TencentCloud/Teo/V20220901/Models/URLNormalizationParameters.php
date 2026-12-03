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
 * URL normalization configuration parameters.
 *
 * @method string getSwitch() Obtain <p>Indicates whether to enable URL normalization.</p><p>Valid values:</p><ul><li>on: Enables URL normalization.</li><li>off: Disables URL normalization.</li></ul><p>After it is enabled, client requests are normalized according to RFC-3986 when they arrive at the edge node. The rule engine, cache purge and prefetch, and security protection are all based on the normalized URL. It takes effect for both client access and origin-pull requests. Token authentication calculation still uses the URL before normalization. When the value of Switch is on, you need to set the URL normalization behavior (whether to enable converting backslashes to forward slashes ConvertBackslashesToForwardSlashes, whether to enable merging consecutive forward slashes CollapseConsecutiveSlashes, and whether to enable percent-encoding request parameters PercentEncodeRequestParams).</p>
 * @method void setSwitch(string $Switch) Set <p>Indicates whether to enable URL normalization.</p><p>Valid values:</p><ul><li>on: Enables URL normalization.</li><li>off: Disables URL normalization.</li></ul><p>After it is enabled, client requests are normalized according to RFC-3986 when they arrive at the edge node. The rule engine, cache purge and prefetch, and security protection are all based on the normalized URL. It takes effect for both client access and origin-pull requests. Token authentication calculation still uses the URL before normalization. When the value of Switch is on, you need to set the URL normalization behavior (whether to enable converting backslashes to forward slashes ConvertBackslashesToForwardSlashes, whether to enable merging consecutive forward slashes CollapseConsecutiveSlashes, and whether to enable percent-encoding request parameters PercentEncodeRequestParams).</p>
 * @method string getConvertBackslashesToForwardSlashes() Obtain <p>Indicates whether to convert backslashes to forward slashes.</p><p>Valid values:</p><ul><li>on: Converts backslashes to forward slashes.</li><li>off: Does not convert backslashes to forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable converting backslashes to forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
 * @method void setConvertBackslashesToForwardSlashes(string $ConvertBackslashesToForwardSlashes) Set <p>Indicates whether to convert backslashes to forward slashes.</p><p>Valid values:</p><ul><li>on: Converts backslashes to forward slashes.</li><li>off: Does not convert backslashes to forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable converting backslashes to forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
 * @method string getCollapseConsecutiveSlashes() Obtain <p>Indicates whether to merge consecutive forward slashes.</p><p>Valid values:</p><ul><li>on: Merges consecutive forward slashes.</li><li>off: Does not merge consecutive forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable merging consecutive forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
 * @method void setCollapseConsecutiveSlashes(string $CollapseConsecutiveSlashes) Set <p>Indicates whether to merge consecutive forward slashes.</p><p>Valid values:</p><ul><li>on: Merges consecutive forward slashes.</li><li>off: Does not merge consecutive forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable merging consecutive forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
 * @method string getPercentEncodeRequestParams() Obtain <p>Indicates whether to enable percent-encoding for request parameters.</p><p>Valid values:</p><ul><li>on: Enables percent-encoding for request parameters.</li><li>off: Does not enable percent-encoding for request parameters.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable percent-encoding for request parameters, you need to enable URL normalization, that is, set Switch to on.</p>
 * @method void setPercentEncodeRequestParams(string $PercentEncodeRequestParams) Set <p>Indicates whether to enable percent-encoding for request parameters.</p><p>Valid values:</p><ul><li>on: Enables percent-encoding for request parameters.</li><li>off: Does not enable percent-encoding for request parameters.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable percent-encoding for request parameters, you need to enable URL normalization, that is, set Switch to on.</p>
 */
class URLNormalizationParameters extends AbstractModel
{
    /**
     * @var string <p>Indicates whether to enable URL normalization.</p><p>Valid values:</p><ul><li>on: Enables URL normalization.</li><li>off: Disables URL normalization.</li></ul><p>After it is enabled, client requests are normalized according to RFC-3986 when they arrive at the edge node. The rule engine, cache purge and prefetch, and security protection are all based on the normalized URL. It takes effect for both client access and origin-pull requests. Token authentication calculation still uses the URL before normalization. When the value of Switch is on, you need to set the URL normalization behavior (whether to enable converting backslashes to forward slashes ConvertBackslashesToForwardSlashes, whether to enable merging consecutive forward slashes CollapseConsecutiveSlashes, and whether to enable percent-encoding request parameters PercentEncodeRequestParams).</p>
     */
    public $Switch;

    /**
     * @var string <p>Indicates whether to convert backslashes to forward slashes.</p><p>Valid values:</p><ul><li>on: Converts backslashes to forward slashes.</li><li>off: Does not convert backslashes to forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable converting backslashes to forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
     */
    public $ConvertBackslashesToForwardSlashes;

    /**
     * @var string <p>Indicates whether to merge consecutive forward slashes.</p><p>Valid values:</p><ul><li>on: Merges consecutive forward slashes.</li><li>off: Does not merge consecutive forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable merging consecutive forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
     */
    public $CollapseConsecutiveSlashes;

    /**
     * @var string <p>Indicates whether to enable percent-encoding for request parameters.</p><p>Valid values:</p><ul><li>on: Enables percent-encoding for request parameters.</li><li>off: Does not enable percent-encoding for request parameters.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable percent-encoding for request parameters, you need to enable URL normalization, that is, set Switch to on.</p>
     */
    public $PercentEncodeRequestParams;

    /**
     * @param string $Switch <p>Indicates whether to enable URL normalization.</p><p>Valid values:</p><ul><li>on: Enables URL normalization.</li><li>off: Disables URL normalization.</li></ul><p>After it is enabled, client requests are normalized according to RFC-3986 when they arrive at the edge node. The rule engine, cache purge and prefetch, and security protection are all based on the normalized URL. It takes effect for both client access and origin-pull requests. Token authentication calculation still uses the URL before normalization. When the value of Switch is on, you need to set the URL normalization behavior (whether to enable converting backslashes to forward slashes ConvertBackslashesToForwardSlashes, whether to enable merging consecutive forward slashes CollapseConsecutiveSlashes, and whether to enable percent-encoding request parameters PercentEncodeRequestParams).</p>
     * @param string $ConvertBackslashesToForwardSlashes <p>Indicates whether to convert backslashes to forward slashes.</p><p>Valid values:</p><ul><li>on: Converts backslashes to forward slashes.</li><li>off: Does not convert backslashes to forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable converting backslashes to forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
     * @param string $CollapseConsecutiveSlashes <p>Indicates whether to merge consecutive forward slashes.</p><p>Valid values:</p><ul><li>on: Merges consecutive forward slashes.</li><li>off: Does not merge consecutive forward slashes.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable merging consecutive forward slashes, you need to enable URL normalization, that is, set Switch to on.</p>
     * @param string $PercentEncodeRequestParams <p>Indicates whether to enable percent-encoding for request parameters.</p><p>Valid values:</p><ul><li>on: Enables percent-encoding for request parameters.</li><li>off: Does not enable percent-encoding for request parameters.</li></ul><p>Default value: off</p><p>This field is a URL normalization behavior. To enable percent-encoding for request parameters, you need to enable URL normalization, that is, set Switch to on.</p>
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
        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("ConvertBackslashesToForwardSlashes",$param) and $param["ConvertBackslashesToForwardSlashes"] !== null) {
            $this->ConvertBackslashesToForwardSlashes = $param["ConvertBackslashesToForwardSlashes"];
        }

        if (array_key_exists("CollapseConsecutiveSlashes",$param) and $param["CollapseConsecutiveSlashes"] !== null) {
            $this->CollapseConsecutiveSlashes = $param["CollapseConsecutiveSlashes"];
        }

        if (array_key_exists("PercentEncodeRequestParams",$param) and $param["PercentEncodeRequestParams"] !== null) {
            $this->PercentEncodeRequestParams = $param["PercentEncodeRequestParams"];
        }
    }
}
