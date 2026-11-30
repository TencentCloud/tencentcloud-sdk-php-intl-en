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
 * Feature filtering rule.
 *
 * @method string getAction() Obtain <p>Action to perform after a match.</p><p>Valid values:</p><ul><li>drop: Drop the traffic.</li><li>allow: Allow the traffic.</li><li>drop_and_block: Drop the traffic and block the source.</li><li>forward: Continue protection, that is, continue to execute the next protection sub-policy instead of other rules in feature filtering.</li></ul>
 * @method void setAction(string $Action) Set <p>Action to perform after a match.</p><p>Valid values:</p><ul><li>drop: Drop the traffic.</li><li>allow: Allow the traffic.</li><li>drop_and_block: Drop the traffic and block the source.</li><li>forward: Continue protection, that is, continue to execute the next protection sub-policy instead of other rules in feature filtering.</li></ul>
 * @method string getProtocol() Obtain <p>Protocol type.</p><p>Valid values:</p><ul><li>tcp: TCP protocol.</li><li>udp: UDP protocol.</li><li>all: All protocols.</li></ul>
 * @method void setProtocol(string $Protocol) Set <p>Protocol type.</p><p>Valid values:</p><ul><li>tcp: TCP protocol.</li><li>udp: UDP protocol.</li><li>all: All protocols.</li></ul>
 * @method SizeRange getPacketSizeRange() Obtain <p>Packet length range.</p>
 * @method void setPacketSizeRange(SizeRange $PacketSizeRange) Set <p>Packet length range.</p>
 * @method PortRange getSourcePortRange() Obtain <p>Source port range.</p>
 * @method void setSourcePortRange(PortRange $SourcePortRange) Set <p>Source port range.</p>
 * @method PortRange getDestinationPortRange() Obtain <p>Destination port range.</p>
 * @method void setDestinationPortRange(PortRange $DestinationPortRange) Set <p>Destination port range.</p>
 * @method array getPacketFilterConditions() Obtain <p>List of packet matching conditions.</p>
 * @method void setPacketFilterConditions(array $PacketFilterConditions) Set <p>List of packet matching conditions.</p>
 */
class PacketFilterRule extends AbstractModel
{
    /**
     * @var string <p>Action to perform after a match.</p><p>Valid values:</p><ul><li>drop: Drop the traffic.</li><li>allow: Allow the traffic.</li><li>drop_and_block: Drop the traffic and block the source.</li><li>forward: Continue protection, that is, continue to execute the next protection sub-policy instead of other rules in feature filtering.</li></ul>
     */
    public $Action;

    /**
     * @var string <p>Protocol type.</p><p>Valid values:</p><ul><li>tcp: TCP protocol.</li><li>udp: UDP protocol.</li><li>all: All protocols.</li></ul>
     */
    public $Protocol;

    /**
     * @var SizeRange <p>Packet length range.</p>
     */
    public $PacketSizeRange;

    /**
     * @var PortRange <p>Source port range.</p>
     */
    public $SourcePortRange;

    /**
     * @var PortRange <p>Destination port range.</p>
     */
    public $DestinationPortRange;

    /**
     * @var array <p>List of packet matching conditions.</p>
     */
    public $PacketFilterConditions;

    /**
     * @param string $Action <p>Action to perform after a match.</p><p>Valid values:</p><ul><li>drop: Drop the traffic.</li><li>allow: Allow the traffic.</li><li>drop_and_block: Drop the traffic and block the source.</li><li>forward: Continue protection, that is, continue to execute the next protection sub-policy instead of other rules in feature filtering.</li></ul>
     * @param string $Protocol <p>Protocol type.</p><p>Valid values:</p><ul><li>tcp: TCP protocol.</li><li>udp: UDP protocol.</li><li>all: All protocols.</li></ul>
     * @param SizeRange $PacketSizeRange <p>Packet length range.</p>
     * @param PortRange $SourcePortRange <p>Source port range.</p>
     * @param PortRange $DestinationPortRange <p>Destination port range.</p>
     * @param array $PacketFilterConditions <p>List of packet matching conditions.</p>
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
        if (array_key_exists("Action",$param) and $param["Action"] !== null) {
            $this->Action = $param["Action"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("PacketSizeRange",$param) and $param["PacketSizeRange"] !== null) {
            $this->PacketSizeRange = new SizeRange();
            $this->PacketSizeRange->deserialize($param["PacketSizeRange"]);
        }

        if (array_key_exists("SourcePortRange",$param) and $param["SourcePortRange"] !== null) {
            $this->SourcePortRange = new PortRange();
            $this->SourcePortRange->deserialize($param["SourcePortRange"]);
        }

        if (array_key_exists("DestinationPortRange",$param) and $param["DestinationPortRange"] !== null) {
            $this->DestinationPortRange = new PortRange();
            $this->DestinationPortRange->deserialize($param["DestinationPortRange"]);
        }

        if (array_key_exists("PacketFilterConditions",$param) and $param["PacketFilterConditions"] !== null) {
            $this->PacketFilterConditions = [];
            foreach ($param["PacketFilterConditions"] as $key => $value){
                $obj = new PacketFilterCondition();
                $obj->deserialize($value);
                array_push($this->PacketFilterConditions, $obj);
            }
        }
    }
}
