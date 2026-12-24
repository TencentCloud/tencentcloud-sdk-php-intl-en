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
 * Cloud resource configuration check for a single account parameter configuration
 *
 * @method integer getAppID() Obtain <p>User AppID.</p>
 * @method void setAppID(integer $AppID) Set <p>User AppID.</p>
 * @method string getParams() Obtain <p>Custom configuration parameter information.</p>
 * @method void setParams(string $Params) Set <p>Custom configuration parameter information.</p>
 * @method boolean getIsCustomized() Obtain <p>Indicates whether it is configured.</p>
 * @method void setIsCustomized(boolean $IsCustomized) Set <p>Indicates whether it is configured.</p>
 * @method array getInvalidKeys() Obtain <p>Invalid parameter key.</p>
 * @method void setInvalidKeys(array $InvalidKeys) Set <p>Invalid parameter key.</p>
 * @method string getUpdateTime() Obtain <p>Latest update time.</p>
 * @method void setUpdateTime(string $UpdateTime) Set <p>Latest update time.</p>
 */
class RiskRuleAccountParams extends AbstractModel
{
    /**
     * @var integer <p>User AppID.</p>
     */
    public $AppID;

    /**
     * @var string <p>Custom configuration parameter information.</p>
     */
    public $Params;

    /**
     * @var boolean <p>Indicates whether it is configured.</p>
     */
    public $IsCustomized;

    /**
     * @var array <p>Invalid parameter key.</p>
     */
    public $InvalidKeys;

    /**
     * @var string <p>Latest update time.</p>
     */
    public $UpdateTime;

    /**
     * @param integer $AppID <p>User AppID.</p>
     * @param string $Params <p>Custom configuration parameter information.</p>
     * @param boolean $IsCustomized <p>Indicates whether it is configured.</p>
     * @param array $InvalidKeys <p>Invalid parameter key.</p>
     * @param string $UpdateTime <p>Latest update time.</p>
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Params",$param) and $param["Params"] !== null) {
            $this->Params = $param["Params"];
        }

        if (array_key_exists("IsCustomized",$param) and $param["IsCustomized"] !== null) {
            $this->IsCustomized = $param["IsCustomized"];
        }

        if (array_key_exists("InvalidKeys",$param) and $param["InvalidKeys"] !== null) {
            $this->InvalidKeys = $param["InvalidKeys"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
