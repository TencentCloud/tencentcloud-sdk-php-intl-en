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
 * Reason for task scan failure.
 *
 * @method integer getAppID() Obtain <p>User AppID.</p>
 * @method void setAppID(integer $AppID) Set <p>User AppID.</p>
 * @method string getNickname() Obtain <p>User nickname.</p>
 * @method void setNickname(string $Nickname) Set <p>User nickname.</p>
 * @method string getReason() Obtain <p>Failure reason.</p>
 * @method void setReason(string $Reason) Set <p>Failure reason.</p>
 */
class TaskFailedReason extends AbstractModel
{
    /**
     * @var integer <p>User AppID.</p>
     */
    public $AppID;

    /**
     * @var string <p>User nickname.</p>
     */
    public $Nickname;

    /**
     * @var string <p>Failure reason.</p>
     */
    public $Reason;

    /**
     * @param integer $AppID <p>User AppID.</p>
     * @param string $Nickname <p>User nickname.</p>
     * @param string $Reason <p>Failure reason.</p>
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

        if (array_key_exists("Nickname",$param) and $param["Nickname"] !== null) {
            $this->Nickname = $param["Nickname"];
        }

        if (array_key_exists("Reason",$param) and $param["Reason"] !== null) {
            $this->Reason = $param["Reason"];
        }
    }
}
