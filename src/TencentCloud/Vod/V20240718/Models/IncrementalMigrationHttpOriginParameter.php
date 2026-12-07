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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Incremental migration back-to-source parameters.
 *
 * @method IncrementalMigrationHttpHeaderInfo getHttpHeaderInfo() Obtain HTTP header transparent transmission info.
 * @method void setHttpHeaderInfo(IncrementalMigrationHttpHeaderInfo $HttpHeaderInfo) Set HTTP header transparent transmission info.
 * @method string getProtocol() Obtain Origin-pull protocol. Valid values:
<li>HTTP: Force HTTP;</li>
<li>HTTPS: Force HTTPS;</li>
<li>FOLLOW: Follow request protocol.</li>If left blank, the default value is `FOLLOW`.
 * @method void setProtocol(string $Protocol) Set Origin-pull protocol. Valid values:
<li>HTTP: Force HTTP;</li>
<li>HTTPS: Force HTTPS;</li>
<li>FOLLOW: Follow request protocol.</li>If left blank, the default value is `FOLLOW`.
 * @method string getQueryStringFollowMode() Obtain Request parameter passthrough mode. Valid values:
<li>FOLLOW: All passthrough;</li>
<li>IGNORE: Ignore, no passthrough for all.</li> Default value `FOLLOW`.
 * @method void setQueryStringFollowMode(string $QueryStringFollowMode) Set Request parameter passthrough mode. Valid values:
<li>FOLLOW: All passthrough;</li>
<li>IGNORE: Ignore, no passthrough for all.</li> Default value `FOLLOW`.
 * @method integer getHttpRedirectCode() Obtain HTTP Code for redirection, currently only support `301`, `302` and `307`. Default value is `302`.
 * @method void setHttpRedirectCode(integer $HttpRedirectCode) Set HTTP Code for redirection, currently only support `301`, `302` and `307`. Default value is `302`.
 * @method string getOriginRedirectionFollowMode() Obtain Origin server redirection follow mode. Valid values:
<li>FOLLOW: Follow origin redirection;</li>
<li>IGNORE: Ignore origin server redirection.</li> Default value `FOLLOW` follows origin server redirection, meaning when the origin server returns `3xx`, it will follow to the corresponding origin server to pull data by default.
 * @method void setOriginRedirectionFollowMode(string $OriginRedirectionFollowMode) Set Origin server redirection follow mode. Valid values:
<li>FOLLOW: Follow origin redirection;</li>
<li>IGNORE: Ignore origin server redirection.</li> Default value `FOLLOW` follows origin server redirection, meaning when the origin server returns `3xx`, it will follow to the corresponding origin server to pull data by default.
 */
class IncrementalMigrationHttpOriginParameter extends AbstractModel
{
    /**
     * @var IncrementalMigrationHttpHeaderInfo HTTP header transparent transmission info.
     */
    public $HttpHeaderInfo;

    /**
     * @var string Origin-pull protocol. Valid values:
<li>HTTP: Force HTTP;</li>
<li>HTTPS: Force HTTPS;</li>
<li>FOLLOW: Follow request protocol.</li>If left blank, the default value is `FOLLOW`.
     */
    public $Protocol;

    /**
     * @var string Request parameter passthrough mode. Valid values:
<li>FOLLOW: All passthrough;</li>
<li>IGNORE: Ignore, no passthrough for all.</li> Default value `FOLLOW`.
     */
    public $QueryStringFollowMode;

    /**
     * @var integer HTTP Code for redirection, currently only support `301`, `302` and `307`. Default value is `302`.
     */
    public $HttpRedirectCode;

    /**
     * @var string Origin server redirection follow mode. Valid values:
<li>FOLLOW: Follow origin redirection;</li>
<li>IGNORE: Ignore origin server redirection.</li> Default value `FOLLOW` follows origin server redirection, meaning when the origin server returns `3xx`, it will follow to the corresponding origin server to pull data by default.
     */
    public $OriginRedirectionFollowMode;

    /**
     * @param IncrementalMigrationHttpHeaderInfo $HttpHeaderInfo HTTP header transparent transmission info.
     * @param string $Protocol Origin-pull protocol. Valid values:
<li>HTTP: Force HTTP;</li>
<li>HTTPS: Force HTTPS;</li>
<li>FOLLOW: Follow request protocol.</li>If left blank, the default value is `FOLLOW`.
     * @param string $QueryStringFollowMode Request parameter passthrough mode. Valid values:
<li>FOLLOW: All passthrough;</li>
<li>IGNORE: Ignore, no passthrough for all.</li> Default value `FOLLOW`.
     * @param integer $HttpRedirectCode HTTP Code for redirection, currently only support `301`, `302` and `307`. Default value is `302`.
     * @param string $OriginRedirectionFollowMode Origin server redirection follow mode. Valid values:
<li>FOLLOW: Follow origin redirection;</li>
<li>IGNORE: Ignore origin server redirection.</li> Default value `FOLLOW` follows origin server redirection, meaning when the origin server returns `3xx`, it will follow to the corresponding origin server to pull data by default.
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
        if (array_key_exists("HttpHeaderInfo",$param) and $param["HttpHeaderInfo"] !== null) {
            $this->HttpHeaderInfo = new IncrementalMigrationHttpHeaderInfo();
            $this->HttpHeaderInfo->deserialize($param["HttpHeaderInfo"]);
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("QueryStringFollowMode",$param) and $param["QueryStringFollowMode"] !== null) {
            $this->QueryStringFollowMode = $param["QueryStringFollowMode"];
        }

        if (array_key_exists("HttpRedirectCode",$param) and $param["HttpRedirectCode"] !== null) {
            $this->HttpRedirectCode = $param["HttpRedirectCode"];
        }

        if (array_key_exists("OriginRedirectionFollowMode",$param) and $param["OriginRedirectionFollowMode"] !== null) {
            $this->OriginRedirectionFollowMode = $param["OriginRedirectionFollowMode"];
        }
    }
}
