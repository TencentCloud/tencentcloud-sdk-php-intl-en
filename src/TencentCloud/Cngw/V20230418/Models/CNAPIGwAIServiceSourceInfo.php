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
 * AI service source configuration information.
 *
 * @method string getInstanceId() Obtain <p>Service source instance id.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Service source instance id.</p>
 * @method CNAPIGwAIServiceSourceAuth getAuth() Obtain <p>Authorization information.</p>
 * @method void setAuth(CNAPIGwAIServiceSourceAuth $Auth) Set <p>Authorization information.</p>
 * @method array getAddresses() Obtain <p>Address list.</p>
 * @method void setAddresses(array $Addresses) Set <p>Address list.</p>
 * @method string getRegion() Obtain <p>Region.</p>
 * @method void setRegion(string $Region) Set <p>Region.</p>
 */
class CNAPIGwAIServiceSourceInfo extends AbstractModel
{
    /**
     * @var string <p>Service source instance id.</p>
     */
    public $InstanceId;

    /**
     * @var CNAPIGwAIServiceSourceAuth <p>Authorization information.</p>
     */
    public $Auth;

    /**
     * @var array <p>Address list.</p>
     */
    public $Addresses;

    /**
     * @var string <p>Region.</p>
     */
    public $Region;

    /**
     * @param string $InstanceId <p>Service source instance id.</p>
     * @param CNAPIGwAIServiceSourceAuth $Auth <p>Authorization information.</p>
     * @param array $Addresses <p>Address list.</p>
     * @param string $Region <p>Region.</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Auth",$param) and $param["Auth"] !== null) {
            $this->Auth = new CNAPIGwAIServiceSourceAuth();
            $this->Auth->deserialize($param["Auth"]);
        }

        if (array_key_exists("Addresses",$param) and $param["Addresses"] !== null) {
            $this->Addresses = $param["Addresses"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }
    }
}
