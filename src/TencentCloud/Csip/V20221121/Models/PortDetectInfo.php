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
 * Port detection information
 *
 * @method string getHost() Obtain <p>Host address (ip or domain name)</p>
 * @method void setHost(string $Host) Set <p>Host address (ip or domain name)</p>
 * @method integer getPort() Obtain <p>Port</p>
 * @method void setPort(integer $Port) Set <p>Port</p>
 * @method string getProtocol() Obtain <p>Protocol.</p>
 * @method void setProtocol(string $Protocol) Set <p>Protocol.</p>
 * @method string getStatus() Obtain <p>Status.</p><p>Valid values:</p><ul><li>open: Open</li><li>acl: Restricted access</li><li>close: Inaccessible</li></ul>
 * @method void setStatus(string $Status) Set <p>Status.</p><p>Valid values:</p><ul><li>open: Open</li><li>acl: Restricted access</li><li>close: Inaccessible</li></ul>
 * @method string getUpdateTime() Obtain <p>Last discovery time</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Last discovery time</p>
 */
class PortDetectInfo extends AbstractModel
{
    /**
     * @var string <p>Host address (ip or domain name)</p>
     */
    public $Host;

    /**
     * @var integer <p>Port</p>
     */
    public $Port;

    /**
     * @var string <p>Protocol.</p>
     */
    public $Protocol;

    /**
     * @var string <p>Status.</p><p>Valid values:</p><ul><li>open: Open</li><li>acl: Restricted access</li><li>close: Inaccessible</li></ul>
     */
    public $Status;

    /**
     * @var string <p>Last discovery time</p>
     */
    public $UpdateTime;

    /**
     * @param string $Host <p>Host address (ip or domain name)</p>
     * @param integer $Port <p>Port</p>
     * @param string $Protocol <p>Protocol.</p>
     * @param string $Status <p>Status.</p><p>Valid values:</p><ul><li>open: Open</li><li>acl: Restricted access</li><li>close: Inaccessible</li></ul>
     * @param string $UpdateTime <p>Last discovery time</p>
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
        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
