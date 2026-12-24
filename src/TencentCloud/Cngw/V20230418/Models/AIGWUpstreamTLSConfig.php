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
 * AI gateway Upstream TLS configuration
 *
 * @method boolean getTLSVerify() Obtain <p>Indicates whether to verify the upstream server certificate.</p><p>Default value: false</p>
 * @method void setTLSVerify(boolean $TLSVerify) Set <p>Indicates whether to verify the upstream server certificate.</p><p>Default value: false</p>
 * @method string getClientCertId() Obtain <p>Client certificate ID (for mTLS).</p>
 * @method void setClientCertId(string $ClientCertId) Set <p>Client certificate ID (for mTLS).</p>
 * @method array getUpstreamCACertIds() Obtain <p>List of trusted CA certificate IDs.</p>
 * @method void setUpstreamCACertIds(array $UpstreamCACertIds) Set <p>List of trusted CA certificate IDs.</p>
 */
class AIGWUpstreamTLSConfig extends AbstractModel
{
    /**
     * @var boolean <p>Indicates whether to verify the upstream server certificate.</p><p>Default value: false</p>
     */
    public $TLSVerify;

    /**
     * @var string <p>Client certificate ID (for mTLS).</p>
     */
    public $ClientCertId;

    /**
     * @var array <p>List of trusted CA certificate IDs.</p>
     */
    public $UpstreamCACertIds;

    /**
     * @param boolean $TLSVerify <p>Indicates whether to verify the upstream server certificate.</p><p>Default value: false</p>
     * @param string $ClientCertId <p>Client certificate ID (for mTLS).</p>
     * @param array $UpstreamCACertIds <p>List of trusted CA certificate IDs.</p>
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
        if (array_key_exists("TLSVerify",$param) and $param["TLSVerify"] !== null) {
            $this->TLSVerify = $param["TLSVerify"];
        }

        if (array_key_exists("ClientCertId",$param) and $param["ClientCertId"] !== null) {
            $this->ClientCertId = $param["ClientCertId"];
        }

        if (array_key_exists("UpstreamCACertIds",$param) and $param["UpstreamCACertIds"] !== null) {
            $this->UpstreamCACertIds = $param["UpstreamCACertIds"];
        }
    }
}
