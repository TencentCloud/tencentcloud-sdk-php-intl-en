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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Common error information
 *
 * @method string getItem() Obtain <p>uin or group ID.</p>
 * @method void setItem(string $Item) Set <p>uin or group ID.</p>
 * @method string getFailReason() Obtain <p>Error information.</p>
 * @method void setFailReason(string $FailReason) Set <p>Error information.</p>
 */
class CommonFailItem extends AbstractModel
{
    /**
     * @var string <p>uin or group ID.</p>
     */
    public $Item;

    /**
     * @var string <p>Error information.</p>
     */
    public $FailReason;

    /**
     * @param string $Item <p>uin or group ID.</p>
     * @param string $FailReason <p>Error information.</p>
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
        if (array_key_exists("Item",$param) and $param["Item"] !== null) {
            $this->Item = $param["Item"];
        }

        if (array_key_exists("FailReason",$param) and $param["FailReason"] !== null) {
            $this->FailReason = $param["FailReason"];
        }
    }
}
