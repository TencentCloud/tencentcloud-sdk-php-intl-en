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
 * Packet matching condition.
 *
 * @method string getMatchBegin() Obtain <p>Start position of packet matching.</p><p>Valid values:</p><ul><li>ip_header: Match from the IP header.</li><li>transport_header: Match from the TCP/UDP header.</li><li>payload: Match from the application-layer payload.</li></ul>
 * @method void setMatchBegin(string $MatchBegin) Set <p>Start position of packet matching.</p><p>Valid values:</p><ul><li>ip_header: Match from the IP header.</li><li>transport_header: Match from the TCP/UDP header.</li><li>payload: Match from the application-layer payload.</li></ul>
 * @method PacketMatchContent getContent() Obtain <p>Packet matching content.</p>
 * @method void setContent(PacketMatchContent $Content) Set <p>Packet matching content.</p>
 */
class PacketFilterCondition extends AbstractModel
{
    /**
     * @var string <p>Start position of packet matching.</p><p>Valid values:</p><ul><li>ip_header: Match from the IP header.</li><li>transport_header: Match from the TCP/UDP header.</li><li>payload: Match from the application-layer payload.</li></ul>
     */
    public $MatchBegin;

    /**
     * @var PacketMatchContent <p>Packet matching content.</p>
     */
    public $Content;

    /**
     * @param string $MatchBegin <p>Start position of packet matching.</p><p>Valid values:</p><ul><li>ip_header: Match from the IP header.</li><li>transport_header: Match from the TCP/UDP header.</li><li>payload: Match from the application-layer payload.</li></ul>
     * @param PacketMatchContent $Content <p>Packet matching content.</p>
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
        if (array_key_exists("MatchBegin",$param) and $param["MatchBegin"] !== null) {
            $this->MatchBegin = $param["MatchBegin"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = new PacketMatchContent();
            $this->Content->deserialize($param["Content"]);
        }
    }
}
