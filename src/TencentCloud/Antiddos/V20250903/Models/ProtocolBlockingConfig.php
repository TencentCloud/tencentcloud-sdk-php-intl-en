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
 * Protocol blocking configuration.
 *
 * @method string getTCPProtocol() Obtain <p>TCP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method void setTCPProtocol(string $TCPProtocol) Set <p>TCP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method string getUDPProtocol() Obtain <p>UDP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method void setUDPProtocol(string $UDPProtocol) Set <p>UDP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method string getICMPProtocol() Obtain <p>ICMP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method void setICMPProtocol(string $ICMPProtocol) Set <p>ICMP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method string getOtherProtocol() Obtain <p>Blocking of other protocols (protocols other than TCP/UDP/ICMP).</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 * @method void setOtherProtocol(string $OtherProtocol) Set <p>Blocking of other protocols (protocols other than TCP/UDP/ICMP).</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
 */
class ProtocolBlockingConfig extends AbstractModel
{
    /**
     * @var string <p>TCP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     */
    public $TCPProtocol;

    /**
     * @var string <p>UDP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     */
    public $UDPProtocol;

    /**
     * @var string <p>ICMP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     */
    public $ICMPProtocol;

    /**
     * @var string <p>Blocking of other protocols (protocols other than TCP/UDP/ICMP).</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     */
    public $OtherProtocol;

    /**
     * @param string $TCPProtocol <p>TCP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     * @param string $UDPProtocol <p>UDP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     * @param string $ICMPProtocol <p>ICMP protocol blocking.</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
     * @param string $OtherProtocol <p>Blocking of other protocols (protocols other than TCP/UDP/ICMP).</p><p>Valid values:</p><ul><li>on: Enable</li><li>off: Disable</li></ul>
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
        if (array_key_exists("TCPProtocol",$param) and $param["TCPProtocol"] !== null) {
            $this->TCPProtocol = $param["TCPProtocol"];
        }

        if (array_key_exists("UDPProtocol",$param) and $param["UDPProtocol"] !== null) {
            $this->UDPProtocol = $param["UDPProtocol"];
        }

        if (array_key_exists("ICMPProtocol",$param) and $param["ICMPProtocol"] !== null) {
            $this->ICMPProtocol = $param["ICMPProtocol"];
        }

        if (array_key_exists("OtherProtocol",$param) and $param["OtherProtocol"] !== null) {
            $this->OtherProtocol = $param["OtherProtocol"];
        }
    }
}
