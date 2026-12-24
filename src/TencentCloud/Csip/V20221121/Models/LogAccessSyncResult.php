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
 * Log access synchronization result.
 *
 * @method integer getAppId() Obtain <p>User AppID.</p>
 * @method void setAppId(integer $AppId) Set <p>User AppID.</p>
 * @method boolean getSuccess() Obtain <p>Whether it is successful.</p>
 * @method void setSuccess(boolean $Success) Set <p>Whether it is successful.</p>
 * @method string getErrMsg() Obtain <p>Error information.</p>
 * @method void setErrMsg(string $ErrMsg) Set <p>Error information.</p>
 */
class LogAccessSyncResult extends AbstractModel
{
    /**
     * @var integer <p>User AppID.</p>
     */
    public $AppId;

    /**
     * @var boolean <p>Whether it is successful.</p>
     */
    public $Success;

    /**
     * @var string <p>Error information.</p>
     */
    public $ErrMsg;

    /**
     * @param integer $AppId <p>User AppID.</p>
     * @param boolean $Success <p>Whether it is successful.</p>
     * @param string $ErrMsg <p>Error information.</p>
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
        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("ErrMsg",$param) and $param["ErrMsg"] !== null) {
            $this->ErrMsg = $param["ErrMsg"];
        }
    }
}
