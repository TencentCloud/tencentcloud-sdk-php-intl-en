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
 * Connection attack protection configuration.
 *
 * @method integer getSourceIPNewConnectionLimit() Obtain <p>Limit on the number of new connections per second from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method void setSourceIPNewConnectionLimit(integer $SourceIPNewConnectionLimit) Set <p>Limit on the number of new connections per second from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method integer getSourceIPConcurrentConnectionLimit() Obtain <p>Limit on the number of concurrent connections from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method void setSourceIPConcurrentConnectionLimit(integer $SourceIPConcurrentConnectionLimit) Set <p>Limit on the number of concurrent connections from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method integer getDestinationIPNewConnectionLimit() Obtain <p>Limit on the number of new connections per second to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method void setDestinationIPNewConnectionLimit(integer $DestinationIPNewConnectionLimit) Set <p>Limit on the number of new connections per second to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method integer getDestinationIPConcurrentConnectionLimit() Obtain <p>Limit on the number of concurrent connections to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method void setDestinationIPConcurrentConnectionLimit(integer $DestinationIPConcurrentConnectionLimit) Set <p>Limit on the number of concurrent connections to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
 * @method AbnormalConnectionLimit getAbnormalConnectionLimit() Obtain <p>Limit on abnormal connections from a source IP.</p>
 * @method void setAbnormalConnectionLimit(AbnormalConnectionLimit $AbnormalConnectionLimit) Set <p>Limit on abnormal connections from a source IP.</p>
 */
class ConnectionProtectionConfig extends AbstractModel
{
    /**
     * @var integer <p>Limit on the number of new connections per second from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     */
    public $SourceIPNewConnectionLimit;

    /**
     * @var integer <p>Limit on the number of concurrent connections from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     */
    public $SourceIPConcurrentConnectionLimit;

    /**
     * @var integer <p>Limit on the number of new connections per second to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     */
    public $DestinationIPNewConnectionLimit;

    /**
     * @var integer <p>Limit on the number of concurrent connections to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     */
    public $DestinationIPConcurrentConnectionLimit;

    /**
     * @var AbnormalConnectionLimit <p>Limit on abnormal connections from a source IP.</p>
     */
    public $AbnormalConnectionLimit;

    /**
     * @param integer $SourceIPNewConnectionLimit <p>Limit on the number of new connections per second from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     * @param integer $SourceIPConcurrentConnectionLimit <p>Limit on the number of concurrent connections from a source IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     * @param integer $DestinationIPNewConnectionLimit <p>Limit on the number of new connections per second to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     * @param integer $DestinationIPConcurrentConnectionLimit <p>Limit on the number of concurrent connections to a destination IP. 0 indicates no limit (disabled), and a value greater than 0 enables the limit. New connections are limited after the threshold is reached.</p><p>Value range: [0, 4294967295]</p>
     * @param AbnormalConnectionLimit $AbnormalConnectionLimit <p>Limit on abnormal connections from a source IP.</p>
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
        if (array_key_exists("SourceIPNewConnectionLimit",$param) and $param["SourceIPNewConnectionLimit"] !== null) {
            $this->SourceIPNewConnectionLimit = $param["SourceIPNewConnectionLimit"];
        }

        if (array_key_exists("SourceIPConcurrentConnectionLimit",$param) and $param["SourceIPConcurrentConnectionLimit"] !== null) {
            $this->SourceIPConcurrentConnectionLimit = $param["SourceIPConcurrentConnectionLimit"];
        }

        if (array_key_exists("DestinationIPNewConnectionLimit",$param) and $param["DestinationIPNewConnectionLimit"] !== null) {
            $this->DestinationIPNewConnectionLimit = $param["DestinationIPNewConnectionLimit"];
        }

        if (array_key_exists("DestinationIPConcurrentConnectionLimit",$param) and $param["DestinationIPConcurrentConnectionLimit"] !== null) {
            $this->DestinationIPConcurrentConnectionLimit = $param["DestinationIPConcurrentConnectionLimit"];
        }

        if (array_key_exists("AbnormalConnectionLimit",$param) and $param["AbnormalConnectionLimit"] !== null) {
            $this->AbnormalConnectionLimit = new AbnormalConnectionLimit();
            $this->AbnormalConnectionLimit->deserialize($param["AbnormalConnectionLimit"]);
        }
    }
}
