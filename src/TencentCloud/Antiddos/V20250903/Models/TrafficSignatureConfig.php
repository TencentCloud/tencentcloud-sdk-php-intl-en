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
namespace TencentCloud\Antiddos\V20250903\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Traffic signature verification configuration.
 *
 * @method string getSwitch() Obtain <p>Switch for traffic signature configuration.</p>
 * @method void setSwitch(string $Switch) Set <p>Switch for traffic signature configuration.</p>
 * @method array getTrafficSignatureKeys() Obtain <p>Traffic signature key.</p>
 * @method void setTrafficSignatureKeys(array $TrafficSignatureKeys) Set <p>Traffic signature key.</p>
 * @method array getUdpCheckPortRanges() Obtain <p>Port range for UDP protocol verification. Multiple ports or port ranges are supported.</p>
 * @method void setUdpCheckPortRanges(array $UdpCheckPortRanges) Set <p>Port range for UDP protocol verification. Multiple ports or port ranges are supported.</p>
 * @method array getTcpCheckPortRanges() Obtain <p>Port range for TCP protocol verification. Multiple ports or port ranges are supported.</p>
 * @method void setTcpCheckPortRanges(array $TcpCheckPortRanges) Set <p>Port range for TCP protocol verification. Multiple ports or port ranges are supported.</p>
 * @method integer getUdpTrafficSignatureOffset() Obtain <p>Start offset of the signature in the packet payload for the UDP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
 * @method void setUdpTrafficSignatureOffset(integer $UdpTrafficSignatureOffset) Set <p>Start offset of the signature in the packet payload for the UDP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
 * @method integer getTcpTrafficSignatureOffset() Obtain <p>Start offset of the signature in the packet payload for the TCP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
 * @method void setTcpTrafficSignatureOffset(integer $TcpTrafficSignatureOffset) Set <p>Start offset of the signature in the packet payload for the TCP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
 */
class TrafficSignatureConfig extends AbstractModel
{
    /**
     * @var string <p>Switch for traffic signature configuration.</p>
     */
    public $Switch;

    /**
     * @var array <p>Traffic signature key.</p>
     */
    public $TrafficSignatureKeys;

    /**
     * @var array <p>Port range for UDP protocol verification. Multiple ports or port ranges are supported.</p>
     */
    public $UdpCheckPortRanges;

    /**
     * @var array <p>Port range for TCP protocol verification. Multiple ports or port ranges are supported.</p>
     */
    public $TcpCheckPortRanges;

    /**
     * @var integer <p>Start offset of the signature in the packet payload for the UDP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
     */
    public $UdpTrafficSignatureOffset;

    /**
     * @var integer <p>Start offset of the signature in the packet payload for the TCP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
     */
    public $TcpTrafficSignatureOffset;

    /**
     * @param string $Switch <p>Switch for traffic signature configuration.</p>
     * @param array $TrafficSignatureKeys <p>Traffic signature key.</p>
     * @param array $UdpCheckPortRanges <p>Port range for UDP protocol verification. Multiple ports or port ranges are supported.</p>
     * @param array $TcpCheckPortRanges <p>Port range for TCP protocol verification. Multiple ports or port ranges are supported.</p>
     * @param integer $UdpTrafficSignatureOffset <p>Start offset of the signature in the packet payload for the UDP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
     * @param integer $TcpTrafficSignatureOffset <p>Start offset of the signature in the packet payload for the TCP protocol. The offset ranges from 0 to 100 bytes. Default value: 0.</p>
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

        if (array_key_exists("TrafficSignatureKeys",$param) and $param["TrafficSignatureKeys"] !== null) {
            $this->TrafficSignatureKeys = $param["TrafficSignatureKeys"];
        }

        if (array_key_exists("UdpCheckPortRanges",$param) and $param["UdpCheckPortRanges"] !== null) {
            $this->UdpCheckPortRanges = [];
            foreach ($param["UdpCheckPortRanges"] as $key => $value){
                $obj = new PortRange();
                $obj->deserialize($value);
                array_push($this->UdpCheckPortRanges, $obj);
            }
        }

        if (array_key_exists("TcpCheckPortRanges",$param) and $param["TcpCheckPortRanges"] !== null) {
            $this->TcpCheckPortRanges = [];
            foreach ($param["TcpCheckPortRanges"] as $key => $value){
                $obj = new PortRange();
                $obj->deserialize($value);
                array_push($this->TcpCheckPortRanges, $obj);
            }
        }

        if (array_key_exists("UdpTrafficSignatureOffset",$param) and $param["UdpTrafficSignatureOffset"] !== null) {
            $this->UdpTrafficSignatureOffset = $param["UdpTrafficSignatureOffset"];
        }

        if (array_key_exists("TcpTrafficSignatureOffset",$param) and $param["TcpTrafficSignatureOffset"] !== null) {
            $this->TcpTrafficSignatureOffset = $param["TcpTrafficSignatureOffset"];
        }
    }
}
