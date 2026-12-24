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
 * vdb configuration information.
 *
 * @method string getHost() Obtain <p>Request URL.</p>
 * @method void setHost(string $Host) Set <p>Request URL.</p>
 * @method string getApiKey() Obtain <p>API key</p>
 * @method void setApiKey(string $ApiKey) Set <p>API key</p>
 * @method string getDatabase() Obtain <p>vdb database.</p>
 * @method void setDatabase(string $Database) Set <p>vdb database.</p>
 * @method string getAccount() Obtain <p>vdb account.</p>
 * @method void setAccount(string $Account) Set <p>vdb account.</p>
 * @method string getType() Obtain <p>Vector database type.</p><p>Valid values:</p><ul><li>ExternalVDB: Fixed to an external VDB cluster.</li></ul>
 * @method void setType(string $Type) Set <p>Vector database type.</p><p>Valid values:</p><ul><li>ExternalVDB: Fixed to an external VDB cluster.</li></ul>
 * @method string getVDBConfigId() Obtain <p>VDB reference ID.</p>
 * @method void setVDBConfigId(string $VDBConfigId) Set <p>VDB reference ID.</p>
 * @method string getVDBConfigName() Obtain <p>VDB reference configuration name.</p>
 * @method void setVDBConfigName(string $VDBConfigName) Set <p>VDB reference configuration name.</p>
 */
class AIGWVDBConfig extends AbstractModel
{
    /**
     * @var string <p>Request URL.</p>
     */
    public $Host;

    /**
     * @var string <p>API key</p>
     */
    public $ApiKey;

    /**
     * @var string <p>vdb database.</p>
     */
    public $Database;

    /**
     * @var string <p>vdb account.</p>
     */
    public $Account;

    /**
     * @var string <p>Vector database type.</p><p>Valid values:</p><ul><li>ExternalVDB: Fixed to an external VDB cluster.</li></ul>
     */
    public $Type;

    /**
     * @var string <p>VDB reference ID.</p>
     */
    public $VDBConfigId;

    /**
     * @var string <p>VDB reference configuration name.</p>
     */
    public $VDBConfigName;

    /**
     * @param string $Host <p>Request URL.</p>
     * @param string $ApiKey <p>API key</p>
     * @param string $Database <p>vdb database.</p>
     * @param string $Account <p>vdb account.</p>
     * @param string $Type <p>Vector database type.</p><p>Valid values:</p><ul><li>ExternalVDB: Fixed to an external VDB cluster.</li></ul>
     * @param string $VDBConfigId <p>VDB reference ID.</p>
     * @param string $VDBConfigName <p>VDB reference configuration name.</p>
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

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("VDBConfigId",$param) and $param["VDBConfigId"] !== null) {
            $this->VDBConfigId = $param["VDBConfigId"];
        }

        if (array_key_exists("VDBConfigName",$param) and $param["VDBConfigName"] !== null) {
            $this->VDBConfigName = $param["VDBConfigName"];
        }
    }
}
