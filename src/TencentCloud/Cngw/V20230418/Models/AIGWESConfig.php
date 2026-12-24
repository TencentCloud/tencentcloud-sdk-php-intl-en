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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ES configuration
 *
 * @method string getHost() Obtain <p>ip address.</p>
 * @method void setHost(string $Host) Set <p>ip address.</p>
 * @method integer getPort() Obtain <p>Port.</p>
 * @method void setPort(integer $Port) Set <p>Port.</p>
 * @method string getUsername() Obtain <p>ES username.</p>
 * @method void setUsername(string $Username) Set <p>ES username.</p>
 * @method string getPassword() Obtain <p>ES password.</p>
 * @method void setPassword(string $Password) Set <p>ES password.</p>
 * @method string getModelId() Obtain <p>Id of the ES inference model.</p>
 * @method void setModelId(string $ModelId) Set <p>Id of the ES inference model.</p>
 * @method string getESConfigId() Obtain <p>ES configuration ID.</p>
 * @method void setESConfigId(string $ESConfigId) Set <p>ES configuration ID.</p>
 * @method string getESConfigName() Obtain <p>ES configuration name.</p>
 * @method void setESConfigName(string $ESConfigName) Set <p>ES configuration name.</p>
 */
class AIGWESConfig extends AbstractModel
{
    /**
     * @var string <p>ip address.</p>
     */
    public $Host;

    /**
     * @var integer <p>Port.</p>
     */
    public $Port;

    /**
     * @var string <p>ES username.</p>
     */
    public $Username;

    /**
     * @var string <p>ES password.</p>
     */
    public $Password;

    /**
     * @var string <p>Id of the ES inference model.</p>
     */
    public $ModelId;

    /**
     * @var string <p>ES configuration ID.</p>
     */
    public $ESConfigId;

    /**
     * @var string <p>ES configuration name.</p>
     */
    public $ESConfigName;

    /**
     * @param string $Host <p>ip address.</p>
     * @param integer $Port <p>Port.</p>
     * @param string $Username <p>ES username.</p>
     * @param string $Password <p>ES password.</p>
     * @param string $ModelId <p>Id of the ES inference model.</p>
     * @param string $ESConfigId <p>ES configuration ID.</p>
     * @param string $ESConfigName <p>ES configuration name.</p>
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

        if (array_key_exists("Username",$param) and $param["Username"] !== null) {
            $this->Username = $param["Username"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("ESConfigId",$param) and $param["ESConfigId"] !== null) {
            $this->ESConfigId = $param["ESConfigId"];
        }

        if (array_key_exists("ESConfigName",$param) and $param["ESConfigName"] !== null) {
            $this->ESConfigName = $param["ESConfigName"];
        }
    }
}
