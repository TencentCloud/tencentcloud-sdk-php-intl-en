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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Account information.
 *
 * @method string getAccount() Obtain <p>Account</p>
 * @method void setAccount(string $Account) Set <p>Account</p>
 * @method string getGrants() Obtain <p>Permissions</p>
 * @method void setGrants(string $Grants) Set <p>Permissions</p>
 */
class SourceAccountItem extends AbstractModel
{
    /**
     * @var string <p>Account</p>
     */
    public $Account;

    /**
     * @var string <p>Permissions</p>
     */
    public $Grants;

    /**
     * @param string $Account <p>Account</p>
     * @param string $Grants <p>Permissions</p>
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
        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("Grants",$param) and $param["Grants"] !== null) {
            $this->Grants = $param["Grants"];
        }
    }
}
