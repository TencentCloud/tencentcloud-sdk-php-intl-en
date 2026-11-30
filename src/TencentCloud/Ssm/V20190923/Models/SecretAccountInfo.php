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
namespace TencentCloud\Ssm\V20190923\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Account information corresponding to the credential (username, host, version, and rotation time)
 *
 * @method string getAccountName() Obtain <p>Account name</p>
 * @method void setAccountName(string $AccountName) Set <p>Account name</p>
 * @method array getHost() Obtain <p>Host for account login</p>
 * @method void setHost(array $Host) Set <p>Host for account login</p>
 * @method string getVersion() Obtain <p>Account status (active/pending rotation)</p>
 * @method void setVersion(string $Version) Set <p>Account status (active/pending rotation)</p>
 * @method string getRotatedTime() Obtain <p>Account rotation time</p>
 * @method void setRotatedTime(string $RotatedTime) Set <p>Account rotation time</p>
 */
class SecretAccountInfo extends AbstractModel
{
    /**
     * @var string <p>Account name</p>
     */
    public $AccountName;

    /**
     * @var array <p>Host for account login</p>
     */
    public $Host;

    /**
     * @var string <p>Account status (active/pending rotation)</p>
     */
    public $Version;

    /**
     * @var string <p>Account rotation time</p>
     */
    public $RotatedTime;

    /**
     * @param string $AccountName <p>Account name</p>
     * @param array $Host <p>Host for account login</p>
     * @param string $Version <p>Account status (active/pending rotation)</p>
     * @param string $RotatedTime <p>Account rotation time</p>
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
        if (array_key_exists("AccountName",$param) and $param["AccountName"] !== null) {
            $this->AccountName = $param["AccountName"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("RotatedTime",$param) and $param["RotatedTime"] !== null) {
            $this->RotatedTime = $param["RotatedTime"];
        }
    }
}
