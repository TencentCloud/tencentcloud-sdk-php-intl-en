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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Sub-API Token
 *
 * @method string getTokenId() Obtain <p>Token ID</p>
 * @method void setTokenId(string $TokenId) Set <p>Token ID</p>
 * @method string getToken() Obtain <p>Token in plaintext. The CLI in the sandbox uses it to call the Token gateway.</p>
 * @method void setToken(string $Token) Set <p>Token in plaintext. The CLI in the sandbox uses it to call the Token gateway.</p>
 * @method string getName() Obtain <p>Token name.</p>
 * @method void setName(string $Name) Set <p>Token name.</p>
 * @method string getType() Obtain <p>Token type. It is always tenant.</p>
 * @method void setType(string $Type) Set <p>Token type. It is always tenant.</p>
 * @method integer getActive() Obtain <p>Last active time, in Unix seconds. It is empty if never used.</p>
 * @method void setActive(integer $Active) Set <p>Last active time, in Unix seconds. It is empty if never used.</p>
 * @method integer getExpired() Obtain <p>Expiration time, in Unix seconds.</p>
 * @method void setExpired(integer $Expired) Set <p>Expiration time, in Unix seconds.</p>
 * @method string getCreatedOn() Obtain <p>Creation time.</p>
 * @method void setCreatedOn(string $CreatedOn) Set <p>Creation time.</p>
 */
class TenantTokenData extends AbstractModel
{
    /**
     * @var string <p>Token ID</p>
     */
    public $TokenId;

    /**
     * @var string <p>Token in plaintext. The CLI in the sandbox uses it to call the Token gateway.</p>
     */
    public $Token;

    /**
     * @var string <p>Token name.</p>
     */
    public $Name;

    /**
     * @var string <p>Token type. It is always tenant.</p>
     */
    public $Type;

    /**
     * @var integer <p>Last active time, in Unix seconds. It is empty if never used.</p>
     */
    public $Active;

    /**
     * @var integer <p>Expiration time, in Unix seconds.</p>
     */
    public $Expired;

    /**
     * @var string <p>Creation time.</p>
     */
    public $CreatedOn;

    /**
     * @param string $TokenId <p>Token ID</p>
     * @param string $Token <p>Token in plaintext. The CLI in the sandbox uses it to call the Token gateway.</p>
     * @param string $Name <p>Token name.</p>
     * @param string $Type <p>Token type. It is always tenant.</p>
     * @param integer $Active <p>Last active time, in Unix seconds. It is empty if never used.</p>
     * @param integer $Expired <p>Expiration time, in Unix seconds.</p>
     * @param string $CreatedOn <p>Creation time.</p>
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
        if (array_key_exists("TokenId",$param) and $param["TokenId"] !== null) {
            $this->TokenId = $param["TokenId"];
        }

        if (array_key_exists("Token",$param) and $param["Token"] !== null) {
            $this->Token = $param["Token"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Active",$param) and $param["Active"] !== null) {
            $this->Active = $param["Active"];
        }

        if (array_key_exists("Expired",$param) and $param["Expired"] !== null) {
            $this->Expired = $param["Expired"];
        }

        if (array_key_exists("CreatedOn",$param) and $param["CreatedOn"] !== null) {
            $this->CreatedOn = $param["CreatedOn"];
        }
    }
}
