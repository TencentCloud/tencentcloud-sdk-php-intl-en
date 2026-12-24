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
 * AI service source authorization information.
 *
 * @method string getUsername() Obtain <p>Account.</p>
 * @method void setUsername(string $Username) Set <p>Account.</p>
 * @method string getPassword() Obtain <p>Password.</p>
 * @method void setPassword(string $Password) Set <p>Password.</p>
 * @method string getAccessToken() Obtain <p>Access Token.</p>
 * @method void setAccessToken(string $AccessToken) Set <p>Access Token.</p>
 */
class CNAPIGwAIServiceSourceAuth extends AbstractModel
{
    /**
     * @var string <p>Account.</p>
     */
    public $Username;

    /**
     * @var string <p>Password.</p>
     */
    public $Password;

    /**
     * @var string <p>Access Token.</p>
     */
    public $AccessToken;

    /**
     * @param string $Username <p>Account.</p>
     * @param string $Password <p>Password.</p>
     * @param string $AccessToken <p>Access Token.</p>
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
        if (array_key_exists("Username",$param) and $param["Username"] !== null) {
            $this->Username = $param["Username"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }

        if (array_key_exists("AccessToken",$param) and $param["AccessToken"] !== null) {
            $this->AccessToken = $param["AccessToken"];
        }
    }
}
