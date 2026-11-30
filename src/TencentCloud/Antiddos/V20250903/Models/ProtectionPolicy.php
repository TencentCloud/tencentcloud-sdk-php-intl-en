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
 * L3/4 DDoS protection policy of the protection instance.
 *
 * @method DefaultProtectionConfig getDefaultProtection() Obtain <p>Default protection configuration.</p>
 * @method void setDefaultProtection(DefaultProtectionConfig $DefaultProtection) Set <p>Default protection configuration.</p>
 * @method IPACLRules getIPACLRules() Obtain <p>List of IP allowlist and blocklist rules.</p>
 * @method void setIPACLRules(IPACLRules $IPACLRules) Set <p>List of IP allowlist and blocklist rules.</p>
 * @method PortACLRules getPortACLRules() Obtain <p>List of port filtering rules.</p>
 * @method void setPortACLRules(PortACLRules $PortACLRules) Set <p>List of port filtering rules.</p>
 * @method SpeedLimitRules getSpeedLimitRules() Obtain <p>List of rate limiting rules.</p>
 * @method void setSpeedLimitRules(SpeedLimitRules $SpeedLimitRules) Set <p>List of rate limiting rules.</p>
 * @method PacketFilterRules getPacketFilterRules() Obtain <p>List of packet feature filtering rules.</p>
 * @method void setPacketFilterRules(PacketFilterRules $PacketFilterRules) Set <p>List of packet feature filtering rules.</p>
 * @method GeoBlockingConfig getGeoBlocking() Obtain <p>Region blocking configuration.</p>
 * @method void setGeoBlocking(GeoBlockingConfig $GeoBlocking) Set <p>Region blocking configuration.</p>
 * @method ProtocolBlockingConfig getProtocolBlocking() Obtain <p>Protocol blocking configuration.</p>
 * @method void setProtocolBlocking(ProtocolBlockingConfig $ProtocolBlocking) Set <p>Protocol blocking configuration.</p>
 * @method ConnectionProtectionConfig getConnectionProtection() Obtain <p>Connection attack protection configuration.</p>
 * @method void setConnectionProtection(ConnectionProtectionConfig $ConnectionProtection) Set <p>Connection attack protection configuration.</p>
 * @method TrafficSignatureConfig getTrafficSignature() Obtain <p>Traffic signature configuration.</p>
 * @method void setTrafficSignature(TrafficSignatureConfig $TrafficSignature) Set <p>Traffic signature configuration.</p>
 */
class ProtectionPolicy extends AbstractModel
{
    /**
     * @var DefaultProtectionConfig <p>Default protection configuration.</p>
     */
    public $DefaultProtection;

    /**
     * @var IPACLRules <p>List of IP allowlist and blocklist rules.</p>
     */
    public $IPACLRules;

    /**
     * @var PortACLRules <p>List of port filtering rules.</p>
     */
    public $PortACLRules;

    /**
     * @var SpeedLimitRules <p>List of rate limiting rules.</p>
     */
    public $SpeedLimitRules;

    /**
     * @var PacketFilterRules <p>List of packet feature filtering rules.</p>
     */
    public $PacketFilterRules;

    /**
     * @var GeoBlockingConfig <p>Region blocking configuration.</p>
     */
    public $GeoBlocking;

    /**
     * @var ProtocolBlockingConfig <p>Protocol blocking configuration.</p>
     */
    public $ProtocolBlocking;

    /**
     * @var ConnectionProtectionConfig <p>Connection attack protection configuration.</p>
     */
    public $ConnectionProtection;

    /**
     * @var TrafficSignatureConfig <p>Traffic signature configuration.</p>
     */
    public $TrafficSignature;

    /**
     * @param DefaultProtectionConfig $DefaultProtection <p>Default protection configuration.</p>
     * @param IPACLRules $IPACLRules <p>List of IP allowlist and blocklist rules.</p>
     * @param PortACLRules $PortACLRules <p>List of port filtering rules.</p>
     * @param SpeedLimitRules $SpeedLimitRules <p>List of rate limiting rules.</p>
     * @param PacketFilterRules $PacketFilterRules <p>List of packet feature filtering rules.</p>
     * @param GeoBlockingConfig $GeoBlocking <p>Region blocking configuration.</p>
     * @param ProtocolBlockingConfig $ProtocolBlocking <p>Protocol blocking configuration.</p>
     * @param ConnectionProtectionConfig $ConnectionProtection <p>Connection attack protection configuration.</p>
     * @param TrafficSignatureConfig $TrafficSignature <p>Traffic signature configuration.</p>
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
        if (array_key_exists("DefaultProtection",$param) and $param["DefaultProtection"] !== null) {
            $this->DefaultProtection = new DefaultProtectionConfig();
            $this->DefaultProtection->deserialize($param["DefaultProtection"]);
        }

        if (array_key_exists("IPACLRules",$param) and $param["IPACLRules"] !== null) {
            $this->IPACLRules = new IPACLRules();
            $this->IPACLRules->deserialize($param["IPACLRules"]);
        }

        if (array_key_exists("PortACLRules",$param) and $param["PortACLRules"] !== null) {
            $this->PortACLRules = new PortACLRules();
            $this->PortACLRules->deserialize($param["PortACLRules"]);
        }

        if (array_key_exists("SpeedLimitRules",$param) and $param["SpeedLimitRules"] !== null) {
            $this->SpeedLimitRules = new SpeedLimitRules();
            $this->SpeedLimitRules->deserialize($param["SpeedLimitRules"]);
        }

        if (array_key_exists("PacketFilterRules",$param) and $param["PacketFilterRules"] !== null) {
            $this->PacketFilterRules = new PacketFilterRules();
            $this->PacketFilterRules->deserialize($param["PacketFilterRules"]);
        }

        if (array_key_exists("GeoBlocking",$param) and $param["GeoBlocking"] !== null) {
            $this->GeoBlocking = new GeoBlockingConfig();
            $this->GeoBlocking->deserialize($param["GeoBlocking"]);
        }

        if (array_key_exists("ProtocolBlocking",$param) and $param["ProtocolBlocking"] !== null) {
            $this->ProtocolBlocking = new ProtocolBlockingConfig();
            $this->ProtocolBlocking->deserialize($param["ProtocolBlocking"]);
        }

        if (array_key_exists("ConnectionProtection",$param) and $param["ConnectionProtection"] !== null) {
            $this->ConnectionProtection = new ConnectionProtectionConfig();
            $this->ConnectionProtection->deserialize($param["ConnectionProtection"]);
        }

        if (array_key_exists("TrafficSignature",$param) and $param["TrafficSignature"] !== null) {
            $this->TrafficSignature = new TrafficSignatureConfig();
            $this->TrafficSignature->deserialize($param["TrafficSignature"]);
        }
    }
}
