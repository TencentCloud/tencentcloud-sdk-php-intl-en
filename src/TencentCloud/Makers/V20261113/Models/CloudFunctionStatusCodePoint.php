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
 * Time series points of status code distribution at the cloud function and Agent application layer
 *
 * @method integer getTs() Obtain <p>Bucket start UTC timestamp in milliseconds</p>
 * @method void setTs(integer $Ts) Set <p>Bucket start UTC timestamp in milliseconds</p>
 * @method integer getCode2xx() Obtain <p>Number of 2xx responses</p>
 * @method void setCode2xx(integer $Code2xx) Set <p>Number of 2xx responses</p>
 * @method integer getCode3xx() Obtain <p>Number of 3xx responses</p>
 * @method void setCode3xx(integer $Code3xx) Set <p>Number of 3xx responses</p>
 * @method integer getCode4xx() Obtain <p>Number of 4xx responses</p>
 * @method void setCode4xx(integer $Code4xx) Set <p>Number of 4xx responses</p>
 * @method integer getCode5xx() Obtain <p>Number of 5xx responses</p>
 * @method void setCode5xx(integer $Code5xx) Set <p>Number of 5xx responses</p>
 */
class CloudFunctionStatusCodePoint extends AbstractModel
{
    /**
     * @var integer <p>Bucket start UTC timestamp in milliseconds</p>
     */
    public $Ts;

    /**
     * @var integer <p>Number of 2xx responses</p>
     */
    public $Code2xx;

    /**
     * @var integer <p>Number of 3xx responses</p>
     */
    public $Code3xx;

    /**
     * @var integer <p>Number of 4xx responses</p>
     */
    public $Code4xx;

    /**
     * @var integer <p>Number of 5xx responses</p>
     */
    public $Code5xx;

    /**
     * @param integer $Ts <p>Bucket start UTC timestamp in milliseconds</p>
     * @param integer $Code2xx <p>Number of 2xx responses</p>
     * @param integer $Code3xx <p>Number of 3xx responses</p>
     * @param integer $Code4xx <p>Number of 4xx responses</p>
     * @param integer $Code5xx <p>Number of 5xx responses</p>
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

        if (array_key_exists("Code2xx",$param) and $param["Code2xx"] !== null) {
            $this->Code2xx = $param["Code2xx"];
        }

        if (array_key_exists("Code3xx",$param) and $param["Code3xx"] !== null) {
            $this->Code3xx = $param["Code3xx"];
        }

        if (array_key_exists("Code4xx",$param) and $param["Code4xx"] !== null) {
            $this->Code4xx = $param["Code4xx"];
        }

        if (array_key_exists("Code5xx",$param) and $param["Code5xx"] !== null) {
            $this->Code5xx = $param["Code5xx"];
        }
    }
}
