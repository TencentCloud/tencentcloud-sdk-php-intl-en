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
 * Time series point of cloud function and Agent requests
 *
 * @method integer getTs() Obtain <p>Bucket start UTC timestamp in milliseconds</p>
 * @method void setTs(integer $Ts) Set <p>Bucket start UTC timestamp in milliseconds</p>
 * @method integer getValue() Obtain <p>Number of calls</p>
 * @method void setValue(integer $Value) Set <p>Number of calls</p>
 */
class CloudFunctionRequestCountPoint extends AbstractModel
{
    /**
     * @var integer <p>Bucket start UTC timestamp in milliseconds</p>
     */
    public $Ts;

    /**
     * @var integer <p>Number of calls</p>
     */
    public $Value;

    /**
     * @param integer $Ts <p>Bucket start UTC timestamp in milliseconds</p>
     * @param integer $Value <p>Number of calls</p>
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
        if (array_key_exists("Ts",$param) and $param["Ts"] !== null) {
            $this->Ts = $param["Ts"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
