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
 * Shared account information.
 *
 * @method integer getAppID() Obtain Account AppID.
 * @method void setAppID(integer $AppID) Set Account AppID.
 * @method string getUin() Obtain Account UIN.
 * @method void setUin(string $Uin) Set Account UIN.
 * @method string getNickName() Obtain Account nickname.
 * @method void setNickName(string $NickName) Set Account nickname.
 */
class ClusterDefendQuotaShareApp extends AbstractModel
{
    /**
     * @var integer Account AppID.
     */
    public $AppID;

    /**
     * @var string Account UIN.
     */
    public $Uin;

    /**
     * @var string Account nickname.
     */
    public $NickName;

    /**
     * @param integer $AppID Account AppID.
     * @param string $Uin Account UIN.
     * @param string $NickName Account nickname.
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

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }
    }
}
