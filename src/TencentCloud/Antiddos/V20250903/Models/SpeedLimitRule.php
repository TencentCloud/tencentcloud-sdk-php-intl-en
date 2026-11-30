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
 * Port rate limiting rule.
 *
 * @method array getIPProtocolNumbers() Obtain <p>IP protocol number. For valid values, see <a href="https://en.wikipedia.org/wiki/List_of_IP_protocol_numbers">List of IP protocol numbers</a>.</p><p>Format: a number in the range of 0-255. A single IP protocol number or an IP protocol number range is supported.</p><p><code>0-255</code> indicates all protocols.</p>
 * @method void setIPProtocolNumbers(array $IPProtocolNumbers) Set <p>IP protocol number. For valid values, see <a href="https://en.wikipedia.org/wiki/List_of_IP_protocol_numbers">List of IP protocol numbers</a>.</p><p>Format: a number in the range of 0-255. A single IP protocol number or an IP protocol number range is supported.</p><p><code>0-255</code> indicates all protocols.</p>
 * @method array getDestinationPortRanges() Obtain <p>List of destination port ranges.</p>
 * @method void setDestinationPortRanges(array $DestinationPortRanges) Set <p>List of destination port ranges.</p>
 * @method string getMode() Obtain <p>Rate limiting aggregation dimension.</p><p>Valid values:</p><ul><li>destination_ip: Aggregates by destination IP.</li><li>source_destination_ip: Aggregates by source IP + destination IP.</li></ul>
 * @method void setMode(string $Mode) Set <p>Rate limiting aggregation dimension.</p><p>Valid values:</p><ul><li>destination_ip: Aggregates by destination IP.</li><li>source_destination_ip: Aggregates by source IP + destination IP.</li></ul>
 * @method integer getBandwidthLimit() Obtain <p>Traffic bandwidth limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: bps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
 * @method void setBandwidthLimit(integer $BandwidthLimit) Set <p>Traffic bandwidth limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: bps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
 * @method integer getPacketRateLimit() Obtain <p>Packet rate limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: pps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
 * @method void setPacketRateLimit(integer $PacketRateLimit) Set <p>Packet rate limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: pps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
 */
class SpeedLimitRule extends AbstractModel
{
    /**
     * @var array <p>IP protocol number. For valid values, see <a href="https://en.wikipedia.org/wiki/List_of_IP_protocol_numbers">List of IP protocol numbers</a>.</p><p>Format: a number in the range of 0-255. A single IP protocol number or an IP protocol number range is supported.</p><p><code>0-255</code> indicates all protocols.</p>
     */
    public $IPProtocolNumbers;

    /**
     * @var array <p>List of destination port ranges.</p>
     */
    public $DestinationPortRanges;

    /**
     * @var string <p>Rate limiting aggregation dimension.</p><p>Valid values:</p><ul><li>destination_ip: Aggregates by destination IP.</li><li>source_destination_ip: Aggregates by source IP + destination IP.</li></ul>
     */
    public $Mode;

    /**
     * @var integer <p>Traffic bandwidth limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: bps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
     */
    public $BandwidthLimit;

    /**
     * @var integer <p>Packet rate limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: pps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
     */
    public $PacketRateLimit;

    /**
     * @param array $IPProtocolNumbers <p>IP protocol number. For valid values, see <a href="https://en.wikipedia.org/wiki/List_of_IP_protocol_numbers">List of IP protocol numbers</a>.</p><p>Format: a number in the range of 0-255. A single IP protocol number or an IP protocol number range is supported.</p><p><code>0-255</code> indicates all protocols.</p>
     * @param array $DestinationPortRanges <p>List of destination port ranges.</p>
     * @param string $Mode <p>Rate limiting aggregation dimension.</p><p>Valid values:</p><ul><li>destination_ip: Aggregates by destination IP.</li><li>source_destination_ip: Aggregates by source IP + destination IP.</li></ul>
     * @param integer $BandwidthLimit <p>Traffic bandwidth limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: bps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
     * @param integer $PacketRateLimit <p>Packet rate limit.</p><p>Value range: [0, 4294967295]</p><p>Unit: pps</p><p>0 indicates no limit. At least one of BandwidthLimit and PacketRateLimit must be set to a value greater than 0.</p>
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
        if (array_key_exists("IPProtocolNumbers",$param) and $param["IPProtocolNumbers"] !== null) {
            $this->IPProtocolNumbers = $param["IPProtocolNumbers"];
        }

        if (array_key_exists("DestinationPortRanges",$param) and $param["DestinationPortRanges"] !== null) {
            $this->DestinationPortRanges = [];
            foreach ($param["DestinationPortRanges"] as $key => $value){
                $obj = new PortRange();
                $obj->deserialize($value);
                array_push($this->DestinationPortRanges, $obj);
            }
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("BandwidthLimit",$param) and $param["BandwidthLimit"] !== null) {
            $this->BandwidthLimit = $param["BandwidthLimit"];
        }

        if (array_key_exists("PacketRateLimit",$param) and $param["PacketRateLimit"] !== null) {
            $this->PacketRateLimit = $param["PacketRateLimit"];
        }
    }
}
