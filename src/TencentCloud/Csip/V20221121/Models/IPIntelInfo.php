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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * IP threat intelligence information (obtained through the TIX IPAnalysis API).
 *
 * @method array getTags() Obtain <p>Threat intelligence tags (such as common trojan, vulnerable software, and password-stealing trojan).</p>
 * @method void setTags(array $Tags) Set <p>Threat intelligence tags (such as common trojan, vulnerable software, and password-stealing trojan).</p>
 * @method string getBasis() Obtain <p>Analysis basis.</p>
 * @method void setBasis(string $Basis) Set <p>Analysis basis.</p>
 * @method string getISP() Obtain <p>ISP.</p>
 * @method void setISP(string $ISP) Set <p>ISP.</p>
 * @method string getLocation() Obtain <p>Geolocation.</p>
 * @method void setLocation(string $Location) Set <p>Geolocation.</p>
 * @method string getCharacteristic() Obtain <p>Family or gang.</p>
 * @method void setCharacteristic(string $Characteristic) Set <p>Family or gang.</p>
 * @method string getPurpose() Obtain <p>IP profile.</p>
 * @method void setPurpose(string $Purpose) Set <p>IP profile.</p>
 * @method array getReferer() Obtain <p>List of reverse-resolved domain names.</p>
 * @method void setReferer(array $Referer) Set <p>List of reverse-resolved domain names.</p>
 */
class IPIntelInfo extends AbstractModel
{
    /**
     * @var array <p>Threat intelligence tags (such as common trojan, vulnerable software, and password-stealing trojan).</p>
     */
    public $Tags;

    /**
     * @var string <p>Analysis basis.</p>
     */
    public $Basis;

    /**
     * @var string <p>ISP.</p>
     */
    public $ISP;

    /**
     * @var string <p>Geolocation.</p>
     */
    public $Location;

    /**
     * @var string <p>Family or gang.</p>
     */
    public $Characteristic;

    /**
     * @var string <p>IP profile.</p>
     */
    public $Purpose;

    /**
     * @var array <p>List of reverse-resolved domain names.</p>
     */
    public $Referer;

    /**
     * @param array $Tags <p>Threat intelligence tags (such as common trojan, vulnerable software, and password-stealing trojan).</p>
     * @param string $Basis <p>Analysis basis.</p>
     * @param string $ISP <p>ISP.</p>
     * @param string $Location <p>Geolocation.</p>
     * @param string $Characteristic <p>Family or gang.</p>
     * @param string $Purpose <p>IP profile.</p>
     * @param array $Referer <p>List of reverse-resolved domain names.</p>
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
        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("Basis",$param) and $param["Basis"] !== null) {
            $this->Basis = $param["Basis"];
        }

        if (array_key_exists("ISP",$param) and $param["ISP"] !== null) {
            $this->ISP = $param["ISP"];
        }

        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("Characteristic",$param) and $param["Characteristic"] !== null) {
            $this->Characteristic = $param["Characteristic"];
        }

        if (array_key_exists("Purpose",$param) and $param["Purpose"] !== null) {
            $this->Purpose = $param["Purpose"];
        }

        if (array_key_exists("Referer",$param) and $param["Referer"] !== null) {
            $this->Referer = [];
            foreach ($param["Referer"] as $key => $value){
                $obj = new DomainInfo();
                $obj->deserialize($value);
                array_push($this->Referer, $obj);
            }
        }
    }
}
