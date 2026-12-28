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
 * ModifyDomainHttpConfig request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getDomain() Obtain <p>Domain name whose HTTP configuration is to be modified</p>
 * @method void setDomain(string $Domain) Set <p>Domain name whose HTTP configuration is to be modified</p>
 * @method SwitchConfig getIpv6() Obtain <p>IPv6 switch</p>
 * @method void setIpv6(SwitchConfig $Ipv6) Set <p>IPv6 switch</p>
 * @method SwitchConfig getHttp2() Obtain <p>HTTP/2 switch</p>
 * @method void setHttp2(SwitchConfig $Http2) Set <p>HTTP/2 switch</p>
 * @method SwitchConfig getOcspStapling() Obtain <p>OCSP stapling switch</p>
 * @method void setOcspStapling(SwitchConfig $OcspStapling) Set <p>OCSP stapling switch</p>
 * @method ForceRedirectConfig getForceRedirect() Obtain <p>Forced HTTPS redirect</p>
 * @method void setForceRedirect(ForceRedirectConfig $ForceRedirect) Set <p>Forced HTTPS redirect</p>
 * @method HstsConfig getHsts() Obtain <p>HSTS configuration</p>
 * @method void setHsts(HstsConfig $Hsts) Set <p>HSTS configuration</p>
 */
class ModifyDomainHttpConfigRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>Domain name whose HTTP configuration is to be modified</p>
     */
    public $Domain;

    /**
     * @var SwitchConfig <p>IPv6 switch</p>
     */
    public $Ipv6;

    /**
     * @var SwitchConfig <p>HTTP/2 switch</p>
     */
    public $Http2;

    /**
     * @var SwitchConfig <p>OCSP stapling switch</p>
     */
    public $OcspStapling;

    /**
     * @var ForceRedirectConfig <p>Forced HTTPS redirect</p>
     */
    public $ForceRedirect;

    /**
     * @var HstsConfig <p>HSTS configuration</p>
     */
    public $Hsts;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $Domain <p>Domain name whose HTTP configuration is to be modified</p>
     * @param SwitchConfig $Ipv6 <p>IPv6 switch</p>
     * @param SwitchConfig $Http2 <p>HTTP/2 switch</p>
     * @param SwitchConfig $OcspStapling <p>OCSP stapling switch</p>
     * @param ForceRedirectConfig $ForceRedirect <p>Forced HTTPS redirect</p>
     * @param HstsConfig $Hsts <p>HSTS configuration</p>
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

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("Ipv6",$param) and $param["Ipv6"] !== null) {
            $this->Ipv6 = new SwitchConfig();
            $this->Ipv6->deserialize($param["Ipv6"]);
        }

        if (array_key_exists("Http2",$param) and $param["Http2"] !== null) {
            $this->Http2 = new SwitchConfig();
            $this->Http2->deserialize($param["Http2"]);
        }

        if (array_key_exists("OcspStapling",$param) and $param["OcspStapling"] !== null) {
            $this->OcspStapling = new SwitchConfig();
            $this->OcspStapling->deserialize($param["OcspStapling"]);
        }

        if (array_key_exists("ForceRedirect",$param) and $param["ForceRedirect"] !== null) {
            $this->ForceRedirect = new ForceRedirectConfig();
            $this->ForceRedirect->deserialize($param["ForceRedirect"]);
        }

        if (array_key_exists("Hsts",$param) and $param["Hsts"] !== null) {
            $this->Hsts = new HstsConfig();
            $this->Hsts->deserialize($param["Hsts"]);
        }
    }
}
