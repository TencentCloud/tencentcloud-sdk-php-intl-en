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
 * CKafka route VIP configuration
 *
 * @method string getVip() Obtain CKafka access address, format: domain name or IP plus port, for example, kafka.example.com:9092
 * @method void setVip(string $Vip) Set CKafka access address, format: domain name or IP plus port, for example, kafka.example.com:9092
 * @method integer getHasPwd() Obtain Whether password authentication is required
Enumeration value:
0: No password required
1: Password required
 * @method void setHasPwd(integer $HasPwd) Set Whether password authentication is required
Enumeration value:
0: No password required
1: Password required
 * @method integer getEnableSSL() Obtain Whether to enable SSL
Enumeration value:
0: Disabled
1: On
 * @method void setEnableSSL(integer $EnableSSL) Set Whether to enable SSL
Enumeration value:
0: Disabled
1: On
 */
class VipConfigItem extends AbstractModel
{
    /**
     * @var string CKafka access address, format: domain name or IP plus port, for example, kafka.example.com:9092
     */
    public $Vip;

    /**
     * @var integer Whether password authentication is required
Enumeration value:
0: No password required
1: Password required
     */
    public $HasPwd;

    /**
     * @var integer Whether to enable SSL
Enumeration value:
0: Disabled
1: On
     */
    public $EnableSSL;

    /**
     * @param string $Vip CKafka access address, format: domain name or IP plus port, for example, kafka.example.com:9092
     * @param integer $HasPwd Whether password authentication is required
Enumeration value:
0: No password required
1: Password required
     * @param integer $EnableSSL Whether to enable SSL
Enumeration value:
0: Disabled
1: On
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
        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("HasPwd",$param) and $param["HasPwd"] !== null) {
            $this->HasPwd = $param["HasPwd"];
        }

        if (array_key_exists("EnableSSL",$param) and $param["EnableSSL"] !== null) {
            $this->EnableSSL = $param["EnableSSL"];
        }
    }
}
